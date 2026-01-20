<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\CaseStudyItem;
use Illuminate\Http\Request;

class CaseStudyController extends Controller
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
        $case_study_data =  CaseStudy::orderBy('id','desc')->first();
        $case_study_items = CaseStudyItem::get();
        return view('admin.create.create-case-study-sec',compact('case_study_data','case_study_items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->has('case_study_sub_title') || $request->has('case_study_heading')) {
            
            if ($case_study_data =  CaseStudy::orderBy('id','desc')->first()) {
                
                $case_study_data->case_study_sub_title = $request->case_study_sub_title;
                $case_study_data->case_study_heading = $request->case_study_heading;
                $case_study_data->save();

                return redirect()->back()->with('success','Updated successfully');

            } else {

                $case_study_data = new CaseStudy();
                $case_study_data->case_study_sub_title = $request->case_study_sub_title;
                $case_study_data->case_study_heading = $request->case_study_heading;
                $case_study_data->save();

                return redirect()->back()->with('success','Created successfully');
            }
            
        }else{

            $validatedData = $request->validate([
                'case_study_bg' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

            $imagePath = null;
            
            if ($request->has('case_study_bg')) {
                $imagePath = $request->file('case_study_bg')->store('images', 'public');
            }


            $case_study_item = new CaseStudyItem();


            $case_study_item->case_study_bg = $imagePath;
            $case_study_item->case_study_heading2 = $request->case_study_heading2;
            $case_study_item->case_study_tag = $request->case_study_tag;
            $case_study_item->case_study_client_name = $request->case_study_client_name;
            $case_study_item->save();

            return redirect()->back()->with('success','Created successfully');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(CaseStudy $caseStudy)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $case_study_item =  CaseStudyItem::findOrFail($id);
        return view('admin.edit.edit-case-study-sec',compact('case_study_item'));   
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $case_study_item =  CaseStudyItem::findOrFail($id);

        if ($request->has('case_study_bg')) {
            
            $validatedData = $request->validate([
                'case_study_bg' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);
            
            if ($case_study_item->case_study_bg) {
            
                $path =  storage_path('app/public/'.$case_study_item->case_study_bg);
                if (file_exists($path)) {
                    unlink($path);
                } 
            }

            $imagePath = $request->file('case_study_bg')->store('images', 'public');
            $case_study_item->case_study_bg = $imagePath;
        }
        $case_study_item->case_study_heading2 = $request->case_study_heading2;
        $case_study_item->case_study_tag = $request->case_study_tag;
        $case_study_item->case_study_client_name = $request->case_study_client_name;
        $case_study_item->save();

        return redirect()->back()->with('success','Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $case_study_item =  CaseStudyItem::findOrFail($id);

        if ($case_study_item->case_study_bg) {
        
            $path =  storage_path('app/public/'.$case_study_item->case_study_bg);
            
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $case_study_item->delete();
        
        return redirect()->back()->with('success', 'Deleted successfully!');
    }
}
