<?php

namespace App\Http\Controllers;

use App\Models\HomeHeader;
use Illuminate\Http\Request;

class HomeHeaderController extends Controller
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
        $header_data =  HomeHeader::orderBy('id', 'desc')->first();

        return view('admin.create.create-header-sec',compact('header_data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    
        if ($header_data =  HomeHeader::orderBy('id', 'desc')->first()) {
            if ($request->has('header_logo')) {

                $validatedData = $request->validate([
                    'header_logo' => 'required|mimes:jpeg,png,jpg,gif,svg|max:2048',
                ]);

                $path =  storage_path('app/public/'.$header_data->header_logo);
                if (file_exists($path)) {
                    unlink($path);
                }

                $imagePath = $request->file('header_logo')->store('images', 'public');
                $header_data->header_logo = $imagePath;
            }

                $header_data->top_header_address = $request->top_header_address;
                $header_data->top_header_email = $request->top_header_email;
                $header_data->top_header_phone = $request->top_header_phone;
                $header_data->top_header_fb = $request->top_header_fb;
                $header_data->top_header_x = $request->top_header_x;
                $header_data->top_header_instagram = $request->top_header_instagram;
                $header_data->top_header_linkdin = $request->top_header_linkdin;
                $header_data->top_header_help = $request->top_header_help;
                $header_data->top_header_about = $request->top_header_about;
                $header_data->top_header_content = $request->top_header_content;
                $header_data->fb = $request->fb;
                $header_data->x = $request->x;
                $header_data->instagram = $request->instagram;
                $header_data->linkdin = $request->linkdin;
                $header_data->save();

                return redirect()->back()->with('success', 'Updated successfully!');
        } else {
            
            $validatedData = $request->validate([
                'header_logo' => 'required|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $header_data =  new HomeHeader();
            
            $imagePath = null;
            if ($request->has('header_logo')) {
                $imagePath = $request->file('header_logo')->store('images', 'public');
            }

            $header_data->header_logo = $imagePath;
            $header_data->top_header_address = $request->top_header_address;
            $header_data->top_header_email = $request->top_header_email;
            $header_data->top_header_phone = $request->top_header_phone;
            $header_data->top_header_fb = $request->top_header_fb;
            $header_data->top_header_x = $request->top_header_x;
            $header_data->top_header_instagram = $request->top_header_instagram;
            $header_data->top_header_linkdin = $request->top_header_linkdin;
            $header_data->top_header_help = $request->top_header_help;
            $header_data->top_header_about = $request->top_header_about;
            $header_data->top_header_content = $request->top_header_content;
            $header_data->fb = $request->fb;
            $header_data->x = $request->x;
            $header_data->instagram = $request->instagram;
            $header_data->linkdin = $request->linkdin;
            $header_data->save();

            return redirect()->back()->with('success', 'Created successfully!');   

        }
    }

    /**
     * Display the specified resource.
     */
    public function show(HomeHeader $homeHeader)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HomeHeader $homeHeader)
    {
        // $header_data =  HomeHeader::orderBy('id', 'desc')->first();

        // return view('admin.edit.edit-header-sec',compact('header_data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HomeHeader $homeHeader)
    {
        //
    }
}
