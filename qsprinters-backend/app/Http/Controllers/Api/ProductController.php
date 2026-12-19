<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET /api/products   (optional: ?category=Boxes&search=cake)
    public function index(Request $request)
    {
        $products = Product::query()
            ->where('is_active', true)
            ->when($request->filled('category') && $request->category !== 'All',
                fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->search . '%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)
                    ->orWhere('category', 'like', $term)
                    ->orWhere('description', 'like', $term));
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return ProductResource::collection($products);   // { "data": [ ... ] }
    }

    // GET /api/products/{product}
    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        return new ProductResource($product);
    }
}
