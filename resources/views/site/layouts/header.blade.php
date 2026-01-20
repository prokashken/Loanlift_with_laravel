@php

    if((request()->route()) && (request()->route()->getName() == 'sites.index' )){
        $main_header_sytle = 'main-header';
        $container = 'container-fluid';
        $flag = 1;
    }
    else {
        $main_header_sytle = 'main-header main-header-four';
        $container = 'container';
        $flag = 0;
    }
@endphp
@if($flag == 1)
    <div class="topbar-one">
        <div class="container-fluid">
            <div class="topbar-one-inner">
                <ul class="topbar-one-info white-font">
                    <li>
                        <i class="flaticon-location"></i>
                        <p>{{$header_data != null ? $header_data->top_header_address : ''}}</p>
                    </li>
                    <li>
                        <i class="flaticon-mail"></i>
                        <a href="mailto:{{ $header_data != null ? $header_data->top_header_email : ''}}">{{$header_data != null ? $header_data->top_header_email : ''}}</a>
                    </li>
                    <li>
                        <i class="flaticon-phone-call"></i>
                        <a href="{{$header_data != null ? $header_data->top_header_phone : ''}}">{{$header_data != null ? $header_data->top_header_phone : ''}}</a>
                    </li>
                </ul>
                <div class="topbar-one-right">
                    <ul class="topbar-one-right-one white-font">
                        <li><a href="{{route('sites.contact')}}">Help</a></li>
                        <li><a href="{{route('sites.about')}}">About</a></li>
                    </ul>
                    <ul class="topbar-one-social-media white-font">
                        @if($header_data != null)
                            @if($header_data->fb)
                                <li><a href="{{$header_data->top_header_fb}}"><i class="fa-brands fa-facebook-f"></i></a></li>
                            @endif
                            @if($header_data->x)
                                <li><a href="{{$header_data->top_header_x}}"><i class="fa-brands fa-twitter"></i></a></li>
                            @endif
                            @if($header_data->instagram)
                                <li><a href="{{$header_data->top_header_instagram}}"><i class="fa-brands fa-instagram"></i></a></li>
                            @endif
                            @if($header_data->linkdin)
                                <li><a href="{{$header_data->top_header_linkdin}}"><i class="fa-brands fa-linkedin-in"></i></a></li>
                            @endif
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endif

@if($flag == 0)
    <div class="topbar-three">
        <div class="container">
            <div class="row">
                <div class="col-8">
                    <p>Welcome to NexEra Your Trusted Financial partner</p>
                </div>
                <div class="col-4">
                    <ul class="topbar-three-social-media">
                        @if($header_data != null)
                            @if($header_data->fb)
                                <li><a href="{{$header_data->top_header_fb}}"><i class="fa-brands fa-facebook-f"></i></a></li>
                            @endif
                            @if($header_data->x)
                                <li><a href="{{$header_data->top_header_x}}"><i class="fa-brands fa-twitter"></i></a></li>
                            @endif
                            @if($header_data->instagram)
                                <li><a href="{{$header_data->top_header_instagram}}"><i class="fa-brands fa-instagram"></i></a></li>
                            @endif
                            @if($header_data->linkdin)
                                <li><a href="{{$header_data->top_header_linkdin}}"><i class="fa-brands fa-linkedin-in"></i></a></li>
                            @endif
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endif

<header class="{{$main_header_sytle}}">
    <div class="{{$container}}">
        <nav class="main-menu">
            <div class="main-menu-logo">
                <a href="{{route('sites.index')}}">
                    <img src="{{$header_data == null ? '' : asset('storage/'.$header_data->header_logo)}}" alt="header-logo">
                </a>
            </div>
            <div class="main-menu-inner">
                <ul class="main-menu-list">
                    @auth
                    <li><a href="{{ route('dashboards.index') }}">Admin Home</a></li>
                    @endauth                  
                    <li class="menu-item-children"><a href="{{route('sites.index')}}">Home</a></li>

                    @if($serviceItems->isNotEmpty())
                        <li class="menu-item-children"><a href="#">Services</a><i class="fa-solid fa-chevron-down"></i>
                            <ul>
                                @forelse ($service_items as $item)
                                    @if(isset($serviceItems[$item->id]))
                                        <li><a href="{{ route('sites.details', $item->id) }}">{{$item->service_card_heading}}</a></li>
                                    @endif
                                @empty
                                @endforelse
                            </ul>
                        </li>
                    @endif
                    {{-- <li class="menu-item-children"><a href="contact-us.html">Services</a></li> --}}
                    <li class="menu-item-children"><a href="{{route('sites.about')}}">About</a></li>
                    <li class="menu-item-children"><a href="{{route('sites.contact')}}">Contact Us</a></li>
                    <li class="menu-item-children"><a href="{{route('sites.nexera')}}">Apply Now</a></li>
                </ul>
                <div class="header-right-end">
                    <span class="line-1"></span>
                    <span class="line-2"></span>
                    <span class="line-3"></span>
                </div>
                @if($flag == 1)  
                <div class="main-menu-right">
                    <a href="#" class="search-btn"><i class="flaticon-search-interface-symbol"></i></a>
                    <a href="{{route('sites.nexera')}}" target="_blank" class="btn btn-primary">Get Started <i class="flaticon-next"></i></a>
                </div>
                @endif
                @if($flag == 0)               
                    <div class="main-menu-right">
                        <a href="#" class="search-btn"><i class="flaticon-search-interface-symbol"></i></a>
                        <a href="tel:{{$header_data != null ? $header_data->top_header_phone : ''}}" class="menu-phone"> <i class="flaticon-phone"></i>{{$header_data != null ? $header_data->top_header_phone : ''}}</a>
                    </div>
                @endif
            </div> 
        </nav>
    </div>
</header>