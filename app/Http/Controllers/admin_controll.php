<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class admin_controll extends Controller
{
    public function index(){
        $totalUsers = User::count();
        return view('admin.index', compact('totalUsers'));
    }
}
