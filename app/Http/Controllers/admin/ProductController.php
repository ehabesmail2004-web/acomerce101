<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('sizes')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'price'      => 'required|numeric|min:0',
            'category'   => 'required|in:men,women',
            'image'      => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_back' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'sizes'      => 'required|array',
        ]);

        $imagePath     = $request->file('image')->store('products', 'public');
        $imageBackPath = $request->file('image_back')->store('products', 'public');

        $product = Product::create([
            'name'       => $request->name,
            'price'      => $request->price,
            'category'   => $request->category,
            'image'      => $imagePath,
            'image_back' => $imageBackPath,
        ]);

        foreach ($request->sizes as $sizeName => $sizeData) {
            $size = Size::where('name', $sizeName)->first();
            if ($size) {
                $product->sizes()->attach($size->id, [
                    'body_model'        => $sizeData['body'],
                    'shirt_model_front' => $sizeData['shirt_front'],
                    'shirt_model_back'  => $sizeData['shirt_back'],
                ]);
            }
        }

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product added successfully!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $product = Product::with('sizes')->findOrFail($id);
        $sizes   = Size::all();
        return view('admin.products.edit', compact('product', 'sizes'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'price'      => 'required|numeric|min:0',
            'category'   => 'required|in:men,women',
            'image'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_back' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'sizes'      => 'nullable|array',
        ]);

        $product = Product::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $product->image = $request->file('image')->store('products', 'public');
        }

        if ($request->hasFile('image_back')) {
            if ($product->image_back) Storage::disk('public')->delete($product->image_back);
            $product->image_back = $request->file('image_back')->store('products', 'public');
        }

        $product->name     = $request->name;
        $product->price    = $request->price;
        $product->category = $request->category;
        $product->save();

        if ($request->sizes) {
            $product->sizes()->detach();
            foreach ($request->sizes as $sizeName => $sizeData) {
                $size = Size::where('name', $sizeName)->first();
                if ($size) {
                    $product->sizes()->attach($size->id, [
                        'body_model'        => $sizeData['body'],
                        'shirt_model_front' => $sizeData['shirt_front'],
                        'shirt_model_back'  => $sizeData['shirt_back'],
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product updated successfully!');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        if ($product->image) Storage::disk('public')->delete($product->image);
        if ($product->image_back) Storage::disk('public')->delete($product->image_back);
        $product->sizes()->detach();
        $product->delete();

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product deleted successfully!');
    }
}