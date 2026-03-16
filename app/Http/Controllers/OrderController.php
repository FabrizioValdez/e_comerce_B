<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'orderItems.product']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(15);
        return OrderResource::collection($orders);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'shipping_address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $order = DB::transaction(function () use ($validated, $request) {
            $total = 0;

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stock insuficiente para el producto: {$product->name}");
                }

                $product->decrement('stock', $item['quantity']);

                $subtotal = $product->price * $item['quantity'];
                $total += $subtotal;
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'total' => $total,
                'status' => 'pending',
                'shipping_address' => $validated['shipping_address'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $subtotal = $product->price * $item['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ]);
            }

            return $order->load(['user', 'orderItems.product']);
        });

        return new OrderResource($order);
    }

    public function show(Order $order)
    {
        return new OrderResource($order->load(['user', 'orderItems.product']));
    }

    public function update(Request $request, Order $order)
{
    // 1. Si la orden ya está cancelada, no permitimos ningún cambio
    if ($order->status === 'cancelled') {
        return response()->json([
            'message' => 'No se puede modificar una orden que ya ha sido cancelada.'
        ], 422);
    }

    $validated = $request->validate([
        'status' => 'required|in:pending,processing,completed,cancelled',
    ]);

    // 2. Si el nuevo estado es cancelado, devolvemos el stock
    if ($validated['status'] === 'cancelled') {
        DB::transaction(function () use ($order) {
            foreach ($order->orderItems as $item) {
                $item->product->increment('stock', $item->quantity);
            }
            $order->update(['status' => 'cancelled']);
        });
    } else {
        // Otros cambios de estado (ej: de pending a completed)
        $order->update($validated);
    }

    return new OrderResource($order->load(['user', 'orderItems.product']));
}

    public function destroy(Order $order)
    {
        $order->delete();
        return response()->json(null, 204);
    }

    public function myOrders(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with('orderItems.product')
            ->paginate(15);

        return OrderResource::collection($orders);
    }
}
