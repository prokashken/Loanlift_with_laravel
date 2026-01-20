<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use App\Models\TestimonialItem;
use Illuminate\Http\Request;

class TestimonialController extends Controller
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
        $testimonial_data =  Testimonial::orderBy('id','desc')->first();
        $testimonial_items = TestimonialItem::get();
        return view('admin.create.create-testimonial-sec',compact('testimonial_data','testimonial_items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->has('testimonial_thumbnail') || $request->has('testimonial_video_link') || $request->has('testimonial_sub_title') || $request->has('testimonial_heading')) {
            
            if ($testimonial_data =  Testimonial::orderBy('id','desc')->first()) {
                
                $validatedData = $request->validate([
                    'testimonial_thumbnail' => 'mimes:jpeg,png,jpg,gif,svg',
                ]);
                
                if ($request->has('testimonial_thumbnail')) {
                    if ($testimonial_data->testimonial_thumbnail) {
                    
                        $path =  storage_path('app/public/'.$testimonial_data->testimonial_thumbnail);
                        if (file_exists($path)) {
                            unlink($path);
                        } 
                    }
                    $imagePath = $request->file('testimonial_thumbnail')->store('images', 'public');
                    $testimonial_data->testimonial_thumbnail = $imagePath;
                }

                $testimonial_data->testimonial_video_link = $request->testimonial_video_link;
                $testimonial_data->testimonial_sub_title = $request->testimonial_sub_title;
                $testimonial_data->testimonial_heading = $request->testimonial_heading;
                $testimonial_data->save();

                return redirect()->back()->with('success','Updated successfully');

            } else {

                $validatedData = $request->validate([
                    'testimonial_thumbnail' => 'mimes:jpeg,png,jpg,gif,svg',
                ]);
                

                $testimonial_data = new Testimonial();
                $imagePath =  null;

                if ($request->has('testimonial_thumbnail')) {
                    $imagePath = $request->file('testimonial_thumbnail')->store('images', 'public');
                }

                $testimonial_data->testimonial_thumbnail = $imagePath;
                $testimonial_data->testimonial_video_link = $request->testimonial_video_link;
                $testimonial_data->testimonial_sub_title = $request->testimonial_sub_title;
                $testimonial_data->testimonial_heading = $request->testimonial_heading;
                $testimonial_data->save();

                return redirect()->back()->with('success','Created successfully');
            }
            
        }else{

            $validatedData = $request->validate([
                'testimonial_client_img' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

            $imagePath = null;
            
            if ($request->has('testimonial_client_img')) {
                $imagePath = $request->file('testimonial_client_img')->store('images', 'public');
            }


            $testimonial_item = new TestimonialItem();


            $testimonial_item->testimonial_client_img = $imagePath;
            $testimonial_item->testimonial_client_name = $request->testimonial_client_name;
            $testimonial_item->testimonial_client_cmnt = $request->testimonial_client_cmnt;
            $testimonial_item->save();

            return redirect()->back()->with('success','Created successfully');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Testimonial $testimonial)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $testimonial_item =  TestimonialItem::findOrFail($id);
        return view('admin.edit.edit-testimonial-sec',compact('testimonial_item')); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $testimonial_item =  TestimonialItem::findOrFail($id);

        if ($request->has('testimonial_client_img')) {
            
            $validatedData = $request->validate([
                'testimonial_client_img' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

            if ($testimonial_item->testimonial_client_img) {
            
                $path =  storage_path('app/public/'.$testimonial_item->testimonial_client_img);
                if (file_exists($path)) {
                    unlink($path);
                }
            }
            
            $imagePath = $request->file('testimonial_client_img')->store('images', 'public');
            $testimonial_item->testimonial_client_img = $imagePath;
        }

        $testimonial_item->testimonial_client_name = $request->testimonial_client_name;
        $testimonial_item->testimonial_client_cmnt = $request->testimonial_client_cmnt;
        $testimonial_item->save();

        return redirect()->back()->with('success','Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $testimonial_item =  TestimonialItem::findOrFail($id);
        if ($testimonial_item->testimonial_client_img) {
        
            $path =  storage_path('app/public/'.$testimonial_item->testimonial_client_img);
            if (file_exists($path)) {
                unlink($path);
            }
        }
        $testimonial_item->delete();
        
        return redirect()->back()->with('success', 'Deleted successfully!');
    }
}
