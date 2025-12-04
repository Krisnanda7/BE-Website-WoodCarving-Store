<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();

        return response()->json($products->map(function ($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'price' => $p->price,
                'description' => $p->description,
                'category' => $p->category?->name,
                'thumbnail_url' => $p->thumbnail_url,
                'gallery_urls' => $p->gallery_urls,
            ];
        }));
    }

    public function show($id)
    {
        $p = Product::with('category')->findOrFail($id);

        return response()->json([
            'id' => $p->id,
            'name' => $p->name,
            'price' => $p->price,
            'description' => $p->description,
            'category' => $p->category?->name,
            'thumbnail_url' => $p->thumbnail_url,
            'gallery_urls' => $p->gallery_urls,
        ]);
    }
}
