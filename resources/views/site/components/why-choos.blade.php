<section class="why-choose-section-one">
    <div class="why-choose-shape-one-1">
        <img src="{{asset('site/images/shape/why-choose-shape-1.png')}}" alt="shape" loading="lazy">
    </div>
    <div class="why-choose-shape-one-2">
        <img src="{{asset('site/images/shape/why-choose-shape-2.png')}}" alt="shape" loading="lazy">
    </div>
    <div class="container">
        <div class="row gutter-y-30">
            <div class="col-xl-9 why-choose-left-one">
                <div class="heading-box heading-white">
                    <span class="heading-subtitle wow fadeInUp animated animated">🤝 {{$why_choose_data != null ? $why_choose_data->chose_subtitle : ''}}</span>
                    <h2 class="heading-title wow fadeInUp animated animated">{{$why_choose_data != null ? $why_choose_data->chose_heading : ''}}</h2>
                </div>
                <div class="why-choose-one-image">
                    <img src="{{ $why_choose_data != null ? asset('storage/'.$why_choose_data->chose_image) : ''}}" alt="why-choose-image" loading="lazy">
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                        <div class="why-choose-one-box">
                            <div class="why-choose-box-one-title">
                                <i class="flaticon-solution"></i>
                                <h4>{{$why_choose_data != null ? $why_choose_data->chose_sub_h1 : ''}}</h4>
                            </div>
                            <p>{{$why_choose_data != null ? $why_choose_data->chose_sub_text1 : ''}}</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                        <div class="why-choose-one-box">
                            <div class="why-choose-box-one-title">
                                <i class="flaticon-badge"></i>
                                <h4>{{$why_choose_data != null ? $why_choose_data->chose_sub_h2 : ''}}</h4>
                            </div>
                            <p>{{$why_choose_data != null ? $why_choose_data->chose_sub_text2 : ''}}
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                        <div class="why-choose-one-box">
                            <div class="why-choose-box-one-title">
                                <i class="flaticon-trusted"></i>
                                <h4>{{$why_choose_data != null ? $why_choose_data->chose_sub_h3 : ''}}</h4>
                            </div>
                            <p>{{$why_choose_data != null ? $why_choose_data->chose_sub_text3 : ''}}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-12">
                <ul class="counter-box-one">
                    <li>
                        <h6 data-target="{{$why_choose_data != null ? $why_choose_data->chose_years_expertise : ''}}" data-symbol="+">0</h6>
                        <span>01</span>
                        <p>Years of trusted expertise</p>
                    </li>
                    <li>
                        <h6 data-target="{{$why_choose_data != null ? $why_choose_data->chose_loan_approved : ''}}" data-symbol="k">0</h6>
                        <span>02</span>
                        <p>Loans approved</p>
                    </li>
                    <li>
                        <h6 data-target="{{$why_choose_data != null ? $why_choose_data->chose_satisfied_clients : ''}}" data-symbol="K">0</h6>
                        <span>03</span>
                        <p>Satisfied clients</p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>