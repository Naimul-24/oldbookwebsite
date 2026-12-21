<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class PostController extends Controller
{

    // =========================
    // STORE (Create Post)
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'required|string',
            'image1'      => 'required|image|max:10000',
            'image2'      => 'nullable|image|max:10000',
            'image3'      => 'nullable|image|max:10000',
        ]);

        $post = new Post();
        $post->user_id     = Auth::id();
        $post->title       = $request->title;
        $post->price       = $request->price;
        $post->description = $request->description;

        // Image Process
        foreach (['image1', 'image2', 'image3'] as $field) {

            if ($request->hasFile($field)) {

                $image = $request->file($field);
                $imageName = uniqid() . '.jpg';

                // Resize + Compress
                $img = Image::make($image)
                    ->fit(600, 800)        // Fixed Size (3:4 ratio)
                    ->encode('jpg', 75);   // Compression

                Storage::disk('public')->put('books/' . $imageName, $img);

                $post->$field = 'books/' . $imageName;
            }
        }

        $post->save();

        return back()->with('success', 'Book Created Successfully');
    }


    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $post = Post::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->firstOrFail();

        $request->validate([
            'title'       => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'required|string',
            'image1'      => 'nullable|image|max:10000',
            'image2'      => 'nullable|image|max:10000',
            'image3'      => 'nullable|image|max:10000',
        ]);

        $post->title       = $request->title;
        $post->price       = $request->price;
        $post->description = $request->description;

        foreach (['image1', 'image2', 'image3'] as $field) {

            if ($request->hasFile($field)) {

                // Delete old image
                if ($post->$field && Storage::disk('public')->exists($post->$field)) {
                    Storage::disk('public')->delete($post->$field);
                }

                $image = $request->file($field);
                $imageName = uniqid() . '.jpg';

                $img = Image::make($image)
                    ->fit(600, 800)
                    ->encode('jpg', 75);

                Storage::disk('public')->put('books/' . $imageName, $img);

                $post->$field = 'books/' . $imageName;
            }
        }

        $post->save();

        return back()->with('success', 'Book Updated Successfully');
    }


    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        $post = Post::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->firstOrFail();

        foreach (['image1', 'image2', 'image3'] as $field) {

            if ($post->$field && Storage::disk('public')->exists($post->$field)) {
                Storage::disk('public')->delete($post->$field);
            }
        }

        $post->delete();

        return back()->with('success', 'Book Deleted Successfully');
    }
}