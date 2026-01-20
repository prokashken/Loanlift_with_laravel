<?php

namespace App\Http\Controllers;

use App\Models\WhyChoose;
use Illuminate\Http\Request;

class WhyChooseController extends Controller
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

        $why_choose_data = WhyChoose::orderBy('id', 'desc')->first();

        return view('admin.create.create-why-choose-sec',
            compact('why_choose_data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($why_choose = WhyChoose::orderBy('id', 'desc')->first()) {
            
            if($request->has('chose_image')){
                $validatedData = $request->validate([
                    'chose_image' => 'mimes:jpeg,png,jpg,gif,svg|max:2048',
                ]);

                if ($why_choose->chose_image) {

                    $path =  storage_path('app/public/'.$why_choose->chose_image);
                    if (file_exists($path)) {
                        unlink($path);
                    }
                }

                $imagePath = $request->file('chose_image')->store('images', 'public');
                $why_choose->chose_image = $imagePath;
            }

            $why_choose->chose_subtitle = $request->chose_subtitle;
            $why_choose->chose_heading = $request->chose_heading;
            $why_choose->chose_sub_h1 = $request->chose_sub_h1;
            $why_choose->chose_sub_text1 = $request->chose_sub_text1;
            $why_choose->chose_sub_h2 = $request->chose_sub_h2;
            $why_choose->chose_sub_text2 = $request->chose_sub_text2;
            $why_choose->chose_sub_h3 = $request->chose_sub_h3;
            $why_choose->chose_sub_text3 = $request->chose_sub_text3;
            $why_choose->chose_years_expertise = $request->chose_years_expertise;
            $why_choose->chose_loan_approved = $request->chose_loan_approved;
            $why_choose->chose_satisfied_clients = $request->chose_satisfied_clients;
            $why_choose->save();

            return redirect()->back()->with('success', 'Updated successfully!');
        }else{

            $validatedData = $request->validate([
                'chose_image' => 'mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $why_choose = new WhyChoose();

            $imagePath = $request->file('chose_image')->store('images', 'public');
            $why_choose->chose_subtitle = $request->chose_subtitle;
            $why_choose->chose_heading = $request->chose_heading;
            $why_choose->chose_image = $imagePath;
            $why_choose->chose_sub_h1 = $request->chose_sub_h1;
            $why_choose->chose_sub_text1 = $request->chose_sub_text1;
            $why_choose->chose_sub_h2 = $request->chose_sub_h2;
            $why_choose->chose_sub_text2 = $request->chose_sub_text2;
            $why_choose->chose_sub_h3 = $request->chose_sub_h3;
            $why_choose->chose_sub_text3 = $request->chose_sub_text3;
            $why_choose->chose_years_expertise = $request->chose_years_expertise;
            $why_choose->chose_loan_approved = $request->chose_loan_approved;
            $why_choose->chose_satisfied_clients = $request->chose_satisfied_clients;
            $why_choose->save();

            return redirect()->back()->with('success', 'Created successfully!');
        }
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(WhyChoose $whyChoose)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WhyChoose $whyChoose)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WhyChoose $whyChoose)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WhyChoose $whyChoose)
    {
        //
    }
}
