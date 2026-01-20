<?php

namespace App\Http\Controllers;

use App\Models\HomeFeature;
use App\Models\FeatureItem;
use Illuminate\Http\Request;

class HomeFeatureController extends Controller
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

        $feature_data = HomeFeature::orderBy('id', 'desc')->first();
        $feature_items = FeatureItem::get();

        return view('admin.create.create-features-sec',
            compact('feature_data','feature_items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        if ($request->has('feature_subtitle') || $request->has('feature_heading') || $request->has('feature_text') || $request->has('feature_image')) {

            if ($feature_data = HomeFeature::orderBy('id', 'desc')->first()) {

                if($request->has('feature_image')){
                    $validatedData = $request->validate([
                        'feature_image' => 'mimes:jpeg,png,jpg,gif,svg|max:2048',
                    ]);

                     if ($feature_data->feature_image) {
                     
                         $path =  storage_path('app/public/'.$feature_data->feature_image);
                         if (file_exists($path)) {
                             unlink($path);
                         }
                     }

                    $imagePath = $request->file('feature_image')->store('images', 'public');
                    $feature_data->feature_image = $imagePath;
                }

                $feature_data->feature_subtitle = $request->feature_subtitle;
                $feature_data->feature_heading = $request->feature_heading;
                $feature_data->feature_text = $request->feature_text;
                $feature_data->save();

                 return redirect()->back()->with('success', 'Updated successfully!');
            }else{

                $validatedData = $request->validate([
                    'feature_image' => 'mimes:jpeg,png,jpg,gif,svg|max:2048',
                ]);
                
                $imagePath = null;
                $feature_data = new HomeFeature();

                if ($request->has('feature_image')) {
                    $imagePath = $request->file('feature_image')->store('images', 'public');
                }

                $feature_data->feature_image = $imagePath;
                $feature_data->feature_subtitle = $request->feature_subtitle;
                $feature_data->feature_heading = $request->feature_heading;
                $feature_data->feature_text = $request->feature_text;
                $feature_data->save();

                return redirect()->back()->with('success', 'Created successfully!');
            }   
        }else{

            $feature_item = new FeatureItem();
            $feature_item->feature_bullet = $request->feature_bullet;
            $feature_item->save();  
        }
        return redirect()->back()->with('success', 'Created successfully!');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $feature_data = HomeFeature::orderBy('id', 'desc')->first();
        $feature_item = FeatureItem::findOrFail($id);

        return view('admin.edit.edit-feature-sec',compact('feature_data','feature_item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $feature_item =  FeatureItem::findOrFail($id);
        $feature_item->feature_bullet = $request->feature_bullet;
        $feature_item->save();
        return redirect()->back()->with('success', 'Updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $feature_item = FeatureItem::findOrFail($id);
        $feature_item->delete();
        return redirect()->back()->with('success', 'Deleted successfully!');
    }
}
