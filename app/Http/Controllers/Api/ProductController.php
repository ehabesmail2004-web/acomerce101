<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('sizes')->latest()->get()->map(function ($product) {
            return $this->formatProduct($product);
        });

        return response()->json($products);
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $products = Product::with('sizes')
            ->where('name', 'LIKE', "%{$query}%")
            ->latest()
            ->get()
            ->map(function ($product) {
                return $this->formatProduct($product);
            });

        return response()->json($products);
    }

    private function formatProduct($product)
    {
        $sizesFormatted = [];
        foreach ($product->sizes as $size) {
            $sizesFormatted[$size->name] = [
                'body'   => $size->pivot->body_model,
                'shirts' => [
                    $size->pivot->shirt_model_front,
                    $size->pivot->shirt_model_back,
                ],
            ];
        }

        return [
            'id'         => $product->id,
            'name'       => $product->name,
            'price'      => $product->price,
            'category'   => $product->category,
            'image'      => asset('storage/' . $product->image),
            'image_back' => asset('storage/' . $product->image_back),
            'sizes'      => $sizesFormatted,
        ];
    }
}