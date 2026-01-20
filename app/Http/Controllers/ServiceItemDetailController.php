<?php

namespace App\Http\Controllers;

use App\Models\ServiceItemDetail;
use App\Models\ServiceItem;
use Illuminate\Http\Request;

class ServiceItemDetailController extends Controller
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

        $items_details = ServiceItemDetail::get();
        $service_items = ServiceItem::get();
        return view('admin.create.create-service-item-details-sec',compact('items_details','service_items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       
        if ($request->has('detail_bullet')) {
            
            $validatedData = $request->validate([
                'detail_bullet' => 'required|string',
            ]);

            $detail_bullet = $validatedData['detail_bullet'];

            // Load or create the record
            
                $item_details = ServiceItemDetail::findOrFail($request->from_bullet);
                $bullet = $item_details;



            $data = $bullet->detail_bullet ?? [];

            // Determine the next numeric index as a string
            $nextIndex = (string)((count($data) > 0) ? (max(array_map('intval', array_keys($data))) + 1) : 1);

            // Add the new question-answer pair
           $data[$nextIndex] = json_decode(json_encode($detail_bullet));

            // Save it
            $bullet->detail_bullet = $data;
            $bullet->save();
            
            return back()->with('success', 'Bullet Point stored successfully!');
        }

        if ($service_detail_items = ServiceItemDetail::get()) {
            
            $count = $service_detail_items->where('service_item_id', $request->service_item_id)->count();
            if ($count > 0) {
                return redirect()->back()->with('error', 'You already have details for this service, check the table below.');
            }
        }
        
        $validatedData = $request->validate([
            'details_banner_img' => 'mimes:jpeg,png,jpg,gif,svg',
            'first_img' => 'mimes:jpeg,png,jpg,gif,svg',
            'second_img' => 'mimes:jpeg,png,jpg,gif,svg',
            'third_img' => 'mimes:jpeg,png,jpg,gif,svg',
        ]);

        $imagePath1 = null;
        $imagePath2 = null;
        $imagePath3 = null;
        $imagePath4 = null;
        
        if ($request->has('details_banner_img')) {
            $imagePath1 = $request->file('details_banner_img')->store('images/details', 'public');
        }

        if ($request->has('first_img')) {
            $imagePath2 = $request->file('first_img')->store('images/details', 'public');
        }

        if ($request->has('second_img')) {
            $imagePath3 = $request->file('second_img')->store('images/details', 'public');
        }

        if ($request->has('third_img')) {
            $imagePath4 = $request->file('third_img')->store('images/details', 'public');
        }


        $item_details = new ServiceItemDetail();

        $item_details->service_item_id = $request->service_item_id;
        $item_details->details_banner_img = $imagePath1;
        $item_details->first_img = $imagePath2;
        $item_details->second_img = $imagePath3;
        $item_details->third_img = $imagePath4;
        $item_details->p1 = $request->p1;
        $item_details->p2 = $request->p2;

        $item_details->save();

        return redirect()->back()->with('success','Created successfully');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item_details = ServiceItemDetail::findOrFail($id);
        return view('admin.edit.edit-service-item-details-sec',compact('item_details'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'details_banner_img' => 'mimes:jpeg,png,jpg,gif,svg',
            'first_img' => 'mimes:jpeg,png,jpg,gif,svg',
            'second_img' => 'mimes:jpeg,png,jpg,gif,svg',
            'third_img' => 'mimes:jpeg,png,jpg,gif,svg',
        ]);
        
        $item_details =ServiceItemDetail::findOrFail($id);
        
        if ($request->has('details_banner_img')) {
            
            $validatedData = $request->validate([
                'details_banner_img' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

            if ($item_details->details_banner_img) {
            
                $path =  storage_path('app/public/'.$item_details->details_banner_img);
                if (file_exists($path)) {
                    unlink($path);
                } 
            }

            $imagePath1 = $request->file('details_banner_img')->store('images/details', 'public');
            $item_details->details_banner_img = $imagePath1;
        }

        if ($request->has('first_img')) {
            
            $validatedData = $request->validate([
                'first_img' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

            if ($item_details->first_img) {
            
                $path =  storage_path('app/public/'.$item_details->first_img);
                if (file_exists($path)) {
                    unlink($path);
                } 
            }

            $imagePath2 = $request->file('first_img')->store('images/details', 'public');
            $item_details->first_img = $imagePath2;
        }

        if ($request->has('second_img')) {
            
            $validatedData = $request->validate([
                'second_img' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

            if ($item_details->second_img) {
            
                $path =  storage_path('app/public/'.$item_details->second_img);
                if (file_exists($path)) {
                    unlink($path);
                } 
            }

            $imagePath3 = $request->file('second_img')->store('images/details', 'public');
            $item_details->second_img = $imagePath3;
        }

        if ($request->has('third_img')) {
            
            $validatedData = $request->validate([
                'third_img' => 'mimes:jpeg,png,jpg,gif,svg',
            ]);

            if ($item_details->third_img) {
            
                $path =  storage_path('app/public/'.$item_details->third_img);
                if (file_exists($path)) {
                    unlink($path);
                } 
            }

            $imagePath4 = $request->file('third_img')->store('images/details', 'public');
            $item_details->third_img = $imagePath4;
        }

        $item_details->p1 = $request->p1;
        $item_details->p2 = $request->p2;

        $item_details->save();
        return redirect()->back()->with('success','Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        if ($request->has('from_create')) {
            $item_details = ServiceItemDetail::findOrFail($id);

            if ($item_details->details_banner_img) {
            
                $path1 =  storage_path('app/public/'.$item_details->details_banner_img);
                if (file_exists($path1)) {
                    unlink($path1);
                }
            }

            if ($item_details->first_img) {
            
                $path2 =  storage_path('app/public/'.$item_details->first_img);
                if (file_exists($path2)) {
                    unlink($path2);
                }
            }

            if ($item_details->second_img) {
            
                $path3 =  storage_path('app/public/'.$item_details->second_img);
                if (file_exists($path3)) {
                    unlink($path3);
                }
            }

            if ($item_details->third_img) {
            
                $path4 =  storage_path('app/public/'.$item_details->third_img);
                if (file_exists($path4)) {
                    unlink($path4);
                }
            }

            $item_details->delete();

        }else{
            $service = ServiceItemDetail::findOrFail($request->edit); // Load your record
            $data = $service->detail_bullet ?? [];

            unset($data[$id]); // Remove index "1"

            $service->detail_bullet = $data;
            $service->save();
            return redirect()->back()->with('success','Deleted successfully');
        }
    return redirect()->back()->with('success','Deleted successfully');
    }
}
