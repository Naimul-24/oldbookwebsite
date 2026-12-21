<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Constructor – Admin middleware
    public function __construct()
    {
        
        $this->middleware('admin');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('admin.user', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email'=> 'required|email|unique:users,email',
            'password'=> 'required|string|min:6|confirmed',
            'type' => 'required|in:1,2',
        ]);

        User::create([
            'name' => $request->name,
            'email'=> $request->email,
            'password'=> Hash::make($request->password),
            'type' => $request->type,
            'status' => 1, // default active
        ]);

        return redirect()->route('admin.users.index')
                         ->with('success', 'User created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email'=> 'required|email|unique:users,email,'.$user->id,
            'type' => 'required|in:1,2',
        ]);

        $user->update([
            'name' => $request->name,
            'email'=> $request->email,
            'type' => $request->type,
        ]);

        return redirect()->route('admin.users.index')
                         ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')
                         ->with('success', 'User deleted successfully.');
    }

    /**
     * Suspend a user (status = 0)
     */
    public function suspend(User $user)
    {
        if($user->type == 1) {
            $user->update(['active' => 0]);
        }
        return redirect()->route('admin.users.index')
                         ->with('success', 'User suspended successfully.');
    }

    /**
     * Activate a user (status = 1)
     */
    public function activate(User $user)
    {
        if($user->type == 1) {
            $user->update(['active' => 1]);
        }
        return redirect()->route('admin.users.index')
                         ->with('success', 'User activated successfully.');
    }
}
