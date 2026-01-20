<section class="process-one">
    <div class="container">
        <div class="row gutter-y-30">
            <div class="col-lg-6">
                <div class="heading-box">
                    <span class="heading-subtitle wow fadeInUp animated animated">🤝 {{$process_data != null ? $process_data->process_subtitle : ''}}</span>
                    <h2 class="heading-title wow fadeInUp animated animated">{{$process_data != null ? $process_data->process_heading : ''}}</h2>
                    <p class="heading-details">{{$process_data != null ? $process_data->process_text : ''}}
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="process-one-video">
                    <img src="{{$process_data != null ? asset('storage/'.$process_data->process_thumbnail) : ''}}" alt="video-thumb" loading="lazy">
                   {{--  <a href="{{$process_data != null ? $process_data->process_video_link : ''}}" class="process-one-video-btn"><i
                            class="fa-solid fa-play"></i></a> --}}
                </div>
            </div>
            <div class="col-xl-3 col-md-4">
                <div class="process-one-image">
                    <img src="{{$process_data != null ? asset('storage/'.$process_data->process_image) : ''}}" alt="process-image" loading="lazy">
                </div>
            </div>
            <div class="col-xl-9 col-md-8 align-self-center">
                <div class="process-item-one wow fadeInRight animated animated" data-wow-delay="500ms"
                    data-wow-duration="2000ms">
                    <div class="process-one-box">
                        <div class="process-one-box-icon">
                            <i class="flaticon-application"></i>
                        </div>
                        <div class="process-one-box-title">
                            <h3>{{$process_data != null ? $process_data->process_sub_h1 : ''}}</h3>
                        </div>
                        <div class="process-one-box-devider"></div>
                        <div class="process-one-box-details">
                            <p>{{$process_data != null ? $process_data->process_sub_text1 : ''}}</p>
                        </div>
                    </div>
              {{--       <div class="process-one-box">
                        <div class="process-one-box-icon">
                            <i class="flaticon-contract"></i>
                        </div>
                        <div class="process-one-box-title">
                            <h3>{{$process_data != null ? $process_data->process_sub_h2 : ''}}</h3>
                        </div>
                        <div class="process-one-box-devider"></div>
                        <div class="process-one-box-details">
                            <p>{{$process_data != null ? $process_data->process_sub_text2 : ''}}</p>
                        </div>
                    </div> --}}
                    <div class="process-one-box">
                        <div class="process-one-box-icon">
                            <i class="flaticon-approval"></i>
                        </div>
                        <div class="process-one-box-title">
                            <h3>{{$process_data != null ? $process_data->process_sub_h3 : ''}}</h3>
                        </div>
                        <div class="process-one-box-devider"></div>
                        <div class="process-one-box-details">
                            <p>{{$process_data != null ? $process_data->process_sub_text3 : ''}}</p>
                        </div>
                    </div>
                    <div class="process-one-box">
                        <div class="process-one-box-icon">
                            <i class="flaticon-money-1"></i>
                        </div>
                        <div class="process-one-box-title">
                            <h3>{{$process_data != null ? $process_data->process_sub_h4 : ''}}</h3>
                        </div>
                        <div class="process-one-box-devider"></div>
                        <div class="process-one-box-details">
                            <p>{{$process_data != null ? $process_data->process_sub_text4 : ''}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div style="text-align: right; margin-top: 10px;">
            <a href="{{route('sites.nexera')}}" target="_blank" class="btn btn-secondary">Apply Now<i class="flaticon-next"></i></a>
        </div>
    </div>
</section>