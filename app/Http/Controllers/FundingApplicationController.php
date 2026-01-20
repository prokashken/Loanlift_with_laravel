<?php

namespace App\Http\Controllers;

use App\Models\FundingApplication;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use setasign\Fpdi\Fpdi;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\ApplicationSubmitted;
use Spatie\Dropbox\Client as DropboxClient;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\DropboxToken;
use App\Services\DropboxService;

class FundingApplicationController extends Controller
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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        
        $validatedData = $request->validate([
            'funding_amount' => 'required|numeric|min:0',
            'business_start_date' => 'required|string|max:255',
            'gross_annual_sales' => 'required|numeric|min:0',
            'use_of_proceeds' => 'nullable|string|max:500',

            'company_name' => 'required|string|max:255',
            'street_address' => 'required|string|max:255',
            'city_state_zip1' => 'required|string|max:255',
            'business_phone' => 'required|string|max:20',
            'website' => 'nullable|string|max:255',
            'industry_type' => 'required|string|max:255',
            'corporate_structure' => 'required|string|max:255',
            'primary_contact' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'dba' => 'nullable|string|max:255',
            'mailing_address' => 'nullable|string|max:255',
            'city_state_zip2' => 'nullable|string|max:255',
            'business_fax' => 'nullable|string|max:20',
            'email' => 'required|email|max:255',
            'tax_id' => 'required|string|max:20',
            'state_of_incorporation' => 'nullable|string|max:255',
            'years_at_location' => 'nullable|numeric|min:0',
            'business_property_status' => 'required|string|max:255',
            'business_property_payment' => 'required|numeric|min:0',

            'name1' => 'required|string|max:255',
            'social_security_number1' => 'required|string',
            'date_of_birth1' => 'required|string|max:255',
            'cell1' => 'required|string|max:20',
            'address1' => 'required|string|max:255',
            'city_state_zip3' => 'required|string|max:255',
            'years_or_months_at_address1' => 'required|numeric|min:0',
            'ownership1' => 'required|numeric|min:0|max:100',

            'name2' => 'nullable|string|max:255',
            'social_security_number2' => 'nullable|string',
            'date_of_birth2' => 'nullable|string|max:255',
            'cell2' => 'nullable|string|max:20',
            'address2' => 'nullable|string|max:255',
            'city_state_zip4' => 'nullable|string|max:255',
            'years_or_months_at_address2' => 'nullable|numeric|min:0',
            'ownership2' => 'nullable|numeric|min:0|max:100',

            'have_any_weekly_payments' => 'nullable|string|max:255',
            'with_whome' => 'nullable|string|max:255',
            'remaining_balance' => 'nullable|numeric|min:0',
            'bankruptcy' => 'nullable|string|max:255',
            'seasonality' => 'nullable|string|max:255',

            'bank_statment_files' => 'required|array|max:4',
            'bank_statment_files.*' => 'required|file|mimes:pdf,jpg,jpeg,png',

            'agree' => 'required|string|max:255',
            'signature' => 'required|string',
            'your_name' => 'required|string|max:255',
            'sign_date' => 'required|string|max:255',
           'signature2' => 'nullable|required_with:social_security_number2,date_of_birth2,cell2,address2,city_state_zip4,years_or_months_at_address2,ownership2|string',
           'your_name2' => 'nullable|required_with:social_security_number2,date_of_birth2,cell2,address2,city_state_zip4,years_or_months_at_address2,ownership2|string|max:255',
           'sign_date2' => 'nullable|required_with:social_security_number2,date_of_birth2,cell2,address2,city_state_zip4,years_or_months_at_address2,ownership2|string|max:255',
        ],[
            'signature2.required_with' => 'Signature for second owner is required when any relevant fields are provided from Business Owner/Officer #2 (IF APPLICABLE) section.',
            'your_name2.required_with' => 'Second Owner name  is required when any relevant fields are provided from Business Owner/Officer #2 (IF APPLICABLE) section.',
            'sign_date2.required_with' => 'Sign date for second owner is required when any relevant fields are provided from Business Owner/Officer #2 (IF APPLICABLE) section.',
        ]);

       $timestamp = time();
       $currentDate = date('m-d-Y'); // Format: mm-dd-yyyy
       $applicant_name = $request->your_name;
       $folderName = "bank-statements/{$applicant_name}_{$currentDate}_{$timestamp}";
       $dropboxPathPrefix = "/{$folderName}"; // Dropbox needs leading slash for API

        $uploaded = [];

        // $user = auth()->user(); 

        $token = DropboxToken::where('user_id', 2)->first();

        if (!$token) {
            return redirect()->route('dropbox.connect')->with('error', 'Please connect Dropbox first.');
        }

        // OPTIONAL: Check if access token is expired and refresh if needed
        if (now()->gte($token->token_expires_at)) {
            $token = DropboxService::refreshAccessToken($token); // assuming you've created this method
        }

        // Now use the current access token
        $client = new DropboxClient($token->access_token);
        // $client = new DropboxClient(env('DROPBOX_ACCESS_TOKEN'));

        config([
            'filesystems.disks.dropbox.authorization_token' => $token->access_token,
        ]);

        foreach ($request->file('bank_statment_files') as $file) {
            $filename = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
            $dropboxPath = "{$folderName}/{$filename}";

            $stream = fopen($file->getRealPath(), 'r');

            if ($stream) {
                Storage::disk('dropbox')->put($dropboxPath, $stream);
                $uploaded[] = $dropboxPath;
            } else {
                Log::error("Failed to open stream for file: " . $file->getClientOriginalName());
            }
        }

        // Generate shareable folder link
        try {
            $sharedFolder = $client->createSharedLinkWithSettings($dropboxPathPrefix);
            $sharedLink = str_replace('?dl=0', '?raw=1', $sharedFolder['url']); // Optional direct access
        } catch (\Exception $e) {
            $sharedLink = null;
            Log::error("Dropbox folder share link failed: " . $e->getMessage());
        }

        // return response()->json([
        //     'message' => 'All files uploaded successfully!',
        //     'folder' => $folderName,
        //     'shared_url' => $sharedLink,
        //     'files' => $uploaded,
        // ]);


    $imageData = $request->input('signature');

    // Make sure it's valid base64
    if (!str_contains($imageData, ';base64,')) {
        return back()->withErrors(['signature' => 'Invalid signature image.']);
    }

    [$meta, $data] = explode(';base64,', $imageData);
    $decoded = base64_decode($data);

    $manager = new ImageManager(new Driver());

    $image = $manager->read($decoded)->resize(200, 20);
    $fileName = 'signature_' . time() . '.png';
    $filePath = 'signatures/' . $fileName;

    Storage::disk('public')->put($filePath, (string) $image->toPng());

    $filePath2 = null;
    if ($request->has('signature2') && !empty($request->input('signature2'))) {
        $imageData2 = $request->input('signature2');

        // Make sure it's valid base64
        if (!str_contains($imageData2, ';base64,')) {
            return back()->withErrors(['signature2' => 'Invalid signature image.']);
        }

        [$meta2, $data2] = explode(';base64,', $imageData2);
        $decoded2 = base64_decode($data2);

        $manager2 = new ImageManager(new Driver());

        $image2 = $manager2->read($decoded2)->resize(200, 20);
        $fileName2 = 'signature2_' . time() . '.png';
        $filePath2 = 'signatures/' . $fileName2;

        Storage::disk('public')->put($filePath2, (string) $image2->toPng());
    }


        $application_data = new FundingApplication();

        $application_data->funding_amount = $request->funding_amount;
        $application_data->business_start_date = $request->business_start_date;
        $application_data->gross_annual_sales = $request->gross_annual_sales;
        $application_data->use_of_proceeds = $request->use_of_proceeds;

        $application_data->company_name = $request->company_name;
        $application_data->street_address = $request->street_address;
        $application_data->city_state_zip1 = $request->city_state_zip1;
        $application_data->business_phone = $request->business_phone;
        $application_data->website = $request->website;
        $application_data->industry_type = $request->industry_type;
        $application_data->corporate_structure = $request->corporate_structure;

        $application_data->primary_contact = $request->primary_contact;
        $application_data->title = $request->title;
        $application_data->dba = $request->dba;
        $application_data->mailing_address = $request->mailing_address;
        $application_data->city_state_zip2 = $request->city_state_zip2;
        $application_data->business_fax = $request->business_fax;
        $application_data->email = $request->email;
        $application_data->tax_id = $request->tax_id;
        $application_data->state_of_incorporation = $request->state_of_incorporation;
        $application_data->years_at_location = $request->years_at_location;
        $application_data->business_property_status = $request->business_property_status;
        $application_data->business_property_payment = $request->business_property_payment;

        $application_data->name1 = $request->name1;
        $application_data->social_security_number1 = $request->social_security_number1;
        $application_data->date_of_birth1 = $request->date_of_birth1;
        $application_data->cell1 = $request->cell1;
        $application_data->address1 = $request->address1;
        $application_data->city_state_zip3 = $request->city_state_zip3;
        $application_data->years_or_months_at_address1 = $request->years_or_months_at_address1;
        $application_data->ownership1 = $request->ownership1;

        $application_data->name2 = $request->name2;
        $application_data->social_security_number2 = $request->social_security_number2;
        $application_data->date_of_birth2 = $request->date_of_birth2;
        $application_data->cell2 = $request->cell2;
        $application_data->address2 = $request->address2;
        $application_data->city_state_zip4 = $request->city_state_zip4;
        $application_data->years_or_months_at_address2 = $request->years_or_months_at_address2;
        $application_data->ownership2 = $request->ownership2;

        $application_data->have_any_weekly_payments = $request->have_any_weekly_payments;
        $application_data->with_whome = $request->with_whome;
        $application_data->remaining_balance = $request->remaining_balance;
        $application_data->bankruptcy = $request->bankruptcy;
        $application_data->seasonality = $request->seasonality;
        $application_data->bank_statment_files = $sharedLink;

        $application_data->agree = $request->agree;
        $application_data->signature = $filePath;
        $application_data->your_name = $request->your_name;
        $application_data->sign_date = $request->sign_date;

        if ($request->has('signature2') || $request->has('your_name2') || $request->has('sign_date2')) {
            $application_data->signature2 = $filePath2;
            $application_data->your_name2 = $request->your_name2;
            $application_data->sign_date2 = $request->sign_date2;
        }

        $application_data->save();

        return $this->fill($application_data,$sharedLink,$folderName);

        // return redirect()->back()->with('success','Submitted successfully');
    }

    public function fill(FundingApplication $application_data, string $sharedLink, string $folderName )
       {
            
            $pdf = new Fpdi();

            // Load the PDF (must be a "flattened" version with no special compression)
            $sourceFile = storage_path('app/public/Nex.pdf'); // <- Use resaved version!
            $pageCount = $pdf->setSourceFile($sourceFile);

            // Import first page
            $template = $pdf->importPage(1);
            $pdf->AddPage();
            $pdf->useTemplate($template);


            if ($application_data->business_property_status == 'Rent') {
                // Business property status Rent
                $pdf->SetFont('ZapfDingbats', '', 12); // Use built-in symbol font
                $pdf->SetXY(41, 109);                   // Set position on page
                $pdf->Cell(10, 10, chr(51), 0, 1); 
            }

            if ($application_data->business_property_status == 'Own') {
                // Business property status Own
                $pdf->SetFont('ZapfDingbats', '', 12);
                $pdf->SetXY(57, 109);                  
                $pdf->Cell(10, 10, chr(51), 0, 1); 

            }

            //MISCELLANEOUS
            if ($application_data->have_any_weekly_payments == 'yes') {
                // Do you have any outstanding business loans, advances, yes
                $pdf->SetFont('ZapfDingbats', '', 12); 
                $pdf->SetXY(78, 181);                   
                $pdf->Cell(10, 10, chr(51), 0, 1); 
            }

            if ($application_data->have_any_weekly_payments == 'no') {
                // Do you have any outstanding business loans, advances, no
                $pdf->SetFont('ZapfDingbats', '', 12); 
                $pdf->SetXY(93, 181);                   
                $pdf->Cell(10, 10, chr(51), 0, 1); 
            }

            if ($application_data->bankruptcy == 'yes') {
                // Are you contemplating filing for bankruptcy? yes
                $pdf->SetFont('ZapfDingbats', '', 12); 
                $pdf->SetXY(181, 180);                   
                $pdf->Cell(10, 10, chr(51), 0, 1); 
            }

            if ($application_data->bankruptcy == 'no') {
                // Are you contemplating filing for bankruptcy? no
                $pdf->SetFont('ZapfDingbats', '', 12); 
                $pdf->SetXY(194, 180);                   
                $pdf->Cell(10, 10, chr(51), 0, 1); 
            }


            if ($application_data->seasonality == 'yes') {
                // is there seasonality in your business? yes
                $pdf->SetFont('ZapfDingbats', '', 12); 
                $pdf->SetXY(181, 188);                  
                $pdf->Cell(10, 10, chr(51), 0, 1); 
            }

            if ($application_data->seasonality == 'no') {
                // is there seasonality in your business? no
                $pdf->SetFont('ZapfDingbats', '', 12); 
                $pdf->SetXY(194, 188);                  
                $pdf->Cell(10, 10, chr(51), 0, 1); 
            }



            //Inter-Regular text
            $pdf->AddFont('Inter-Regular', '', 'Inter-Regular.php');
            $pdf->SetFont('Inter-Regular', '', 6);

            // fundin request
            $pdf->SetXY(62, 30.5); // Adjust X,Y based on your form layout
            $pdf->Write(0, $application_data->funding_amount); 

            // business start date
            $pdf->SetXY(62, 37);
            $pdf->Write(0, $application_data->business_start_date);

            // annual sales
            $pdf->SetXY(162, 30.5);
            $pdf->Write(0, $application_data->gross_annual_sales);

            // use of proceeds
            // $text = "This is a long dynamic input from the user that will wrap to the next line when it exceeds the width of the text box.This is a long dynamic input from the user that will";
            
            $pdf->SetXY(161, 36);
            $pdf->MultiCell(46, 2.5, $application_data->use_of_proceeds, 0);

            // Merchant Information

            // company name
            $pdf->SetXY(40.8, 60);
            $pdf->Write(0, $application_data->company_name);

            // street address
            $pdf->SetXY(40.8, 66.2);
            $pdf->Write(0, $application_data->street_address);

            // City,state,zip
            $pdf->SetXY(40.8, 72.2);
            $pdf->Write(0, $application_data->city_state_zip1);

            // Business phone
            $pdf->SetXY(40.8, 78.2);
            $pdf->Write(0, $application_data->business_phone);

            // website
            $pdf->SetXY(40.8, 84.2);
            $pdf->Write(0, $application_data->website);

            // industry type
            $pdf->SetXY(40.8, 90.2);
            $pdf->Write(0, $application_data->industry_type);

            // corporate structure
            $pdf->SetXY(40.8, 96.2);
            $pdf->Write(0, $application_data->corporate_structure);

            // primary contact
            $pdf->SetXY(40.8, 102.2);
            $pdf->Write(0, $application_data->primary_contact);

            // title
            $pdf->SetXY(40.8, 108.2);
            $pdf->Write(0, $application_data->title);

            // Business property payment
            $pdf->SetXY(46, 120.5);
            $pdf->Write(0, $application_data->business_property_payment);


            // Right Side
            //DBA (If different) 
            $pdf->SetXY(148.8, 60);
            $pdf->Write(0, $application_data->dba);

            // Mailing address
            $pdf->SetXY(148.8, 66.2);
            $pdf->Write(0, $application_data->mailing_address);

            // City,state,zip
            $pdf->SetXY(148.8, 72.2);
            $pdf->Write(0, $application_data->city_state_zip2);

            // Business fax
            $pdf->SetXY(148.8, 78.2);
            $pdf->Write(0, $application_data->business_fax);

            // Email
            $pdf->SetXY(148.8, 84.5);
            $pdf->Write(0, $application_data->email);

            // Tax ID
            $pdf->SetXY(148.8, 90.5);
            $pdf->Write(0, $application_data->tax_id);

            // State of incorporation
            $pdf->SetXY(148.8, 96.5);
            $pdf->Write(0, $application_data->state_of_incorporation);

            // Years at this location
            $pdf->SetXY(148.8, 102.5);
            $pdf->Write(0, $application_data->years_at_location);


             // BUSINESS OWNER/OFFICER #1 

            // Name
            $pdf->SetXY(40.2, 137);
            $pdf->Write(0, $application_data->name1);

            // Social Security
            $pdf->SetXY(40.2, 143.2);
            $pdf->Write(0, $application_data->social_security_number1);

            // Cell
            $pdf->SetXY(74, 143.2);
            $pdf->Write(0, $application_data->cell1);

            // date of birth
            $pdf->SetXY(40.2, 149.2);
            $pdf->Write(0, $application_data->date_of_birth1);

            // address
            $pdf->SetXY(40.2, 155.2);
            $pdf->Write(0, $application_data->address1);

            // city,state,zip
            $pdf->SetXY(40.2, 161.2);
            $pdf->Write(0, $application_data->city_state_zip3);

            // years/months at address
            $pdf->SetXY(40.2, 167.2);
            $pdf->Write(0, $application_data->years_or_months_at_address1);

            // ownership
            $pdf->SetXY(74.5, 167.2);
            $pdf->Write(0, $application_data->ownership1);


            // BUSINESS OWNER/OFFICER #1 

            // Name
            $pdf->SetXY(148.5, 137);
            $pdf->Write(0, $application_data->name2);

            // Social Security
            $pdf->SetXY(148.5, 143.2);
            $pdf->Write(0, $application_data->social_security_number2);

            // Cell
            $pdf->SetXY(182.5, 143.2);
            $pdf->Write(0, $application_data->cell2);

            // date of birth
            $pdf->SetXY(148.5, 149.2);
            $pdf->Write(0, $application_data->date_of_birth2);

            // address
            $pdf->SetXY(148.5, 155.2);
            $pdf->Write(0, $application_data->address2);

            // city,state,zip
            $pdf->SetXY(148.5, 161.2);
            $pdf->Write(0, $application_data->city_state_zip4);

            // years/months at addres
            $pdf->SetXY(148.5, 167.2);
            $pdf->Write(0, $application_data->years_or_months_at_address2);

            // ownership%
            $pdf->SetXY(182.5, 167.2);
            $pdf->Write(0, $application_data->ownership2);

            // Miscellaneous Information

            //if yes, whith whome
            $pdf->SetXY(41.2, 193.8);
            $pdf->Write(0, $application_data->with_whome);

            //and what is the remaining balance
            $pdf->SetXY(42.2, 201);
            $pdf->Write(0, $application_data->remaining_balance);

            //signature name print
            $pdf->SetXY(94, 247.5);
            $pdf->Write(0, $application_data->your_name);

            //signature date
            $pdf->SetXY(177, 247.5);
            $pdf->Write(0, $application_data->sign_date);


            //signature2 name print
            $pdf->SetXY(94, 258.5);
            $pdf->Write(0, $application_data->your_name2);

            //signature2 date
            $pdf->SetXY(177, 258.5);
            $pdf->Write(0, $application_data->sign_date2);


            // Signature image
            $signaturePath = public_path('storage/'.$application_data->signature);

            if (file_exists($signaturePath)) {
            $pdf->Image($signaturePath, 30, 243, 40); // X=50, Y=120, width=40mm
            }

            // Signature2 image
            if ($application_data->signature2 != null) {
                $signaturePath2 = public_path('storage/'.$application_data->signature2);
                if (file_exists($signaturePath2)) {
                $pdf->Image($signaturePath2, 30, 254.5, 40); // X=50, Y=120, width=40mm
                }
            }
            

            try {
                $pdfFileName = Str::slug($application_data->your_name) . '_' . time() . '.pdf';

                // Generate PDF content in memory
                $pdfContent = $pdf->Output('', 'S'); // 'S' = return as string

                if (!$pdfContent) {
                    throw new \Exception("Failed to generate PDF content for: {$pdfFileName}");
                }

                // Inject the fresh token from database into the config before using Storage
                $token = DropboxToken::where('user_id', auth()->id() ?? 2)->first(); // fallback to ID 2 if needed

                if (!$token) {
                    throw new \Exception("No Dropbox token found. Please connect Dropbox first.");
                }

                // Refresh token if needed
                if (now()->gte($token->token_expires_at)) {
                    $token = DropboxService::refreshAccessToken($token);
                }

                config([
                    'filesystems.disks.dropbox.authorization_token' => $token->access_token,
                ]);

                // Define Dropbox path and upload
                $dropboxPdfPath = "{$folderName}/{$pdfFileName}";
                Storage::disk('dropbox')->put($dropboxPdfPath, $pdfContent);
                $uploaded[] = $dropboxPdfPath;

            } catch (\Exception $e) {
                Log::error("PDF upload failed: " . $e->getMessage());
            }


            $application_data->pdf = $sharedLink;;
            $application_data->save();


            return $this->sentMail($application_data);
       }

       public function sentMail($application_data)
       {

        try {
            Mail::to(config('mail.admin_email'))->queue(
                new ApplicationSubmitted($application_data));

            return redirect()->back()->with('success','Successfully Submitted');
        } catch (\Exception $e) {
            Log::error('Email Queue Failed: '.$e->getMessage());
            return redirect()->back()->with('error', 'Submission succeeded, but notification failed.');
        }

       }

    /**
     * Display the specified resource.
     */
    public function show(FundingApplication $fundingApplication)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FundingApplication $fundingApplication)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FundingApplication $fundingApplication)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FundingApplication $fundingApplication)
    {
        //
    }
}
