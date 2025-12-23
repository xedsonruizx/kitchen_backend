<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        return Order::with('items.product')->where('status', '!=', 'paid')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => 'required',
            'items' => 'required|array|min:1',
            'items.*.product.id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.product.price' => 'required|numeric',
            'tax_rate' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($validated) {
            $items = $validated['items'];
            $subtotal = 0;

            foreach ($items as $item) {
                $subtotal += $item['quantity'] * $item['product']['price'];
            }

            $taxRate = $validated['tax_rate'];
            $taxAmount = $subtotal * ($taxRate / 100);
            $total = $subtotal + $taxAmount;

            $order = Order::create([
                'table_number' => $validated['table_number'],
                'subtotal' => $subtotal,
                'tax_rate' => $taxRate,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'status' => 'pending'
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['product']['price'],
                    'notes' => $item['notes'] ?? null
                ]);
            }

            return $order->load('items.product');
        });
    }

    public function show($id)
    {
        return Order::with('items.product')->findOrFail($id);
    }
}
