
    <!-- inner-page hero end -->
    @if(request()->route() && request()->route()->getName() == 'sites.index' )
        <section class="banner-one">
            <div class="container-fluid p-0">
                <div class="banner-one-slider">
                    <div class="banner-one-slider-item">
                        <div class="banner-one-slider-item-image zoom-in">
                            <img src="{{ $banner_data != null ? asset('storage/'.$banner_data->banner_bg_1) : ''}}" alt="banner-images" loading="lazy">
                        </div>
                        <div class="container">
                            <div class="row">
                                <div class="col-xl-7 col-lg-8 col-md-10">
                                    <div class="banner-one-info">
                                        <div class="banner-title fade-left">
                                            <h1>{{ $banner_data != null ? $banner_data->banner_h1 : ''}}</h1>
                                        </div>
                                        <div class="section-details fade-left">
                                            <p>{{ $banner_data != null ? $banner_data->banner_text1 : ''}}</p>
                                        </div>
                                        <div class="fade-in-up">
                                            <a href="{{route('sites.contact')}}" class="btn btn-primary">Contact Us<i
                                                    class="flaticon-next"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="banner-one-box">
                                    <div class="banner-one-box-inner">
                                        <i class="flaticon-money-bag"></i>
                                        <h2>{{ $banner_data != null ? $banner_data->banner_h3 : ''}}</h2>
                                    </div>
                                    <p>{{ $banner_data != null ? $banner_data->banner_text3 : ''}}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="banner-one-slider-item">
                        <div class="banner-one-slider-item-image">
                            <img src="{{ $banner_data != null ? asset('storage/'.$banner_data->banner_bg_2) : ''}}" alt="banner-images" loading="lazy">
                        </div>
                        <div class="container">
                            <div class="row">
                                <div class="col-xl-7 col-lg-8 col-md-10">
                                    <div class="banner-one-info">
                                        <div class="banner-title fade-left">
                                            <h1>{{ $banner_data != null ? $banner_data->banner_h2 : ''}}</h1>
                                        </div>
                                        <div class="section-details fade-left">
                                            <p>{{ $banner_data != null ? $banner_data->banner_text2 : ''}}</p>
                                        </div>
                                        <div class="fade-in-up">
                                            <a href="{{route('sites.contact')}}" class="btn btn-primary">Contact Us<i
                                                    class="flaticon-next"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="banner-one-box">
                                    <div class="banner-one-box-inner">
                                        <i class="flaticon-money-bag"></i>
                                        <h2>{{ $banner_data != null ? $banner_data->banner_h3 : ''}}</h2>
                                    </div>
                                    <p>{{ $banner_data != null ? $banner_data->banner_text3 : ''}}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @elseif(request()->route() && request()->route()->getName() == 'sites.contact')
        <!-- inner-page hero start -->
        <div class="inner-page-hero" style="background-image: url({{ $contact_data != null ? asset('storage/'.$contact_data->bg) : ''}});">
            <div class="container">
                <div class="hero-heading-title">
                    <h2>Contact</h2>
                </div>
                <ul class="bradcrumb">
                    <li><a href="{{route('sites.index')}}">Home</a></li>
                    <li><a href="#">Page </a></li>
                    <li><a href="{{route('sites.contact')}}">Contacts Us </a></li>
                </ul>
            </div>
        </div>
    @elseif(request()->route() && request()->route()->getName() == 'sites.about')
        <!-- inner-page hero start -->
        <div class="inner-page-hero" style="background-image: url({{ $about_data != null ? asset('storage/'.$about_data->about_bg_img) : ''}});">
            <div class="container">
                <div class="hero-heading-title">
                    <h2>About</h2>
                </div>
                <ul class="bradcrumb">
                    <li><a href="{{route('sites.index')}}">Home</a></li>
                    <li><a href="#">Page </a></li>
                    <li><a href="{{route('sites.about')}}">About Us </a></li>
                </ul>
            </div>
        </div>
    @elseif(request()->route() && request()->route()->getName() == 'sites.privacy')
        <!-- inner-page hero start -->
        <div class="inner-page-hero" style="background-image: url({{asset('storage/images/privacy1.jfif')}});">
            <div class="container">
                <div class="hero-heading-title">
                    <h2>Privacy</h2>
                </div>
                <ul class="bradcrumb">
                    <li><a href="{{route('sites.index')}}">Home</a></li>
                    <li><a href="#">Page </a></li>
                    <li><a href="{{route('sites.privacy')}}">Privacy Policy</a></li>
                </ul>
            </div>
        </div>

    @else
        <!-- inner-page hero start -->
        <div class="inner-page-hero" style="background-image: url({{$service_item != null ? asset('storage/'.$service_item->details_banner_img) : ''}})">
            <div class="container">
                <div class="hero-heading-title">
                    <h2>{{$service_item_name->service_card_heading}}</h2>
                </div>
                <ul class="bradcrumb">
                    <li><a href="{{route('sites.index')}}">Home</a></li>
                    <li><a href="#">Page </a></li>
                    <li><a href="#">{{$service_item_name->service_card_heading}}</a></li>
                </ul>
            </div>
        </div>
    @endif