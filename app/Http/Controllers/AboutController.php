<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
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
        $about_data =  About::orderBy('id','desc')->first();
        return view('admin.create.create-about-sec',compact('about_data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($about_data = About::orderBy('id','desc')->first()) {
            
            if($request->has('about_bg_img')){
                $validatedData = $request->validate([
                    'about_bg_img' => 'mimes:jpeg,png,jpg,gif,svg',
                ]);

                 if ($about_data->about_bg_img) {
                 
                     $path =  storage_path('app/public/'.$about_data->about_bg_img);
                     if (file_exists($path)) {
                         unlink($path);
                     }
                 }

                $imagePath0 = $request->file('about_bg_img')->store('images', 'public');
                $about_data->about_bg_img = $imagePath0;
            }

            if($request->has('img1')){
                $validatedData = $request->validate([
                    'img1' => 'mimes:jpeg,png,jpg,gif,svg',
                ]);

                 if ($about_data->img1) {
                 
                     $path =  storage_path('app/public/'.$about_data->img1);
                     if (file_exists($path)) {
                         unlink($path);
                     }
                 }

                $imagePath1 = $request->file('img1')->store('images', 'public');
                $about_data->img1 = $imagePath1;
            }

            if($request->has('img2')){
                $validatedData = $request->validate([
                    'img2' => 'mimes:jpeg,png,jpg,gif,svg',
                ]);

                 if ($about_data->img2) {
                 
                     $path =  storage_path('app/public/'.$about_data->img2);
                     if (file_exists($path)) {
                         unlink($path);
                     }
                 }

                $imagePath2 = $request->file('img2')->store('images', 'public');
                $about_data->img2 = $imagePath2;
            }

            if($request->has('ceo_img')){
                $validatedData = $request->validate([
                    'ceo_img' => 'mimes:jpeg,png,jpg,gif,svg',
                ]);

                 if ($about_data->ceo_img) {
                 
                     $path =  storage_path('app/public/'.$about_data->ceo_img);
                     if (file_exists($path)) {
                         unlink($path);
                     }
                 }

                $imagePath3 = $request->file('ceo_img')->store('images', 'public');
                $about_data->ceo_img = $imagePath3;
            }

            if($request->has('signature_img')){
                $validatedData = $request->validate([
                    'signature_img' => 'mimes:jpeg,png,jpg,gif,svg',
                ]);

                 if ($about_data->signature_img) {
                 
                     $path =  storage_path('app/public/'.$about_data->signature_img);
                     if (file_exists($path)) {
                         unlink($path);
                     }
                 }

                $imagePath4 = $request->file('signature_img')->store('images', 'public');
                $about_data->signature_img = $imagePath4;
            }

            $about_data->ceo_name = $request->ceo_name;
            $about_data->heading = $request->heading;
            $about_data->about_description = $request->about_description;
            $about_data->save();

            return redirect()->back()->with('success','Updated successfully');
            
        }else{

            $validatedData = $request->validate([
                'img1' => 'mimes:jpeg,png,jpg,gif,svg',
                'img2' => 'mimes:jpeg,png,jpg,gif,svg',
                'ceo_img' => 'mimes:jpeg,png,jpg,gif,svg',
                'signature_img' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

            $imagePath0 = null;
            $imagePath1 = null;
            $imagePath2 = null;
            $imagePath3 = null;
            $imagePath4 = null;

            if ($request->has('about_bg_img')) {
                $imagePath1 = $request->file('about_bg_img')->store('images', 'public');
            }
            
            if ($request->has('img1')) {
                $imagePath1 = $request->file('img1')->store('images', 'public');
            }

            if ($request->has('img2')) {
                $imagePath2 = $request->file('img2')->store('images', 'public');
            }

            if ($request->has('ceo_img')) {
                $imagePath3 = $request->file('ceo_img')->store('images', 'public');
            }

            if ($request->has('signature_img')) {
                $imagePath4 = $request->file('signature_img')->store('images', 'public');
            }

           $about_data = new About();
           $about_data->about_bg_img = $imagePath0;
           $about_data->img1 = $imagePath1;
           $about_data->img2 = $imagePath2;
           $about_data->ceo_img = $imagePath3;
           $about_data->signature_img = $imagePath4;
           $about_data->ceo_name = $request->ceo_name;
           $about_data->heading = $request->heading;
           $about_data->about_description = $request->about_description;
           $about_data->save();

            return redirect()->back()->with('success','Created successfully');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(About $about)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(About $about)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, About $about)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(About $about)
    {
        //
    }
}
