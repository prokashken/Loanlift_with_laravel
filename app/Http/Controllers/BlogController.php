<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogItem;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $blog_data =  Blog::orderBy('id','desc')->first();
        $blog_items = BlogItem::get();
        return view('admin.create.create-blog-sec',compact('blog_data','blog_items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->has('blog_sub_title') || $request->has('blog_heading') || $request->has('blog_description')) {
            
            if ($blog_data =  Blog::orderBy('id','desc')->first()) {
                
                $blog_data->blog_sub_title = $request->blog_sub_title;
                $blog_data->blog_heading = $request->blog_heading;
                $blog_data->blog_description = $request->blog_description;
                $blog_data->save();

                return redirect()->back()->with('success','Updated successfully');

            }else {

                $blog_data = new Blog();
                $blog_data->blog_sub_title = $request->blog_sub_title;
                $blog_data->blog_heading = $request->blog_heading;
                $blog_data->blog_description = $request->blog_description;
                $blog_data->save();

                return redirect()->back()->with('success','Created successfully');
            }
            
        }else{

            $validatedData = $request->validate([
                'blog_client_img' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

            $imagePath = null;
            
            if ($request->has('blog_client_img')) {
                $imagePath = $request->file('blog_client_img')->store('images/blog', 'public');
            }


            $blog_item = new BlogItem();


            $blog_item->blog_client_img = $imagePath;
            $blog_item->blog_tag1 = $request->blog_tag1;
            $blog_item->blog_tag2 = $request->blog_tag2;
            $blog_item->blog_tag3 = $request->blog_tag3;
            $blog_item->blog_heading2 = $request->blog_heading2;
            $blog_item->save();

            return redirect()->back()->with('success','Created successfully');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $blog_item =  BlogItem::findOrFail($id);
        return view('admin.edit.edit-blog-sec',compact('blog_item')); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $blog_item =  BlogItem::findOrFail($id);

        if ($request->has('blog_client_img')) {
            
            $validatedData = $request->validate([
                'blog_client_img' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

            if ($blog_item->blog_client_img) {
            
                $path =  storage_path('app/public/'.$blog_item->blog_client_img);
                if (file_exists($path)) {
                    unlink($path);
                } 
            }

            $imagePath = $request->file('blog_client_img')->store('images/blog', 'public');
            $blog_item->blog_client_img = $imagePath;
        }

        $blog_item->blog_tag1 = $request->blog_tag1;
        $blog_item->blog_tag2 = $request->blog_tag2;
        $blog_item->blog_tag3 = $request->blog_tag3;
        $blog_item->blog_heading2 = $request->blog_heading2;
        $blog_item->save();

        return redirect()->back()->with('success','Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $blog_item =  BlogItem::findOrFail($id);
        if ($blog_item->blog_client_img) {
        
            $path =  storage_path('app/public/'.$blog_item->blog_client_img);
            if (file_exists($path)) {
                unlink($path);
            }
        }
        $blog_item->delete();
        
        return redirect()->back()->with('success', 'Deleted successfully!');
    }
}
