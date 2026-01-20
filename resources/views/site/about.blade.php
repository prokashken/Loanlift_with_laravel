@extends('site.layouts.app')
@section('content')
	<!-- about three start -->
	<div class="about-four">
	    <div class="about-four-shape-one-1">
	        <img src="{{asset('storage/images/shape/about-shape-1.png')}}" alt="shape" loading="lazy">
	    </div>
	    <div class="about-four-shape-one-2">
	        <img src="{{asset('storage/images/shape/service-shape-2.png')}}" alt="shape" loading="lazy">
	    </div>
	    <div class="container">
	        <div class="row gutter-y-60">
	            <div class="col-xl-7 col-lg-10">
	                <div class="about-four-info">
	                    <div class="heading-box">
	                        <span class="heading-subtitle wow fadeInUp animated animated">🤝 ABOUT US</span>
	                        <h2 class="heading-title wow fadeInUp animated animated">{{$about_data == null ? '' : $about_data->heading}}</h2>
	                    </div>
	                    <div class="section-details">
	                        <p>{{$about_data == null ? '' : $about_data->about_description}}</p>
	                    </div>
	                    <ul class="about-details-four">
	                        <li>
	                            <i class="flaticon-call"></i>
	                            <div class="about-contact-four">
	                                <h6>Call Today</h6>
	                                <p>{{$header_data != null ? $header_data->top_header_phone : ''}}</p>
	                            </div>
	                        </li>
	                        <li>
	                            <img src="{{ $about_data != null ? asset('storage/'.$about_data->ceo_img) : ''}}" alt="ceo-image" loading="lazy">
	                            <div class="about-contact-four">
	                                {{-- <h6>Founder & CEO</h6> --}}
	                                <p>{{$about_data == null ? '' : $about_data->ceo_name}}</p>
	                            </div>
	                            <img src="{{ $about_data != null ? asset('storage/'.$about_data->signature_img) : ''}}" alt="sign" loading="lazy">
	                        </li>
	                    </ul>
	                    <a href="contact-us.html" class="btn btn-outline-secondary">Contact us <i
	                            class="flaticon-next"></i></a>
	                </div>
	            </div>
	            <div class="col-xl-5 col-lg-8 ms-auto">
	                <div class="row gutter-y-30">
	                    <div class="col-sm-7 col-6">
	                        <div class="about-four-image">
	                            <img src="{{ $about_data != null ? asset('storage/'.$about_data->img1) : ''}}" alt="about-image" loading="lazy">
	                        </div>
	                    </div>
	                    <div class="col-sm-5 col-6 ">
	                        <div class="about-four-right">
	                            <div class="about-four-images">
	                                <img src="{{ $about_data != null ? asset('storage/'.$about_data->img2) : ''}}" alt="about-image" loading="lazy">
	                            </div>
	                            <div class="about-experiences-box">
	                                <div class="about-four-shape"></div>
	                                <h2>{{$why_choose_data != null ? $why_choose_data->chose_years_expertise : ''}}+</h2>
	                                <p>Years Of Experiences</p>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	            </div>
	        </div>
	    </div>
	</div>
	<!-- about three end -->
@endsection