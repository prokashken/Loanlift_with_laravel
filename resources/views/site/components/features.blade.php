<section class="features-section-one">
    <div class="container-fluid">
        <div class="row align-items-center justify-content-center justify-content-xl-start">
            <div class="col-xxl-3 col-xl-3 col-md-5 col-sm-7">
                <div class="features-one-image">
                    <img src="{{$feature_data != null ? asset('storage/'.$feature_data->feature_image) : ''}}" alt="features-image" loading="lazy">
                    <div class="image-shape">
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
            <div class="col-xxl-5 col-xl-5 col-md-7">
                <div class="features-one-info">
                    <div class="heading-box">
                        <span class="heading-subtitle wow fadeInUp animated animated">🤝 {{$feature_data != null ? $feature_data->feature_subtitle : ''}}</span>
                        <h2 class="heading-title wow fadeInUp animated animated">{{$feature_data != null ? $feature_data->feature_heading: ''}}</h2>
                    </div>
                    <p>{{$feature_data != null ? $feature_data->feature_text : ''}}
                    </p>
                    <div class="features-one-list-block">
                        <ul class="features-one-list">
                            @forelse($feature_items as $item)
                            <li>{{$item->feature_bullet}}</li> 
                            @empty

                            @endforelse                
                        </ul>
                    </div>
                    <a href="{{route('sites.nexera')}}" target="_blank" class="btn btn-secondary">Get Started<i class="flaticon-next"></i></a>
                </div>
            </div>
            <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-8 col-sm-10">
                <form action="#" id="loan-calculator" data-interest-rate="15"
                    class="features-one-form wow fadeInUp animated animated" data-wow-duration="2000ms"
                    data-wow-delay="500ms">
                    <h3>How much do you need?</h3>
                    <div class="features-one-form-content">
                        <div class="input-box__top">
                            <span>$10000</span>
                            <span>$100000</span>
                        </div>
                        <div class="input-box">
                            <div class="range-slider-count" id="range-slider-count"></div>
                            <input type="hidden" value="" id="min-value-rangeslider-count">
                            <input type="hidden" value="" id="max-value-rangeslider-count">
                        </div>
                        <div class="input-box__top">
                            <span>1 Month</span>
                            <span>12 Months</span>
                        </div>
                        <div class="input-box">
                            <div class="range-slider-month" id="range-slider-month"></div>
                            <input type="hidden" value="" id="min-value-rangeslider-month">
                            <input type="hidden" value="" id="max-value-rangeslider-month">
                        </div>
                        <p>
                            <span>Pay Monthly</span>
                            <b>$<i id="loan-monthly-pay"></i></b>
                        </p>
                        <p>
                            <span>Total Pay Back</span>
                            <b>$<i id="loan-total"></i></b>
                        </p>
                        <button type="submit" class="btn btn-primary btn-block">Apply For Loan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>