    <section class="testimonial-one white-font">
        <div class="container">
            <div class="row gutter-y-30">
                <div class="col-lg-4 col-md-6 col-sm-10 col-12 ms-auto me-auto">
                    <div class="testimonial-video-one">
                        <img src="{{$testimonial_data !=null ? asset('storage/'.$testimonial_data->testimonial_thumbnail) : ''}}" alt="testimonial-video-thamb" loading="lazy">
                        <a href="{{$testimonial_data !=null ? $testimonial_data->testimonial_video_link : ''}}" class="testimonial-video-btn-one"><i
                                class="fa-solid fa-play"></i></a>
                    </div>
                </div>
                <div class="col-lg-8 align-self-center">
                    <div class="testimonial-one-right">
                        <div class="heading-box heading-white">
                            <span class="heading-subtitle wow fadeInUp animated animated">🤝 {{$testimonial_data !=null ? $testimonial_data->testimonial_sub_title : ''}}</span>
                            <h2 class="heading-title wow fadeInUp animated animated">{{$testimonial_data !=null ? $testimonial_data->testimonial_heading : ''}}</h2>
                        </div>
                        <div class="testimonial-slider-one">
                            @forelse ($testimonial_items as $item)
                                <div class="testimonial-one-item">
                                    <p>{{$item->testimonial_client_cmnt}}</p>
                                    <div class="testimonial-one-details-inner">
                                        <div class="testimonial-one-details">
                                            <img src="{{asset('storage/'.$item->testimonial_client_img)}}" alt="" loading="lazy">
                                            <div>
                                                <h5 class="white-font">{{$item->testimonial_client_name}}</h5>
                                                <p class="white-font m-0">Satisfied Client</p>
                                            </div>
                                        </div>
                                        <i class="flaticon-quote-1"></i>
                                    </div>
                                </div>
                            @empty
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>