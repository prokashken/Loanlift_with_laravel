<?php

namespace App\Http\Controllers;

use App\Models\Cta;
use Illuminate\Http\Request;

class CtaController extends Controller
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
        $cta_data =  Cta::orderBy('id','desc')->first();
        return view('admin.create.create-cta-sec',compact('cta_data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        if ($cta_data =  Cta::orderBy('id','desc')->first()) {

           if($request->has('cta_logo')){
               $validatedData = $request->validate([
                   'cta_logo' => 'mimes:jpeg,png,jpg,gif,svg',
               ]);

               if ($cta_data->cta_logo) {
                
                   $path =  storage_path('app/public/'.$cta_data->cta_logo);
                   if (file_exists($path)) {
                       unlink($path);
                   }
               }

               $imagePath = $request->file('cta_logo')->store('images', 'public');
               $cta_data->cta_logo = $imagePath;
           }

           $cta_data->cta_text = $request->cta_text;
           $cta_data->save();

           return redirect()->back()->with('success', 'Updated successfully!');
        }else{

           $validatedData = $request->validate([
               'cta_logo' => 'mimes:jpeg,png,jpg,gif,svg',
           ]);

           $imagePath = null;
           
           $cta_data = new Cta();
           if ($request->has('cta_logo')) {
               $imagePath = $request->file('cta_logo')->store('images', 'public');
           }

           $cta_data->cta_logo = $imagePath;
           $cta_data->cta_text = $request->cta_text;
           $cta_data->save();

           return redirect()->back()->with('success', 'Created successfully!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cta $cta)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cta $cta)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cta $cta)
    {
        //
    }
}
