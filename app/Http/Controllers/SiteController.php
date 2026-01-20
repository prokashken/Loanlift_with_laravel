<?php

namespace App\Http\Controllers;

use App\Models\HomeHeader;
use App\Models\AdminHome;
use App\Models\HomeBanner;
use App\Models\Dashboard;
use App\Models\HomeService;
use App\Models\ServiceItem;
use App\Models\HomeFeature;
use App\Models\FeatureItem;
use App\Models\Partner;
use App\Models\WhyChoose;
use App\Models\Process;
use App\Models\CaseStudy;
use App\Models\CaseStudyItem;
use App\Models\Team;
use App\Models\TeamItem;
use App\Models\Testimonial;
use App\Models\TestimonialItem;
use App\Models\Blog;
use App\Models\BlogItem;
use App\Models\Contact;
use App\Models\Cta;
use App\Models\About;
use App\Models\Service;
use App\Models\ContactForm;
use App\Models\ServiceItemDetail;
use App\Mail\NotificationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;


class SiteController extends Controller
{
    public function index()
    {
        $header_data =  HomeHeader::orderBy('id', 'desc')->first();
        $banner_data =  HomeBanner::orderBy('id', 'desc')->first();
        $dashboard_data = Dashboard::orderBy('id', 'desc')->first();
        $service_data = HomeService::orderBy('id', 'desc')->first();
        $feature_data = HomeFeature::orderBy('id', 'desc')->first();
        $why_choose_data = WhyChoose::orderBy('id', 'desc')->first();
        $process_data = Process::orderBy('id','desc')->first();
        $case_study_data = CaseStudy::orderBy('id','desc')->first();
        $team_data =  Team::orderBy('id','desc')->first();
        $testimonial_data =  Testimonial::orderBy('id','desc')->first();
        $testimonial_items = TestimonialItem::get();
        $blog_data =  Blog::orderBy('id','desc')->first();
        $cta_data =  Cta::orderBy('id','desc')->first();
        $contact_data = Contact::orderBy('id','desc')->first();
        $blog_items = BlogItem::get();
        $team_items = TeamItem::get();
        $partner_items = Partner::get();
        $service_items = ServiceItem::get();
        $feature_items = FeatureItem::get();
        $case_study_items = CaseStudyItem::get();
        $serviceItems = ServiceItemDetail::whereIn('service_item_id', $service_items->pluck('id'))->get()->keyBy('service_item_id');

        
        return view('site.home',compact('header_data','banner_data','dashboard_data','service_data','service_items','feature_data','feature_items','why_choose_data','partner_items','process_data','case_study_data','case_study_items','team_data','team_items','testimonial_data','testimonial_items','blog_data','cta_data','blog_items','contact_data','serviceItems'));
    }

    public function contact()
    {

        $header_data =  HomeHeader::orderBy('id', 'desc')->first();
        $banner_data =  HomeBanner::orderBy('id', 'desc')->first();
        $dashboard_data = Dashboard::orderBy('id', 'desc')->first();
        $contact_data = Contact::orderBy('id','desc')->first();
        $service_items = ServiceItem::get();
        $serviceItems = ServiceItemDetail::whereIn('service_item_id', $service_items->pluck('id'))->get()->keyBy('service_item_id');

        return view('site.contact',compact('header_data','banner_data','dashboard_data','contact_data','service_items','serviceItems'));
    }

    public function privacy()
    {
        $header_data =  HomeHeader::orderBy('id', 'desc')->first();
        $banner_data =  HomeBanner::orderBy('id', 'desc')->first();
        $dashboard_data = Dashboard::orderBy('id', 'desc')->first();
        $contact_data = Contact::orderBy('id','desc')->first();
        $service_items = ServiceItem::get();
        $serviceItems = ServiceItemDetail::whereIn('service_item_id', $service_items->pluck('id'))->get()->keyBy('service_item_id');

        return view('site.privacy',compact('header_data','banner_data','dashboard_data','contact_data','service_items','serviceItems'));

    }

    public function about()
    {
        $header_data =  HomeHeader::orderBy('id', 'desc')->first();
        $banner_data =  HomeBanner::orderBy('id', 'desc')->first();
        $dashboard_data = Dashboard::orderBy('id', 'desc')->first();
        $contact_data = Contact::orderBy('id','desc')->first();
        $why_choose_data = WhyChoose::orderBy('id', 'desc')->first();
        $about_data = About::orderBy('id','desc')->first();
        $service_items = ServiceItem::get();
        $serviceItems = ServiceItemDetail::whereIn('service_item_id', $service_items->pluck('id'))->get()->keyBy('service_item_id');

        return view('site.about',compact('header_data','banner_data','dashboard_data','contact_data','service_items','about_data','why_choose_data','serviceItems'));
    }


    public function serviceDetails(string $id)
    {
        $header_data =  HomeHeader::orderBy('id', 'desc')->first();
        $banner_data =  HomeBanner::orderBy('id', 'desc')->first();
        $dashboard_data = Dashboard::orderBy('id', 'desc')->first();
        $contact_data = Contact::orderBy('id','desc')->first();
        $why_choose_data = WhyChoose::orderBy('id', 'desc')->first();
        $service_items = ServiceItem::get(); //all the services
        $service_item = ServiceItemDetail::where('service_item_id', $id)->firstOrFail(); // item details like service_item_id,p1,p2
        $service_item_name = ServiceItem::findOrFail($service_item->service_item_id);
        $service_deatils_page = Service::orderBy('id','desc')->first(); // details of static page
        $about_data = About::orderBy('id','desc')->first();
        $cta_data =  Cta::orderBy('id','desc')->first();
        $serviceItems = ServiceItemDetail::whereIn('service_item_id', $service_items->pluck('id'))->get()->keyBy('service_item_id');



        return view('site.service_details',compact('header_data','banner_data','dashboard_data','contact_data','service_items','service_item','why_choose_data','about_data','service_deatils_page','service_item_name','cta_data','serviceItems'));
    }

    public function store(Request $request)
    {

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => env('RECAPTCHA_SECRET_KEY'),
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]);

            $data = $response->json();

            if (!$data['success']) {
                return back()->withErrors(['captcha' => 'reCAPTCHA validation failed. Please try again.']);
            }
            
        $request->validate([
            'name' => 'nullable|string|max:255',
            'mobile_number' => 'nullable|string|max:15', // Adjust max length based on mobile number format
            'email' => 'nullable|email|max:255',
            'loan_type' => 'nullable|string|max:255',
            'massage' => 'nullable|string|max:2000' // Adjust max length for user input constraints
        ]);

        $form_data = new ContactForm();

        $form_data->name = $request->name;
        $form_data->mobile_number = $request->mobile_number;
        $form_data->email = $request->email;
        $form_data->loan_type = $request->loan_type;
        $form_data->massage = $request->massage;
        $form_data->save();

        try{
             Mail::to(config('mail.admin_email'))->queue(new NotificationMail($form_data));
        }catch (\Exception $e) {
            // Catch any exceptions that occur during email sending
            Log::error('Failed to send email: ' . $e->getMessage());

            // Optionally, you can return an error response or take other actions
            return response()->json(['message' => 'Failed to send email. Please try again later.'], 500);
        }

        return redirect()->back()->with('success','Submitted successfully');
    }

    public function nexera()
    {
        $nexEra_data = AdminHome::orderBy('id','desc')->first();
        return view('site.nex_form',compact('nexEra_data'));
    }
}
