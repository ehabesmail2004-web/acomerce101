<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|max:50|unique:categories,name',
            'image' => 'required|mimes:png,jpg|max:500',
        ], [
            'name.required'  => 'plz enter name',
            'name.unique'    => 'plz enter anther name',
            'name.max'       => 'max value 50 char',
            'image.required' => 'plz enter image',
            'image.mimes'    => 'type not supported plz use (png,jpg)',
            'image.max'      => 'max size 500 kb',
        ]);

        $category = new Category();
        $image = time() . '.' . $request->file('image')->getClientOriginalExtension();
        $request->file('image')->move(public_path('/uploads/Categories'), $image);
        $category->image       = $image;
        $category->name        = $request->name;
        $category->description = $request->description;
        $category->save();

        return redirect()->route('admin.categories.index')->with('success', 'The category has been added.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $category = Category::find($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|max:50|unique:categories,name,' . $id,
        ], [
            'name.required' => 'Please enter a name',
            'name.unique'   => 'Please enter another name',
            'name.max'      => 'Maximum value is 50 characters',
        ]);

        $category = Category::findOrFail($id);

        if ($request->hasFile('image')) {
            $oldImagePath = public_path("uploads/Categories/{$category->image}");
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
            $image = time() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('uploads/Categories'), $image);
            $category->image = $image;
        }

        $category->name        = $request->name;
        $category->description = $request->description;
        $category->save();

        return redirect()->route('admin.categories.index')->with('success', 'The category has been updated.');
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $imagePath = public_path("/uploads/Categories/{$category->image}");
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'The category has been deleted.');
    }
}
