@extends('site.layouts.app')
@section('content')

    @if($dashboard_data != null && $dashboard_data->service_sec == 1)
        <!-- services one start -->
        @include('site.components.services')
        <!-- services one end -->
    @endif
    @if($dashboard_data != null && $dashboard_data->feature_sec == 1)
        <!-- features one start -->
        @include('site.components.features')
        <!-- features one end -->
    @endif
    @if($dashboard_data != null && $dashboard_data->why_choose == 1)
        <!-- why-choos one start -->
        @include('site.components.why-choos')
        <!-- why-choos one end -->
    @endif
    @if($dashboard_data != null && $dashboard_data->partner_sec == 1)
        <!-- partner one start -->
        @include('site.components.partner')
        <!-- partner one end -->
    @endif
    @if($dashboard_data != null && $dashboard_data->process_sec == 1)
        <!-- process one start -->
        @include('site.components.process')
        <!-- process one end -->
    @endif
    @if($dashboard_data != null && $dashboard_data->case_study_sec == 1)
       <!-- case-studies one start -->
       @include('site.components.case-study')
       <!-- case-studies one end -->
    @endif
    @if($dashboard_data != null && $dashboard_data->team_sec == 1)
        <!-- team one start -->
        @include('site.components.team')
        <!-- team one end -->
    @endif
    @if($dashboard_data != null && $dashboard_data->testimonial_sec == 1)
        <!-- testimonial one start -->
        @include('site.components.testimonial')
        <!-- testimonial one end -->
    @endif
    @if($dashboard_data != null && $dashboard_data->blog_section == 1)
       <!-- blog one start -->
       @include('site.components.blog')
       <!-- blog one end -->
    @endif
    @if($dashboard_data != null && $dashboard_data->cta_section == 1)
        <!-- cta one start -->
        @include('site.components.cta')
        <!-- cta one end -->
    @endif

@endsection