<?php

namespace App\Http\Controllers;

use App\Models\HomeService;
use App\Models\ServiceItem;
use App\Models\ServiceItemDetail;
use Illuminate\Http\Request;

class HomeServiceController extends Controller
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
        $service_data = HomeService::orderBy('id', 'desc')->first();
        $service_items = ServiceItem::get();

        return view('admin.create.create-services-sec',
            compact('service_data','service_items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->has('service_subtitle') || $request->has('service_heading')) {
            if ($service_data = HomeService::orderBy('id', 'desc')->first()) {
                $service_data->service_subtitle = $request->service_subtitle;
                $service_data->service_heading = $request->service_heading;
                $service_data->save();
            }else{
                $service_data = new HomeService();
                $service_data->service_subtitle = $request->service_subtitle;
                $service_data->service_heading = $request->service_heading;
                $service_data->save();
        }   

            return redirect()->back()->with('success', 'Created successfully!');
        }else{

             $validatedData = $request->validate([
                'service_card_bg' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

            $service_items = new ServiceItem();
            $imagePath = null;
            
            if ($request->has('service_card_bg')) {
                $imagePath = $request->file('service_card_bg')->store('images/service', 'public');
            }

            $service_items->service_card_heading = $request->service_card_heading;
            $service_items->service_card_text = $request->service_card_text;
            $service_items->service_card_icon = $request->service_card_icon;
            $service_items->service_card_bg = $imagePath;
            $service_items->save();  
        }
        return redirect()->back()->with('success', 'Created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(HomeService $homeService)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $service_data = HomeService::orderBy('id', 'desc')->first();
        $service_item = ServiceItem::findOrFail($id);

        return view('admin.edit.edit-service-sec',compact('service_data','service_item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $service_item =  ServiceItem::findOrFail($id);

        if ($request->has('service_card_bg')) {
             $validatedData = $request->validate([
                'service_card_bg' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

             if ($service_item->service_card_bg) {
             
                 $path =  storage_path('app/public/'.$service_item->service_card_bg) ;
                 if (file_exists($path)) {
                     unlink($path);
                 }
             }
            $imagePath = $request->file('service_card_bg')->store('images/service', 'public');
            $service_item->service_card_bg = $imagePath;
        }

        $service_item->service_card_heading = $request->service_card_heading;
        $service_item->service_card_text = $request->service_card_text;
        $service_item->service_card_icon = $request->service_card_icon;
        $service_item->save();

        return redirect()->back()->with('success', 'Updated successfully'); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        $service_item = ServiceItem::findOrFail($id);

        if ($service_item->service_card_bg) {
        
            $path =  storage_path('app/public/'.$service_item->service_card_bg) ;
            if (file_exists($path)) {
                unlink($path);
            }
        } 

        $service_detail_items = ServiceItemDetail::where('service_item_id', $id)->get();

        if ($service_detail_items) {
            foreach($service_detail_items as $item)
            {
                if ($item->details_banner_img) {
                
                    $path1 =  storage_path('app/public/'.$item->details_banner_img);
                    if (file_exists($path1)) {
                        unlink($path1);
                    }
                }

                if ($item->first_img) {
                
                    $path2 =  storage_path('app/public/'.$item->first_img);
                    if (file_exists($path2)) {
                        unlink($path2);
                    }
                }

                if ($item->second_img) {
                
                    $path3 =  storage_path('app/public/'.$item->second_img);
                    if (file_exists($path3)) {
                        unlink($path3);
                    }
                }

                if ($item->third_img) {
                
                    $path4 =  storage_path('app/public/'.$item->third_img);
                    if (file_exists($path4)) {
                        unlink($path4);
                    }
                }

                $item->delete();
            }

        }

        $service_item->delete();
        return redirect()->back()->with('success', 'Deleted successfully');
    }
}
