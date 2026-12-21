<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    // ==============================
    // INDEX
    // ==============================
    public function index(Request $request)
    {
        $query = Category::where('type','sub')
                ->with('parent');

        if($request->search){
            $query->where('name','like','%'.$request->search.'%');
        }

        $subcategories = $query->latest()->paginate(10);
        $mains = Category::where('type','main')->get();

        return view('admin.subcategory.index',
            compact('subcategories','mains'));
    }

    // ==============================
    // STORE (CREATE)
    // ==============================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'parent_id' => 'required'
        ]);

        try {

            Category::create([
                'name' => $request->name,
                'type' => 'sub',
                'parent_id' => $request->parent_id
            ]);

            // ✅ SUCCESS SESSION
            return redirect()
                ->back()
                ->with('success','Sub Category Created Successfully');

        } catch (\Exception $e) {

            // ❌ ERROR SESSION
            return redirect()
                ->back()
                ->with('error','Something Went Wrong: '.$e->getMessage());
        }
    }

    // ==============================
    public function edit($id)
    {
        $subcategory = Category::findOrFail($id);
        $mains = Category::where('type','main')->get();

        return view('admin.subcategory.edit',
            compact('subcategory','mains'));
    }
        // UPDATE
        // ==============================
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'parent_id' => 'required'
        ]);

        try {

            $sub = Category::findOrFail($id);

            $sub->update([
                'name' => $request->name,
                'parent_id' => $request->parent_id
            ]);

            return redirect()
                ->route('admin.subcategories.index')
                ->with('success','Sub Category Updated Successfully');

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with('error','Update Failed: '.$e->getMessage());
        }
    }

    // ==============================
    // DELETE
    // ==============================
    public function destroy($id)
    {
        try {

            Category::destroy($id);

            return redirect()
                ->back()
                ->with('success','Sub Category Deleted Successfully');

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with('error','Delete Failed: '.$e->getMessage());
        }
    }
}