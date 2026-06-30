<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function categories()
    {
        return Category::withCount('products')->latest()->get();
    }

    public function index(Request $request)
    {
        return Product::with('category')
            ->withCount('reviews')
            ->when($request->category_id, fn ($query) => $query->where('category_id', $request->category_id))
            ->when($request->search, fn ($query) => $query->where(function ($inner) use ($request) {
                $inner->where('name', 'like', "%{$request->search}%")
                    ->orWhere('description', 'like', "%{$request->search}%");
            }))
            ->when($request->min_price, fn ($query) => $query->where('price', '>=', $request->min_price))
            ->when($request->max_price, fn ($query) => $query->where('price', '<=', $request->max_price))
            ->where('is_active', true)
            ->latest()
            ->paginate(12);
    }

    public function show(Product $product)
    {
        abort_if(! $product->is_active, 404);

        return $product->load(['category', 'reviews.user']);
    }
}
