<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function myOrders(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $purchases = Order::query()
            ->with(['product.farmer:id,name,email'])
            ->where('buyer_id', $userId)
            ->orderByDesc('created_at')
            ->get();

        $sales = Order::query()
            ->with(['buyer:id,name,email', 'product'])
            ->whereHas('product', fn ($q) => $q->where('farmer_id', $userId))
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'purchases' => $purchases,
            'sales' => $sales,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $role = strtolower(trim((string) ($request->user()->role ?? 'buyer')));
        if ($role !== 'buyer') {
            return response()->json([
                'message' => 'Only buyers can place orders.',
            ], 403);
        }

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
        ]);

        $buyer = $request->user();
        $qty = (float) $validated['quantity'];

        try {
            $result = DB::transaction(function () use ($validated, $buyer, $qty) {
                $product = Product::whereKey($validated['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ((float) $product->quantity_available < $qty) {
                    return [
                        'error' => 'Insufficient stock available for this product.',
                        'status' => 422,
                    ];
                }

                $remaining = round((float) $product->quantity_available - $qty, 2);
                $unitPrice = (float) $product->price_per_unit;
                $totalPrice = round($qty * $unitPrice, 2);

                $product->update([
                    'quantity_available' => $remaining,
                    'status' => $remaining <= 0 ? 'sold_out' : $product->status,
                ]);

                $order = Order::create([
                    'buyer_id' => $buyer->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                    'status' => 'completed',
                ]);

                return [
                    'order' => $order->load(['product.farmer:id,name,email', 'buyer:id,name,email']),
                    'product' => $product->fresh('farmer:id,name,email,role'),
                ];
            });
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Order processing failed: ' . $e->getMessage(),
            ], 500);
        }

        if (isset($result['error'])) {
            return response()->json([
                'message' => $result['error'],
            ], $result['status']);
        }

        return response()->json([
            'message' => 'Order completed and stock updated.',
            'order' => $result['order'],
            'product' => $result['product'],
        ], 201);
    }
}
