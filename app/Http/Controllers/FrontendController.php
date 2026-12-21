<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;

class FrontendController extends Controller
{
    // Home page / Index
    public function index(Request $request)
    {
        $query = Post::with(['user','category'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%");
            });
        }

        if ($request->filled('category') && $request->category != 'all') {
            $query->where('category_id', $request->category);
        }

        $posts = $query->paginate(12);

        $categories = Category::where('type', 'main')
                        ->with('children')
                        ->get();

        return view('frontend.index', compact('posts', 'categories'));
    }

    public function show($id)
    {
        $post = Post::with(['user','category'])
                    ->findOrFail($id);

        return view('frontend.posts.show', compact('post'));
    }

    public function about() {
        return view('frontend.about');
    }

    public function contact() {
        return view('frontend.contact');
    }

    public function deposit() {
        return view('frontend.deposit');
    }

    public function postBook() {
        $categories = Category::where('type', 'main')
                        ->with('children')
                        ->get();

        return view('frontend.post-book', compact('categories'));
    }
}