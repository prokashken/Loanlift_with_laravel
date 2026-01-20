@extends('site.layouts.app')
@section('content')
	<!-- services-details section start -->
	<div class="services-details-section">
	    <div class="container">
	        <div class="row gutter-y-30">
	            <div class="col-lg-8">
	                @if($service_deatils_page != null && $service_deatils_page->show_first_img == 1)         
		                <div class="services-block">
		                    <div class="services-details-image">
		                        <img src="{{$service_item != null ? asset('storage/'.$service_item->first_img) : ''}}" alt="services-image" loading="lazy">
		                    </div>
		                </div>
	                @endif
	                <div class="services-block">
	                    <p>
	                    	{{$service_item != null ? $service_item->p1 : ''}}
	                    </p>
	                </div>
	                @if($service_deatils_page != null && $service_deatils_page->show_second_third_img == 1)         
		                <div class="services-block">
		                    <div class="services-details-image d-flex">
		                        <div>
		                            <img src="{{$service_item != null ? asset('storage/'.$service_item->second_img) : ''}}" loading="lazy">
		                        </div>
		                        <div>
		                            <img src="{{$service_item != null ? asset('storage/'.$service_item->third_img) : ''}}" loading="lazy">
		                        </div>
		                    </div>
		                </div>
	                @endif
	                <div class="services-block">
	                    <p>
	                    	{{$service_item != null ? $service_item->p1 : ''}}
	                    </p>
	                </div>
	                <div class="services-block">
	                	@if($service_item && is_array($service_item->detail_bullet))
	                	    <ul class="features-one-list">
	                	        @forelse($service_item->detail_bullet as $item => $content)
	                	            <li>{{$content}}</li>
	                	        @empty
	                	            <p>No Service</p>
	                	        @endforelse
	                	    </ul>
	                	@endif
	                </div>
	                @if($service_deatils_page != null && $service_deatils_page->show_questions == 1)         
		                <div class="services-block mb-0">
		                    <div class="accordion" id="accordionfaq">
		                    	@php
		                    		$flag = 0;
		                    	@endphp
		                    	@if(isset($service_deatils_page) && !empty($service_deatils_page->qa_pairs))
		                    	    @forelse ($service_deatils_page->qa_pairs as $section => $qa)
		                    	        @foreach ($qa as $question => $answer)
					                        <div class="accordion-item">
					                            <h2 class="accordion-header">
					                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
					                                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
					                                    {{$question}}
					                                </button>
					                            </h2>
					                            <div id="collapseOne" class="accordion-collapse collapse @if($flag == 0) show @endif"
					                                data-bs-parent="#accordionfaq">
					                                <div class="accordion-body">
					                                    <p>{{$answer}}</p>
					                                </div>
					                            </div>
					                        </div>
					                        @php
					                        	$flag++;
					                        @endphp
					                    @endforeach
					                @empty
					                @endforelse
					            @endif
		                    </div>
		                </div>
		            @endif
	            </div>
	            <div class="col-lg-4">
	                <div class="services-sidebar">
	                    <div class="services-block">
	                        <div class="category-widget">
	                            <h4>Service Category</h4>
	                            <ul>
	                            	@if($service_items)
	                	        		@forelse($service_items as $item)

		                                <li class="@if($item->id == $service_item->service_item_id) active @endif"><a href="{{route('sites.details',$item->id)}}">{{$item->service_card_heading}}<i class="flaticon-right-arrow"></i></a>
		                                </li>
		                                @empty
		                                	<p>No service registerd yet</p>
		                                @endforelse
	                                @endif
	                            </ul>
	                        </div>
	                    </div>
	                    @if($service_deatils_page != null && $service_deatils_page->show_download == 1)
		                    <div class="services-block">
		                        <h4>Download Brochure</h4>
		                        <a href="javascript:()" download="banner-three-thumb.jpg" class="download-pdf"><i class="flaticon-pdf"></i>Download PDF File <i
		                                class="flaticon-downloads"></i></a>
		                    </div>
	                    @endif
	                    @if($service_deatils_page != null && $service_deatils_page->show_card == 1)         
		                    <div class="services-block mb-0">
		                        <div class="bolg-cta-widget">
		                        	<div class="bolg-cta-widget" style="background-image: url('{{$service_deatils_page != null ? asset('storage/'.$service_deatils_page->card_bg_img) : ''}}'); background-size: cover; background-position: center; position: relative; padding: 58px 15px;">
			                            <div class="bolg-cta-widget-inner">
			                                <img src="{{asset('storage/images/favicon-2.png')}}" alt="logo" loading="lazy">
			                                <h3>{{$service_deatils_page !=null ? $service_deatils_page->card_headline : ''}}</h3>
			                                <p class="lead"><a href="{{$header_data != null ? $header_data->top_header_phone : '' }}"><i class="flaticon-phone"></i>{{$header_data != null ? $header_data->top_header_phone : '' }}</a>
			                                </p>
			                                <a href="{{route('sites.nexera')}}" class="btn btn-primary">Get Started <i
			                                        class="flaticon-next"></i></a>
			                            </div>
			                        </div>
			                    </div>
		                	</div>
		                @endif
		            </div>
		        </div>
		    </div>
		</div>
	</div>
	@if($dashboard_data != null && $dashboard_data->cta_section == 1)
	    <!-- cta one start -->
	    @include('site.components.cta')
	    <!-- cta one end -->
	@endif
@endsection