<section class="team-one">
        <div class="team-shape-one-1">
            <img src="{{asset('site/images/shape/team-shape-1.png')}}" alt="shape" loading="lazy">
        </div>
        <div class="team-shape-one-2">
            <img src="{{asset('site/images/shape/team-shape-2.png')}}" alt="shape" loading="lazy">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12 m-auto">
                    <div class="heading-box text-center">
                        <span class="heading-subtitle wow fadeInUp animated animated">🤝 {{$team_data == null ? '' : $team_data->team_sub_title}}</span>
                        <h2 class="heading-title wow fadeInUp animated animated">{{$team_data == null ? '' : $team_data->team_heading}}</h2>
                    </div>
                </div>
            </div>
            <div class="row gutter-y-30">
                @forelse ($team_items as $item)
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="team-one-box">
                            <a href="team-details.html" class="team-one-image">
                                <img src="{{asset('storage/'.$item->team_img)}}" alt="team-image" loading="lazy">
                            </a>
                            <div class="team-one-details">
                                <div class="team-one-details-inner">
                                    <h5>{{$item->team_name}}</h5>
                                    <p>{{$item->team_designation}}</p>
                                    <div class="team-one-social-media">
                                        <ul>
                                            <li><a href="{{$item->team_fb_link}}" target="_blank"><i
                                                        class="fa-brands fa-facebook-f"></i></a></li>
                                            <li><a href="{{$item->team_insta_link}}" target="_blank"><i
                                                        class="fa-brands fa-instagram"></i></a></li>
                                            <li><a href="{{$item->team_x_link}}" target="_blank"><i
                                                        class="fa-brands fa-linkedin-in"></i></a></li>
                                            <li><a href="{{$item->team_linkdin_link}}" target="_blank"><i
                                                        class="fa-brands fa-twitter"></i></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse
            </div>
        </div>
    </section>