<?php

namespace App\Http\Controllers;

use App\Models\HomeBanner;
use Illuminate\Http\Request;

class HomeBannerController extends Controller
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
        $banner_data =  HomeBanner::orderBy('id', 'desc')->first();

        return view('admin.create.create-banner-sec',compact('banner_data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    
        if ($banner_data =  HomeBanner::orderBy('id', 'desc')->first()) {
            if ($request->has('banner_bg_1')) {

                $validatedData = $request->validate([
                    'banner_bg_1' => 'required|mimes:jpeg,png,jpg,gif,svg',
                ]);

                $path =  storage_path('app/public/'.$banner_data->banner_bg_1);
                if (file_exists($path)) {
                    unlink($path);
                }

                $imagePath1 = $request->file('banner_bg_1')->store('images', 'public');
                $banner_data->banner_bg_1 = $imagePath1;
            }

            if ($request->has('banner_bg_2')) {

                $validatedData = $request->validate([
                    'banner_bg_2' => 'required|mimes:jpeg,png,jpg,gif,svg',
                ]);

                $path =  storage_path('app/public/'.$banner_data->banner_bg_2);
                if (file_exists($path)) {
                    unlink($path);
                }

                $imagePath2 = $request->file('banner_bg_2')->store('images', 'public');
                $banner_data->banner_bg_2 = $imagePath2;
            }

            $banner_data->banner_h1 = $request->banner_h1;
            $banner_data->banner_text1 = $request->banner_text1;
            $banner_data->banner_h2 = $request->banner_h2;
            $banner_data->banner_text2 = $request->banner_text2;
            $banner_data->banner_h3 = $request->banner_h3;
            $banner_data->banner_text3 = $request->banner_text3;
            $banner_data->save();

            return redirect()->back()->with('success', 'Updated successfully!');
        } else {
            
            $validatedData = $request->validate([
                'banner_bg_1' => 'required|mimes:jpeg,png,jpg,gif,svg',
                'banner_bg_2' => 'required|mimes:jpeg,png,jpg,gif,svg',
            ]);

            $banner_data = new HomeBanner();

            $imagePath1 = null;
            $imagePath2 = null;

            if ($request->has('banner_bg_1')) {
                $imagePath1 = $request->file('banner_bg_1')->store('images', 'public');
            }

            if ($request->has('banner_bg_1')) {
                $imagePath2 = $request->file('banner_bg_2')->store('images', 'public');
            }


            $banner_data->banner_bg_1 = $imagePath1;
            $banner_data->banner_bg_2 = $imagePath2;
            $banner_data->banner_h1 = $request->banner_h1;
            $banner_data->banner_text1 = $request->banner_text1;
            $banner_data->banner_h2 = $request->banner_h2;
            $banner_data->banner_text2 = $request->banner_text2;
            $banner_data->banner_h3 = $request->banner_h3;
            $banner_data->banner_text3 = $request->banner_text3;
            $banner_data->save();

            return redirect()->back()->with('success', 'Created successfully!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(HomeBanner $homeBanner)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HomeBanner $homeBanner)
    {
        // $banner_data =  HomeBanner::orderBy('id', 'desc')->first();

        // return view('admin.edit.edit-banner-sec',compact('banner_data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
        // $banner_data = HomeBanner::findOrFail($id);

        // if ($request->has('banner_bg_1')) {

        //     $validatedData = $request->validate([
        //         'banner_bg_1' => 'required|mimes:jpeg,png,jpg,gif,svg',
        //     ]);

        //     $path =  storage_path('app/public/'.$banner_data->banner_bg_1);
        //     if (file_exists($path)) {
        //         unlink($path);
        //     } else {
        //         return redirect()->route('banners.edit',1)->with('success', 'File does not exist.');
        //     }

        //     $imagePath1 = $request->file('banner_bg_1')->store('images', 'public');
        //     $banner_data->banner_bg_1 = $imagePath1;
        // }

        // if ($request->has('banner_bg_2')) {

        //     $validatedData = $request->validate([
        //         'banner_bg_2' => 'required|mimes:jpeg,png,jpg,gif,svg',
        //     ]);

        //     $path =  storage_path('app/public/'.$banner_data->banner_bg_2);
        //     if (file_exists($path)) {
        //         unlink($path);
        //     } else {
        //         return redirect()->route('banners.edit',1)->with('success', 'File does not exist.');
        //     }

        //     $imagePath2 = $request->file('banner_bg_2')->store('images', 'public');
        //     $banner_data->banner_bg_2 = $imagePath2;
        // }

        // $banner_data->banner_h1 = $request->banner_h1;
        // $banner_data->banner_text1 = $request->banner_text1;
        // $banner_data->banner_h2 = $request->banner_h2;
        // $banner_data->banner_text2 = $request->banner_text2;
        // $banner_data->banner_h3 = $request->banner_h3;
        // $banner_data->banner_text3 = $request->banner_text3;
        // $banner_data->save();

        // return redirect()->back()->with('success', 'Updated successfully!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HomeBanner $homeBanner)
    {
        //
    }
}
