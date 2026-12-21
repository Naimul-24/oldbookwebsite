<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use App\Models\District;
use App\Models\Upazila;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ========================
    // INDEX – My Posts
    // ========================
    public function index()
    {
        $posts = Post::where('user_id', Auth::id())->latest()->paginate(10);
        return view('frontend.posts.index', compact('posts'));
    }

    // ========================
    // CREATE – Show create form
    // ========================
    public function create()
    {
        $categories = Category::where('type','main')->get();
        $districts = District::all();

        // Payment active flag from settings
        $paymentActive = Setting::first()?->payment_active ?? false;

        return view('frontend.posts.create', compact('categories','districts','paymentActive'));
    }

    // ========================
    // STORE – Save New Post
    // ========================
    public function store(Request $request)
    {
        // Validation rules
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'phone' => 'required|string|max:20',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'nullable|exists:categories,id',
            'district_id' => 'required|exists:districts,id',
            'upazila_id' => 'required|exists:upazilas,id',
            'images' => 'required|array|min:1|max:3',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:5120', // 5MB
        ];

        // Check if payment is active
        $paymentActive = Setting::first()?->payment_active ?? false;
        if($paymentActive){
            $rules['payment_method'] = 'required|string';
            $rules['amount'] = 'nullable|numeric|min:0';
            $rules['trx_id'] = 'nullable|string|max:255';
        }

        $request->validate($rules);

        $post = new Post();
        $post->fill($request->except('images'));

        $post->user_id = Auth::id();

        // ----------------------
        // Location = District + Upazila
        // ----------------------
        $districtName = optional(District::find($request->district_id))->name ?? '';
        $upazilaName = optional(Upazila::find($request->upazila_id))->name ?? '';
        $post->location = trim($districtName . ' / ' . $upazilaName);

        // Handle images
        $this->handleImages($request, $post);

        // Payment fields if active
        if($paymentActive){
            $post->payment_method = $request->payment_method ?? null;
            $post->amount = $request->amount ?? null;
            $post->trx_id = $request->trx_id ?? null;
        }

        // Default status = pending
        $post->status = 0;

        $post->save();

        return redirect()->route('user.posts.index')
            ->with('success','Post created successfully!');
    }

    // ========================
    // EDIT – Show edit form
    // ========================
    public function edit(Post $post)
    {
        if($post->user_id != Auth::id()){
            abort(403);
        }

        $categories = Category::where('type','main')->get();
        $districts = District::all();

        return view('frontend.posts.edit', compact('post','categories','districts'));
    }

    // ========================
    // UPDATE – Save edits
    // ========================
    public function update(Request $request, Post $post)
    {
        if($post->user_id != Auth::id()){
            abort(403);
        }

        $rules = [
            'title'=>'required|string|max:255',
            'description'=>'required|string',
            'phone'=>'required|string|max:20',
            'price'=>'required|numeric|min:0',
            'category_id'=>'required|exists:categories,id',
            'sub_category_id'=>'nullable|exists:categories,id',
            'district_id'=>'required|exists:districts,id',
            'upazila_id'=>'required|exists:upazilas,id',
            'images'=>'nullable|array|min:1|max:3',
            'images.*'=>'image|mimes:jpeg,png,jpg|max:5120',
        ];

        $request->validate($rules);

        $post->update($request->except('images'));

        // Update location field
        $districtName = optional(District::find($request->district_id))->name ?? '';
        $upazilaName = optional(Upazila::find($request->upazila_id))->name ?? '';
        $post->location = trim($districtName . ' / ' . $upazilaName);

        $this->handleImages($request, $post, true);

        $post->save();

        return redirect()->route('user.posts.index')
            ->with('success','Post updated successfully!');
    }

    // ========================
    // DELETE
    // ========================
    public function destroy(Post $post)
    {
        if($post->user_id != Auth::id()){
            abort(403);
        }

        foreach(['image1','image2','image3'] as $field){
            if($post->$field){
                Storage::delete('public/'.$post->$field);
            }
        }

        $post->delete();

        return redirect()->route('user.posts.index')
            ->with('success','Post deleted successfully!');
    }

    // ========================
    // IMAGE HANDLE METHOD
    // ========================
    private function handleImages($request, $post, $deleteOld = false)
    {
        if(!$request->hasFile('images')) return;

        foreach($request->file('images') as $key => $image){

            // Delete old image if updating
            if($deleteOld){
                $field = 'image'.($key+1);
                if($post->$field){
                    Storage::delete('public/'.$post->$field);
                }
            }

            $img = Image::make($image->getRealPath());

            // Resize max width 1200px
            $img->resize(1200, null, function($constraint){
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            // Compress to max 200KB
            $quality = 85;
            do {
                $encoded = $img->encode('webp', $quality);
                $size = strlen($encoded);
                $quality -= 5;
            } while($size > 200*1024 && $quality > 20);

            $filename = 'posts/'.uniqid().'_'.$key.'.webp';

            Storage::put('public/'.$filename, $encoded);

            if($key == 0) $post->image1 = $filename;
            if($key == 1) $post->image2 = $filename;
            if($key == 2) $post->image3 = $filename;
        }
    }
}