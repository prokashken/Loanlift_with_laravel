<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\TeamItem;
use Illuminate\Http\Request;

class TeamController extends Controller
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
        $team_data =  Team::orderBy('id','desc')->first();
        $team_items = TeamItem::get();
        return view('admin.create.create-team-sec',compact('team_data','team_items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->has('team_sub_title') || $request->has('team_heading')) {
            
            if ($team_data =  Team::orderBy('id','desc')->first()) {
                
                $team_data->team_sub_title = $request->team_sub_title;
                $team_data->team_heading = $request->team_heading;
                $team_data->save();

                return redirect()->back()->with('success','Updated successfully');

            } else {

                $team_data = new Team();
                $team_data->team_sub_title = $request->team_sub_title;
                $team_data->team_heading = $request->team_heading;
                $team_data->save();

                return redirect()->back()->with('success','Created successfully');
            }
            
        }else{

            $validatedData = $request->validate([
                'team_img' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

            $imagePath = null;
            
            if ($request->has('team_img')) {
                $imagePath = $request->file('team_img')->store('images/team', 'public');
            }


            $team_item = new TeamItem();


            $team_item->team_img = $imagePath;
            $team_item->team_name = $request->team_name;
            $team_item->team_designation = $request->team_designation;
            $team_item->team_fb_link = $request->team_fb_link;
            $team_item->team_insta_link = $request->team_insta_link;
            $team_item->team_x_link = $request->team_x_link;
            $team_item->team_linkdin_link = $request->team_linkdin_link;
            $team_item->save();

            return redirect()->back()->with('success','Created successfully');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Team $team)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $team_item =  TeamItem::findOrFail($id);
        return view('admin.edit.edit-team-sec',compact('team_item')); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $team_item =  TeamItem::findOrFail($id);

        if ($request->has('team_img')) {
            
            $validatedData = $request->validate([
                'team_img' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

            if ($team_item->team_img) {
            
                $path =  storage_path('app/public/'.$team_item->team_img);
                if (file_exists($path)) {
                    unlink($path);
                } 
            }

            $imagePath = $request->file('team_img')->store('images/team', 'public');
            $team_item->team_img = $imagePath;
        }

        $team_item->team_img = $imagePath;
        $team_item->team_name = $request->team_name;
        $team_item->team_designation = $request->team_designation;
        $team_item->team_fb_link = $request->team_fb_link;
        $team_item->team_insta_link = $request->team_insta_link;
        $team_item->team_x_link = $request->team_x_link;
        $team_item->team_linkdin_link = $request->team_linkdin_link;
        $team_item->save();

        return redirect()->back()->with('success','Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $team_item =  TeamItem::findOrFail($id);
        if ($team_item->team_img) {
        
            $path =  storage_path('app/public/'.$team_item->team_img);
            if (file_exists($path)) {
                unlink($path);
            }
        }
        $team_item->delete();
        
        return redirect()->back()->with('success', 'Deleted successfully!');
    }
}
