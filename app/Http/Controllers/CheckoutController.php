<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cartItems = $this->checkoutItems($request);

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong atau tidak ada item yang dipilih.');
        }

        $subtotal = $this->subtotal($cartItems);
        $selectedItemIds = $cartItems->pluck('id')->all();
        $user = $request->user();

        return view('checkout.index', compact('cartItems', 'subtotal', 'selectedItemIds', 'user'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'payment_method' => ['required', 'string', 'in:bank_transfer,e_wallet,cod'],
            'item_ids' => ['nullable', 'array'],
            'item_ids.*' => ['integer'],
        ]);

        $cartItems = $this->checkoutItems($request, $validated['item_ids'] ?? []);

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tidak ada item yang bisa diproses checkout.');
        }

        try {
            $invoice = DB::transaction(function () use ($cartItems, $validated) {
                $invoice = $this->generateInvoiceNumber();
                $total = 0;

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'invoice_number' => $invoice,
                    'total_amount' => 0,
                    'status' => 'pending',
                    'shipping_address' => $validated['address'],
                    'phone' => $validated['phone'],
                ]);

                foreach ($cartItems as $item) {
                    $product = Product::whereKey($item->product_id)->lockForUpdate()->firstOrFail();
                    $variant = null;
                    $availableStock = $product->stock;
                    $price = (float) $product->price;

                    if ($item->product_variant_id) {
                        $variant = ProductVariant::whereKey($item->product_variant_id)->lockForUpdate()->firstOrFail();
                        $availableStock = $variant->stock;
                        $price += (float) $variant->price_adjustment;
                    }

                    if ($item->quantity > $availableStock) {
                        throw new \RuntimeException("Stok {$product->name} tidak mencukupi.");
                    }

                    $productName = $variant ? "{$product->name} - {$variant->name}" : $product->name;

                    $order->items()->create([
                        'product_id' => $product->id,
                        'product_variant_id' => $variant?->id,
                        'product_name' => $productName,
                        'price' => $price,
                        'quantity' => $item->quantity,
                    ]);

                    if ($variant) {
                        $variant->decrement('stock', $item->quantity);
                    } else {
                        $product->decrement('stock', $item->quantity);
                    }

                    $total += $price * $item->quantity;
                }

                $order->update(['total_amount' => $total]);

                $order->payment()->create([
                    'payment_method' => $validated['payment_method'],
                    'amount' => $total,
                    'status' => 'pending',
                ]);

                CartItem::whereIn('id', $cartItems->pluck('id'))->delete();

                return $invoice;
            });
        } catch (\RuntimeException $exception) {
            return redirect()->route('cart.index')->with('error', $exception->getMessage());
        }

        return redirect()->route('checkout.payment', $invoice)->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.');
    }

    public function payment(string $invoice): View
    {
        $order = Order::with(['items', 'payment'])
            ->where('user_id', Auth::id())
            ->where('invoice_number', $invoice)
            ->firstOrFail();

        return view('checkout.payment', compact('order'));
    }

    public function pay(Request $request, string $invoice)
    {
        $request->validate([
            'reference_number' => ['nullable', 'string', 'max:100'],
        ]);

        $order = Order::where('user_id', Auth::id())
            ->where('invoice_number', $invoice)
            ->firstOrFail();

        if ($order->status === 'pending') {
            DB::transaction(function () use ($order, $request) {
                $order->update(['status' => 'processing']);

                Payment::updateOrCreate(
                    ['order_id' => $order->id],
                    [
                        'payment_method' => $request->input('payment_method', 'simulation'),
                        'amount' => $order->total_amount,
                        'reference_number' => $request->input('reference_number') ?: 'SIM-' . now()->format('YmdHis'),
                        'status' => 'verified',
                        'paid_at' => now(),
                    ]
                );
            });
        }

        return redirect()->route('checkout.success', ['invoice' => $order->invoice_number]);
    }

    public function success(Request $request): View
    {
        $order = null;

        if ($request->filled('invoice')) {
            $order = Order::with(['items', 'payment'])
                ->where('user_id', Auth::id())
                ->where('invoice_number', $request->query('invoice'))
                ->first();
        }

        return view('checkout.success', compact('order'));
    }

    private function checkoutItems(Request $request, array $itemIds = []): Collection
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $queryIds = $request->input('items', []);

        if (! is_array($queryIds)) {
            $queryIds = [$queryIds];
        }

        $selectedIds = collect($itemIds ?: $queryIds)
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        return $cart->items()
            ->with(['product.category', 'variant'])
            ->when($selectedIds->isNotEmpty(), fn ($query) => $query->whereIn('id', $selectedIds))
            ->get();
    }

    private function subtotal(Collection $cartItems): float
    {
        return (float) $cartItems->sum(function (CartItem $item) {
            return $item->quantity * ((float) $item->product->price + (float) ($item->variant?->price_adjustment ?? 0));
        });
    }

    private function generateInvoiceNumber(): string
    {
        do {
            $invoice = 'TW-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('invoice_number', $invoice)->exists());

        return $invoice;
    }
}
