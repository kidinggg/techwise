<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $cart->load([
            'items.product.category',
            'items.variant',
        ]);

        $subtotal = $cart->items->sum(function (CartItem $item) {
            return $item->quantity * $this->itemPrice($item);
        });

        $totalQuantity = $cart->items->sum('quantity');

        return view('cart.index', compact('cart', 'subtotal', 'totalQuantity'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $variantId = $validated['product_variant_id'] ?? null;
        $variant = null;

        if ($variantId) {
            $variant = ProductVariant::where('product_id', $product->id)->findOrFail($variantId);
        }

        $availableStock = $variant ? $variant->stock : $product->stock;

        if ($availableStock < 1) {
            return back()->with('error', 'Stok produk sedang habis.');
        }

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->when($variantId, fn ($query) => $query->where('product_variant_id', $variantId), fn ($query) => $query->whereNull('product_variant_id'))
            ->first();

        $requestedQuantity = (int) $validated['quantity'];
        $currentQuantity = $cartItem?->quantity ?? 0;
        $newQuantity = min($currentQuantity + $requestedQuantity, $availableStock);

        if ($cartItem) {
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'product_variant_id' => $variantId,
                'quantity' => $newQuantity,
            ]);
        }

        if ($currentQuantity + $requestedQuantity > $availableStock) {
            return redirect()->route('cart.index')->with('error', 'Jumlah produk disesuaikan dengan stok tersedia.');
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cartItem = $this->userCartItem($id);
        $availableStock = $cartItem->variant ? $cartItem->variant->stock : $cartItem->product->stock;
        $quantity = min((int) $validated['quantity'], $availableStock);

        if ($availableStock < 1) {
            $cartItem->delete();

            return redirect()->route('cart.index')->with('error', 'Item dihapus karena stok sudah habis.');
        }

        $cartItem->update(['quantity' => $quantity]);

        if ((int) $validated['quantity'] > $availableStock) {
            return redirect()->route('cart.index')->with('error', 'Quantity disesuaikan dengan stok tersedia.');
        }

        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $this->userCartItem($id)->delete();

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }

    private function userCartItem(int $id): CartItem
    {
        return CartItem::query()
            ->whereKey($id)
            ->whereHas('cart', fn ($query) => $query->where('user_id', Auth::id()))
            ->with(['product', 'variant'])
            ->firstOrFail();
    }

    private function itemPrice(CartItem $item): float
    {
        return (float) $item->product->price + (float) ($item->variant?->price_adjustment ?? 0);
    }
}
