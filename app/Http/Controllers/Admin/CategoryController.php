<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
     // Constructor – Admin middleware
    public function __construct()
    {
        
        $this->middleware('admin');
    }

    // Show All
    public function index()
    {
        $categories = Category::latest()->get();
        return view('admin.category.index', compact('categories'));
    }

    // Create Form
    public function create()
    {
        return view('admin.category.create');
    }

    // Store
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name',
            'image' => 'nullable|image|mimes:jpg,png,jpeg',
        ]);

        $data = $request->all();

        // Image Upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/category'), $imageName);
            $data['image'] = 'uploads/category/' . $imageName;
        }

        Category::create($data);

      return redirect()->route('admin.categories.index')
    ->with('success','Category Created Successfully');
    }

    // Edit
    public function edit(Category $category)
    {
        return view('admin.category.edit', compact('category'));
    }

    // Update
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|unique:categories,name,' . $category->id,
        ]);

        $data = $request->all();

        // Image Update
        if ($request->hasFile('image')) {

            if ($category->image && file_exists(public_path($category->image))) {
                unlink(public_path($category->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/category'), $imageName);
            $data['image'] = 'uploads/category/' . $imageName;
        }

        $category->update($data);

        return redirect()->route('categories.index')
            ->with('success', 'Category Updated Successfully');
    }

    // Delete
    public function destroy(Category $category)
    {
        if ($category->image && file_exists(public_path($category->image))) {
            unlink(public_path($category->image));
        }

        $category->delete();

        return back()->with('success','Category Deleted');
    }
}