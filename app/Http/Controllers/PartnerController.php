<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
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
        // $partner_data = Partner::orderBy('id','desc')->first();
        $partner_items = Partner::get();

        return view('admin.create.create-partner-sec',compact('partner_items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'partner_logo' => 'mimes:jpeg,png,jpg,gif,svg',
        ]);

        $imagePath = null;
        
        $partner_data = new Partner();
        if ($request->has('partner_logo')) {
            $imagePath = $request->file('partner_logo')->store('images/partner', 'public');
        }

        $partner_data->partner_logo = $imagePath;
        $partner_data->save();

        return redirect()->back()->with('success', 'Created successfully!');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Partner $partner)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $partner_data = Partner::findOrFail($id);

        return view('admin.edit.edit-partner-sec',compact('partner_data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $partner_data =  Partner::findOrFail($id);

        if($request->has('partner_logo')){
            $validatedData = $request->validate([
                'partner_logo' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

             if ($partner_data->partner_logo) {
             
                 $path =  storage_path('app/public/'.$partner_data->partner_logo);
                 if (file_exists($path)) {
                     unlink($path);
                 }
             }

             $imagePath = $request->file('partner_logo')->store('images/partner', 'public');
             $partner_data->partner_logo = $imagePath;
             $partner_data->save();

        }

        return redirect()->back()->with('success', 'Updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $partner_data =  Partner::findOrFail($id);
        if ($partner_data->partner_logo) {
        
            $path =  storage_path('app/public/'.$partner_data->partner_logo);
            if (file_exists($path)) {
                unlink($path);
            }
        }
        $partner_data->delete();
        
        return redirect()->back()->with('success', 'Deleted successfully!');
    }
}
