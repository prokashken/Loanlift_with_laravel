<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $dashboard_data = Dashboard::orderBy('id', 'desc')->first();
        
        return view('admin.dashboard',compact('dashboard_data'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Dashboard $dashboard)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dashboard $dashboard)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $dashboard_data = Dashboard::findOrFail($id);

        $dashboard_data->banner_sec = $request->banner_sec;
        $dashboard_data->service_sec = $request->service_sec;
        $dashboard_data->feature_sec = $request->feature_sec;
        $dashboard_data->why_choose = $request->why_choose;
        $dashboard_data->partner_sec = $request->partner_sec;
        $dashboard_data->process_sec = $request->process_sec;
        $dashboard_data->case_study_sec = $request->case_study_sec;
        $dashboard_data->team_sec = $request->team_sec;
        $dashboard_data->testimonial_sec = $request->testimonial_sec;
        $dashboard_data->blog_section = $request->blog_section;
        $dashboard_data->cta_section = $request->cta_section;
        $dashboard_data->save();

        return redirect()->back()->with('success', 'Updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dashboard $dashboard)
    {
        //
    }
}
