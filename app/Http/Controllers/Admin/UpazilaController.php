<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Upazila;
use App\Models\District;
use Illuminate\Http\Request;

class UpazilaController extends Controller
{
    public function index()
    {
        $upazilas = Upazila::with('district')->latest()->paginate(10);
        return view('admin.upazilas.index', compact('upazilas'));
    }

    public function create()
    {
        $districts = District::all();
        return view('admin.upazilas.create', compact('districts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'district_id'=>'required|exists:districts,id',
            'name'=>'required'
        ]);

        Upazila::create($request->only('district_id','name'));
        return redirect()->route('admin.upazilas.index')->with('success','Upazila added ✅');
    }

    public function edit(Upazila $upazila)
    {
        $districts = District::all();
        return view('admin.upazilas.edit', compact('upazila','districts'));
    }

    public function update(Request $request, Upazila $upazila)
    {
        $request->validate([
            'district_id'=>'required|exists:districts,id',
            'name'=>'required'
        ]);

        $upazila->update($request->only('district_id','name'));
        return redirect()->route('admin.upazilas.index')->with('success','Upazila updated ✅');
    }

    public function destroy(Upazila $upazila)
    {
        $upazila->delete();
        return redirect()->route('admin.upazilas.index')->with('success','Upazila deleted ✅');
    }

    // AJAX for Post Form
    public function getByDistrict($district_id)
    {
        $upazilas = Upazila::where('district_id',$district_id)->get();
        return response()->json($upazilas);
    }
}