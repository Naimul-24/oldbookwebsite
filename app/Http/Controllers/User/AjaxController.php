<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Upazila;

class AjaxController extends Controller
{
    // Subcategories for Category
    public function getSubCategories($id)
    {
        $subs = Category::where('parent_id', $id)->where('type','sub')->get();
        return response()->json($subs);
    }

    // Upazilas for District
        public function getUpazilas($id)
    {
        $upazilas = \App\Models\Upazila::where('district_id', $id)->get();
        return response()->json($upazilas);
    }
}