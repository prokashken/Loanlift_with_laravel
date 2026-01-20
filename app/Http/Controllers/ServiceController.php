<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $details_data = Service::orderBy('id','desc')->first();
        return view('admin.create.create-service-details-sec',compact('details_data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        if ($request->has('question') || $request->has('answer')) {
            
            $validatedData = $request->validate([
                'question' => 'required|string',
                'answer' => 'required|string',
            ]);

            $question = $validatedData['question'];
            $answer = $validatedData['answer'];

            // Load or create the record
            if ($details_data =Service::orderBy('id','desc')->first()) {
                $qa_pairs = $details_data;
            }else{

                $qa_pairs = new Service();
            }
            

            $data = $qa_pairs->qa_pairs ?? [];

            // Determine the next numeric index as a string
            $nextIndex = (string)((count($data) > 0) ? (max(array_map('intval', array_keys($data))) + 1) : 1);

            // Add the new question-answer pair
            $data[$nextIndex] = [
                $question => $answer,
            ];

            // Save it
            $qa_pairs->qa_pairs = $data;
            $qa_pairs->save();
            return back()->with('success', 'Question-Answer pairs stored successfully!');
        }

        if ($details_data =Service::orderBy('id','desc')->first()) {
            
            if ($request->has('card_bg_img')) {
                
                $validatedData = $request->validate([
                    'card_bg_img' => 'mimes:jpeg,png,jpg,gif,svg',
                ]);

                if ($details_data->card_bg_img) {
                
                    $path =  storage_path('app/public/'.$details_data->card_bg_img);
                    if (file_exists($path)) {
                        unlink($path);
                    } 
                }

                $imagePath5 = $request->file('card_bg_img')->store('images/details', 'public');
                $details_data->card_bg_img = $imagePath5;
            }

            $details_data->card_headline = $request->card_headline;
            $details_data->show_first_img = $request->show_first_img;
            $details_data->show_second_third_img = $request->show_second_third_img;
            $details_data->show_download = $request->show_download;
            $details_data->show_card = $request->show_card;
            $details_data->show_questions = $request->show_questions;

            $details_data->save();
            return redirect()->back()->with('success','Updated successfully');

        }else{
           
             $validatedData = $request->validate([
                 'card_bg_img' => 'mimes:jpeg,png,jpg,gif,svg',
             ]);

             $imagePath5 = null;

             if ($request->has('card_bg_img')) {
                 $imagePath5 = $request->file('card_bg_img')->store('images/details', 'public');
             }
            
            $service = new Service();

            $service->card_bg_img = $imagePath5;
            $service->card_headline = $request->card_headline;
            $service->show_first_img = $request->show_first_img;
            $service->show_second_third_img = $request->show_second_third_img;
            $service->show_download = $request->show_download;
            $service->show_card = $request->show_card;
            $service->show_questions = $request->show_questions;


            $service->save();

            return redirect()->back()->with('success','Created successfully');
        }
       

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
        $service = Service::orderBy('id','desc')->first();
        $data = $service->qa_pairs ?? [];
        $data = $data[$id];
        return view('admin.edit.edit-service-details-sec',compact('data','id'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $service = Service::orderBy('id','desc')->first();
        $data = $service->qa_pairs ?? [];

        $index = $id; // the index you want to edit
        foreach ($data[$index] as $question => $answer) {
            $oldQuestion = $question;
        }
         // the question key you want to replace
        $newQuestion = $request->question;
        $newAnswer = $request->answer;

        // Make sure the index and old question exist
        if (isset($data[$index][$oldQuestion])) {
            // Remove old question
            unset($data[$index][$oldQuestion]);

            // Add new question and answer
            $data[$index][$newQuestion] = $newAnswer;

            // Save back
            $service->qa_pairs = $data;
            $service->save();
        }

        return redirect()->back()->with('success','Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $service = Service::orderBy('id','desc')->first(); // Load your record
        $data = $service->qa_pairs ?? [];

        unset($data[$id]); // Remove index "1"

        $service->qa_pairs = $data;
        $service->save();
        return redirect()->back()->with('success','Deleted successfully');

    }
}
