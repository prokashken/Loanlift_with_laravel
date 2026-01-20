    <section class="case-studies-one">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 col-md-11">
                    <div class="heading-box">
                        <span class="heading-subtitle wow fadeInUp animated animated">🤝 {{$case_study_data == null ? '' : $case_study_data->case_study_sub_title}}</span>
                        <h2 class="heading-title wow fadeInUp animated animated">{{$case_study_data == null ? '' : $case_study_data->case_study_heading}}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid p-0">
            <div class="case-studies-slider-inner-one">
                <div class="case-studies-background">
                </div>
                <div class="case-studies-slider-one">
                    @forelse($case_study_items as $item)
                    <div class="case-studies-slider-one-item">
                        <div class="case-studies-one-image">
                            <img src="{{asset('storage/'.$item->case_study_bg)}}" alt="case-image">
                            <div class="case-studies-one-details">
                                <div class="case-studies-details-one-inner">
                                    <h4><a href="portfolio-details.html">{{$item->case_study_heading2}}</a></h4>
                                </div>
                                <div class="case-studies-one__details">
                                    <span class="tagline">{{$item->case_study_tag}}</span>
                                    <p>Client name : {{$item->case_study_client_name}}</p>
                                    <a href="portfolio-details.html" class="more-btn m-auto"><i class="flaticon-next"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    @endforelse
                </div>
            </div>
        </div>
    </section>