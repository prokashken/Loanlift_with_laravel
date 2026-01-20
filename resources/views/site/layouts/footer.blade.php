    <footer class="footer-one">
        <div class="container">
            <div class="footer-main-one">
                <div class="footer-one-inner">
                    <div class="row gutter-y-30">
                        <div class="col-xl-3 col-lg-4 col-md-6 footer-about">
                            <div class="footer-one-about">
                                <a href="#">
                                    <img src="{{$header_data == null ? '' : asset('storage/'.$header_data->header_logo)}}" alt="footer-logo">
                                </a>
                            </div>
                            <div class="footer-one-about-details">
                                <p>Contact NexEra Capital Group today to fuel your business growth!</p>
                            </div>
                            <div class="footer-one-about-contact">
                                <h4>Contact us</h4>
                                <ul>
                                    <li><a href="mailto:{{$header_data != null ? $header_data->top_header_email : ''}}"><i
                                                class="flaticon-envelope"></i>{{$header_data != null ? $header_data->top_header_email : ''}}</a></li>
                                    <li><a href="tel:{{$header_data != null ? $header_data->top_header_phone : ''}}"><i class="flaticon-phone"></i>{{$header_data != null ? $header_data->top_header_phone : ''}}
                                            11</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="footer-one-link">
                                <h3>Services</h3>
                                <ul>
                                    @forelse ($service_items as $item)
                                        {{-- @if(isset($serviceItems[$item->id])) --}}
                                        <li><i class="flaticon-right-arrow"></i><a href="{{ isset($serviceItems[$item->id]) ? route('sites.details', $item->id) : '#'}}">{{$item->service_card_heading}}</a></li>
                                        {{-- @endif --}}
                                    @empty
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-4 col-md-6">
                            <div class="footer-one-link m-0">
                                <h3>Page</h3>
                                <ul>
                                    <li><i class="flaticon-right-arrow"></i><a href="{{route('sites.about')}}">About Us </a></li>
                                    <li><i class="flaticon-right-arrow"></i><a href="{{route('sites.nexera')}}" target="_blank" >Apply Now</a>
                                    </li>
                                    <li><i class="flaticon-right-arrow"></i><a href="{{route('sites.contact')}}">Contact Us </a>
                                    </li>
                                    {{-- <li><i class="flaticon-right-arrow"></i><a href="team.html">Meet The Team </a></li> --}}
                                </ul>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 ">
                            <div class="footer-One-subscribe">
                                <h3>Follow Us</h3>
                                <p>Stay with us for exclusive content, exciting news, and endless possibilities.</p>
                                <div class="footer-one-social-media">
                                    <h4>Social Media</h4>
                                    <ul>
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
                </div>
            </div>
        </div>
        <div class="container-fluid p-0">
            <div class="footer-lower">
                <div class="container">
                    <div class="row row-gap-3">
                        <div class="col-md-6">
                            <div class="footer-copy-right-one">
                                <p>© Copyright NexEra Capital Group. All rights reserved</p>
                            </div>
                        </div>
                        <div class="col-md-6 text-center">
                            <div class="footer-buttom-link text-end">
                                <ul>
                                    {{-- <li><a href="#">Terms & Condition</a></li> --}}
                                    <li><a href="{{route('sites.privacy')}}">Privacy policy</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>