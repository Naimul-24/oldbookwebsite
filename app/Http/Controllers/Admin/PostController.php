<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // --------------------
    // Show All Posts
    // --------------------
    public function index()
    {
        $posts = Post::with('user')->latest()->get();
        return view('admin.post', compact('posts'));
    }

    // --------------------
    // Show Single Post
    // --------------------
     public function view(Post $post)
    {
        // Load user relation
        $post->load('user');

        return view('admin.posts.view', compact('post'));
    }

    // --------------------
    // Show Edit Form
    // --------------------
    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    // --------------------
    // Update Post
    // --------------------
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'amount' => 'nullable|numeric',
            'payment_method' => 'nullable|string|max:50',
            'trx_id' => 'nullable|string|max:100',
            'status' => 'required|integer|in:0,1,2,3', // Pending, Processing, Approved, Rejected
        ]);

        $post->update($request->only([
            'title', 'phone', 'amount', 'payment_method', 'trx_id', 'status'
        ]));

        return redirect()->route('admin.posts.index')->with('success', 'Post updated successfully.');
    }

    // --------------------
    // Delete Post
    // --------------------
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Post deleted successfully.');
    }

    // --------------------
    // Approve Post
    // --------------------
    public function approve(Post $post)
    {
        $post->status = 1; // Approved
        $post->save();

        return redirect()->back()->with('success', 'Post approved successfully.');
    }

    // --------------------
    // Process Post (optional)
    // --------------------
    public function process(Post $post)
    {
        $post->status = 0; // Processing
        $post->save();

        return redirect()->back()->with('success', 'Post marked as Processing.');
    }

    // --------------------
    // Suspend / Reject Post
    // --------------------
    public function suspend(Post $post)
    {
        $post->status = 2; // Rejected
        $post->save();

        return redirect()->back()->with('success', 'Post rejected successfully.');
    }
}
