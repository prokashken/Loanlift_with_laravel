<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ContactForm;
use Illuminate\Http\Request;

class ContactController extends Controller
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
        $contact_data = Contact::orderBy('id','desc')->first();
        $contact_form_items = ContactForm::get();
        return view('admin.create.create-contact-sec',compact('contact_data','contact_form_items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($contact_data = Contact::orderBy('id','desc')->first()) {
            
            if($request->has('bg')){
                $validatedData = $request->validate([
                    'bg' => 'mimes:jpeg,png,jpg,gif,svg',
                ]);

                 if ($contact_data->bg) {
                 
                     $path =  storage_path('app/public/'.$contact_data->bg);
                     if (file_exists($path)) {
                         unlink($path);
                     }
                 }

                $imagePath1 = $request->file('bg')->store('images', 'public');
                $contact_data->bg = $imagePath1;
            }

            if($request->has('right_banner_img')){
                $validatedData = $request->validate([
                    'right_banner_img' => 'mimes:jpeg,png,jpg,gif,svg',
                ]);

                 if ($contact_data->right_banner_img) {
                 
                     $path =  storage_path('app/public/'.$contact_data->right_banner_img);
                     if (file_exists($path)) {
                         unlink($path);
                     }
                 }

                $imagePath2 = $request->file('right_banner_img')->store('images', 'public');
                $contact_data->right_banner_img = $imagePath2;
            }

            $contact_data->heding = $request->heding;
            $contact_data->right_banner_heading = $request->right_banner_heading;
            $contact_data->right_banner_p1 = $request->right_banner_p1;
            $contact_data->right_banner_p2 = $request->right_banner_p2;
            $contact_data->save();

            return redirect()->back()->with('success','Updated successfully');
            
        }else{

            $validatedData = $request->validate([
                'blog_client_img' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

            $imagePath1 = null;
            $imagePath2 = null;
            
            if ($request->has('bg')) {
                $imagePath1 = $request->file('bg')->store('images', 'public');
            }

            if ($request->has('right_banner_img')) {
                $imagePath2 = $request->file('right_banner_img')->store('images', 'public');
            }

            $contact_data = new Contact();

           $contact_data->bg = $imagePath1;
           $contact_data->right_banner_img = $imagePath2;
           $contact_data->heding = $request->heding;
           $contact_data->right_banner_heading = $request->right_banner_heading;
           $contact_data->right_banner_p1 = $request->right_banner_p1;
           $contact_data->right_banner_p2 = $request->right_banner_p2;
           $contact_data->save();

            return redirect()->back()->with('success','Created successfully');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contact $contact)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $contact_item = ContactForm::findOrFail($id);
        $contact_item->delete();
        return redirect()->back()->with('success','Deleted successfully');
    }
}
