<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminHome;
use App\Models\FundingApplication;


class AdminHomeController extends Controller
{
    public function index()
    {
        $application_data = FundingApplication::all();
        return view('admin.delete_applications',compact('application_data'));
    }

    public function nexEra()
    {
        $nexEra_data = AdminHome::orderBy('id','desc')->first();

        return view('admin.add_bg_to_application',compact('nexEra_data'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nexera_bg_img' => 'mimes:jpeg,png,jpg,gif,svg',
        ]);

        if ($nexEra_data = AdminHome::orderBy('id','desc')->first()) {
            if ($nexEra_data->nexera_bg_img) {
            
                $path =  storage_path('app/public/'.$nexEra_data->nexera_bg_img);
                if (file_exists($path)) {
                    unlink($path);
                }
            }

            $imagePath = $request->file('nexera_bg_img')->store('images', 'public');
            $nexEra_data->nexera_bg_img = $imagePath;
            $nexEra_data->save();
            return redirect()->back()->with('success', 'Updated successfully!');

        }

        $imagePath = null;
        
        $nexera_data = new AdminHome();

        if ($request->has('nexera_bg_img')) {
            $imagePath = $request->file('nexera_bg_img')->store('images', 'public');
        }

        $nexera_data->nexera_bg_img = $imagePath;

        $nexera_data->save();

        return redirect()->back()->with('success', 'Created successfully!');
        
    }

    public function deleteAll()
    {
        $application_data = FundingApplication::all();
        
        if ($application_data) {
            foreach($application_data as $item)
            {
                if ($item->signature) {
                
                    $path1 =  storage_path('app/public/'.$item->signature);
                    if (file_exists($path1)) {
                        unlink($path1);
                    }
                }

                if ($item->signature2) {
                
                    $path2 =  storage_path('app/public/'.$item->signature2);
                    if (file_exists($path2)) {
                        unlink($path2);
                    }
                }
                $item->delete();
            }
        }
        return redirect()->back()->with('success','Deleted successfully');
    }

    public function destroy($id)
    {
        $application_data = FundingApplication::findOrFail($id);
        if ($application_data->signature) {
        
            $path1 =  storage_path('app/public/'.$application_data->signature);
            if (file_exists($path1)) {
                unlink($path1);
            }
        }

        if ($application_data->signature2) {
        
            $path2 =  storage_path('app/public/'.$application_data->signature2);
            if (file_exists($path2)) {
                unlink($path2);
            }
        }
        $application_data->delete();
        return redirect()->back()->with('success','Deleted successfully');
    }
}
