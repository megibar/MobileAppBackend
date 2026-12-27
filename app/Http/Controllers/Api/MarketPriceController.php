<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MarketPrice;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class MarketPriceController extends Controller
{
    public function index(Request $request)
    {
        $query = MarketPrice::query()->latest('date')->latest('id');



        if ($request->filled('market') && $request->market !== 'All') {
            $query->where('market', $request->market);
        }

        if ($request->filled('product')) {
            $query->where('product', 'like', '%' . $request->product . '%');
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        if (!$request->boolean('include_pending')) {
            $query->whereRaw('LOWER(TRIM(status)) = ?', ['approved']);
        }

        $items = $query->get()->map(function (MarketPrice $item) {
            if (blank($item->image_url) && filled($item->image_asset)) {
                $assetPath = trim((string) $item->image_asset);
                if (str_starts_with($assetPath, 'http://') || str_starts_with($assetPath, 'https://')) {
                    $item->image_url = $assetPath;
                }
            }

            return $item;
        });

        $pricesCountQuery = MarketPrice::query();

        return response()->json([
            'data' => $items,
            'meta' => [
                'users_count'   => User::count(),
                'prices_count'  => (clone $pricesCountQuery)->count(),
                'pending_count' => (clone $pricesCountQuery)->whereRaw('LOWER(TRIM(status)) = ?', ['pending'])->count(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product'     => ['required', 'string', 'max:120'],
            'market'      => ['required', 'string', 'max:120'],
            'price'       => ['required', 'numeric', 'min:0'],
            'unit'        => ['required', 'string', 'max:40'],
            'date'        => ['required', 'date'],
            'user_id'     => ['nullable', 'integer', 'exists:users,id'],
            'image_asset' => ['nullable', 'string', 'max:255'],
            'image_url'   => ['nullable', 'url', 'max:2048'],
            'image'       => ['nullable', 'image', 'max:2048'],
        ]);

        $imageUrl = $validated['image_url'] ?? null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('crops', 'public');
            $imageUrl = asset('storage/' . $path);
        }

        $record = MarketPrice::create([
            'product'     => $validated['product'],
            'market'      => $validated['market'],
            'price'       => $validated['price'],
            'unit'        => $validated['unit'],
            'date'        => $validated['date'],
            'image_asset' => $validated['image_asset'] ?? null,
            'image_url'   => $imageUrl,
            'user_id'     => $request->user()?->id ?? ($validated['user_id'] ?? null),
            'status'      => 'Pending',
        ]);

        return response()->json([
            'message' => 'Price submitted for approval',
            'data'    => $record,
        ], 201);
    }

    public function approve(MarketPrice $marketPrice)
    {
        $marketPrice->update(['status' => 'Approved']);

        return response()->json([
            'message' => 'Price approved',
            'data'    => $marketPrice->fresh(),
        ]);
    }

    public function update(Request $request, MarketPrice $marketPrice)
    {
        $validated = $request->validate([
            'product'     => ['sometimes', 'required', 'string', 'max:120'],
            'market'      => ['sometimes', 'required', 'string', 'max:120'],
            'price'       => ['sometimes', 'required', 'numeric', 'min:0'],
            'unit'        => ['sometimes', 'required', 'string', 'max:40'],
            'date'        => ['sometimes', 'required', 'date'],
            'status'      => ['sometimes', 'required', 'string', 'in:Pending,Approved,pending,approved'],
            'image_asset' => ['nullable', 'string', 'max:255'],
            'image_url'   => ['nullable', 'url', 'max:2048'],
            'image'       => ['nullable', 'image', 'max:2048'],
        ]);

        if (isset($validated['status'])) {
            $normalized = strtolower(trim((string) $validated['status']));
            $validated['status'] = $normalized === 'approved' ? 'Approved' : 'Pending';
        }

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('crops', 'public');
            $validated['image_url'] = asset('storage/' . $path);
        }

        $marketPrice->update($validated);

        return response()->json([
            'message' => 'Price updated successfully',
            'data'    => $marketPrice->fresh(),
        ]);
    }

    public function destroy(MarketPrice $marketPrice)
    {
        $marketPrice->delete();

        return response()->json([
            'message' => 'Price deleted successfully',
        ]);
    }
}
