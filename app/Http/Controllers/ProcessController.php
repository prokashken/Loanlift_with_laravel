<?php

namespace App\Http\Controllers;

use App\Models\Process;
use Illuminate\Http\Request;

class ProcessController extends Controller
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
        $process_data = Process::orderBy('id','desc')->first();
        return view('admin.create.create-process-sec',compact('process_data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($process_data = Process::orderBy('id','desc')->first()) {


            if($request->has('process_thumbnail')){
                $validatedData = $request->validate([
                    'process_thumbnail' => 'mimes:jpeg,png,jpg,gif,svg',
                ]);

                 if ($process_data->process_thumbnail) {
                 
                     $path =  storage_path('app/public/'.$process_data->process_thumbnail);
                     if (file_exists($path)) {
                         unlink($path);
                     }
                 }

                 $imagePath1 = $request->file('process_thumbnail')->store('images', 'public');
                 $process_data->process_thumbnail = $imagePath1;
            }

            if($request->has('process_image')){
                $validatedData = $request->validate([
                    'process_image' => 'mimes:jpeg,png,jpg,gif,svg',
                ]);

                 if ($process_data->process_image) {
                 
                     $path =  storage_path('app/public/'.$process_data->process_image);
                     if (file_exists($path)) {
                         unlink($path);
                     }
                 }

                 $imagePath2 = $request->file('process_image')->store('images', 'public');
                 $process_data->process_image = $imagePath2;
            }

            $process_data->process_subtitle = $request->process_subtitle;
            $process_data->process_heading = $request->process_heading;
            $process_data->process_text = $request->process_text;
            $process_data->process_video_link = $request->process_video_link;
            $process_data->process_sub_h1 = $request->process_sub_h1;
            $process_data->process_sub_text1 = $request->process_sub_text1;
            // $process_data->process_sub_h2 = $request->process_sub_h2;
            // $process_data->process_sub_text2 = $request->process_sub_text2;
            $process_data->process_sub_h3 = $request->process_sub_h3;
            $process_data->process_sub_text3 = $request->process_sub_text3;
            $process_data->process_sub_h4 = $request->process_sub_h4;
            $process_data->process_sub_text4 = $request->process_sub_text4;
            $process_data->save();

            return redirect()->back()->with('success', 'Updated successfully!');
        } else {

            $validatedData = $request->validate([
                'process_thumbnail' => 'mimes:jpeg,png,jpg,gif,svg',
                'process_image' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

            $imagePath1 = null;
            $imagePath2 = null;

            if ($request->has('process_thumbnail')) {
                $imagePath1 = $request->file('process_thumbnail')->store('images', 'public');
            }

             if ($request->has('process_image')) {
                $imagePath2 = $request->file('process_image')->store('images', 'public');
            }

            $process_data = new Process();
            $process_data->process_subtitle = $request->process_subtitle;
            $process_data->process_heading = $request->process_heading;
            $process_data->process_text = $request->process_text;
            $process_data->process_video_link = $request->process_video_link;
            $process_data->process_thumbnail = $imagePath1;
            $process_data->process_image = $imagePath2;
            $process_data->process_sub_h1 = $request->process_sub_h1;
            $process_data->process_sub_text1 = $request->process_sub_text1;
            // $process_data->process_sub_h2 = $request->process_sub_h2;
            // $process_data->process_sub_text2 = $request->process_sub_text2;
            $process_data->process_sub_h3 = $request->process_sub_h3;
            $process_data->process_sub_text3 = $request->process_sub_text3;
            $process_data->process_sub_h4 = $request->process_sub_h4;
            $process_data->process_sub_text4 = $request->process_sub_text4;
            $process_data->save();

            return redirect()->back()->with('success', 'Created successfully!');
        }

        return redirect()->back();
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Process $process)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Process $process)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Process $process)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Process $process)
    {
        //
    }
}
