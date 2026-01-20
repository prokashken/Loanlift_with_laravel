    <!-- mobile-nav start -->
    <div class="mobile-nav-wrapper">
        <div class="mobile-nav-overlay mobile-nav-toggler"></div>
        <div class="mobile-nav-content">
            <a href="#" class="mobile-nav-close mobile-nav-toggler">
                <span></span>
                <span></span>
            </a>
            <div class="logo-box">
                <a href="{{route('sites.index')}}"><img width="150" src="{{$header_data == null ? '' : asset('storage/'.$header_data->header_logo)}}" alt="logo"></a>
            </div>
            <div class="mobile-nav-container">
                <ul class="mobile-menu-list">
                    @auth
                    <li><a href="{{ route('dashboards.index') }}">Admin Home</a></li>
                    @endauth                  
                    <li class="menu-item-children"><a href="{{route('sites.index')}}">Home</a></li>
                    @if($serviceItems->isNotEmpty())
                        <li class="menu-item-has-children dropdown"><a href="#">Services</a>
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
                    <li class="menu-item-children"><a href="{{route('sites.about')}}">About</a></li>
                    <li class="menu-item-children"><a href="{{route('sites.contact')}}">Contact Us</a></li>
                    <li class="menu-item-children"><a href="{{route('sites.nexera')}}">Apply Now</a></li>
{{--                     <li class="menu-item-has-children dropdown"><a href="#">Pages</a>
                        <ul>
                            <li><a href="about.html">About Us</a></li>
                            <li><a href="faq.html">FAQ</a></li>
                            <li><a href="careers.html">Careers</a></li>
                            <li><a href="apply-loan.html">Apply a Loan</a></li>
                            <li><a href="contact-us.html">Contact Us</a></li>
                            <li><a href="team.html">Meet The Team</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown"><a href="#">Blog</a>
                        <ul>
                            <li><a href="blog.html">Blog Standards</a></li>
                            <li><a href="blog-grid.html">Blog Grid</a></li>
                            <li><a href="blog-grid-2.html">Blog Grid 2</a></li>
                            <li><a href="blog-details.html">Blog Details</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown"><a href="#">Portfolio</a>
                        <ul>
                            <li><a href="portfolio.html">Portfolio</a></li>
                            <li><a href="portfolio-grid.html">Portfolio Grid</a></li>
                            <li><a href="portfolio-details.html">Portfolio Details</a></li>
                        </ul>
                    </li> --}}
                </ul>
            </div>
        </div>
    </div>
    <!-- mobile-nav end -->