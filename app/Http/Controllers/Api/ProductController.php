<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MarketPrice;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('farmer:id,name,email,role')
            ->where('quantity_available', '>', 0)
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'data' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $role = strtolower(trim((string) ($request->user()->role ?? 'buyer')));
        if (!in_array($role, ['farmer', 'admin'], true)) {
            return response()->json([
                'message' => 'Only farmers can list products for sale.',
            ], 403);
        }

        $validated = $request->validate([
            'crop'               => 'required|string|max:100',
            'market'             => 'required|string|max:120',
            'unit'               => 'required|string|max:30',
            'price_per_unit'     => 'required|numeric|min:0.01',
            'quantity_available' => 'required|numeric|min:0.01',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            if (Schema::hasColumn('market_prices', 'quantity')) {
                $marketPrice = MarketPrice::whereRaw('LOWER(product) = ?', [strtolower($validated['crop'])])
                    ->whereRaw('LOWER(market) = ?', [strtolower($validated['market'])])
                    ->where('quantity', '>=', $validated['quantity_available'])
                    ->lockForUpdate()
                    ->orderByDesc('id')
                    ->first();

                if ($marketPrice) {
                    $newQty = round((float) $marketPrice->quantity - (float) $validated['quantity_available'], 2);
                    if ($newQty <= 0) {
                        $marketPrice->delete();
                    } else {
                        $marketPrice->update(['quantity' => $newQty]);
                    }
                }
            }

            $product = Product::create([
                'farmer_id'          => $request->user()->id,
                'crop'               => $validated['crop'],
                'market'             => $validated['market'],
                'unit'               => $validated['unit'],
                'price_per_unit'     => $validated['price_per_unit'],
                'quantity_available' => $validated['quantity_available'],
                'status'             => 'Approved',
            ]);

            return response()->json([
                'message' => 'Product listed for sale.',
                'data'    => $product->load('farmer:id,name,email,role'),
            ], 201);
        });
    }
}
