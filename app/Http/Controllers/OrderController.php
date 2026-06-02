<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with(['payment'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(string $invoice): View
    {
        $order = Order::with(['items.product', 'items.variant', 'payment'])
            ->where('user_id', Auth::id())
            ->where('invoice_number', $invoice)
            ->firstOrFail();

        return view('orders.show', compact('order'));
    }
}
