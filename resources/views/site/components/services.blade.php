 <section class="services-section-one">
        <div class="service-one-shape-1">
            <img src="{{asset('site/images/shape/service-shape-1.png')}}" alt="shape" loading="lazy">
        </div>
        <div class="service-one-shape-2">
            <img src="{{asset('site/images/shape/service-shape-2.png')}}" alt="shape" loading="lazy">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-8 m-auto">
                    <div class="heading-box text-center">
                        <span class="heading-subtitle wow fadeInUp animated animated">🤝 {{$service_data == null ? '' : $service_data->service_subtitle}}</span>
                        <h2 class="heading-title wow fadeInUp animated animated">{{$service_data == null ? '' : $service_data->service_heading}}</h2>
                    </div>
                </div>
            </div>
            <div class="service-one-inner">
                @forelse ($service_items as $item)
                    <div class="service-one-box">
                        <div class="service-one-box-image">
                            <img src="{{ $item != null ? asset('storage/'.$item->service_card_bg) : ''}}" alt="service images" loading="lazy">
                        </div>
                        <div class="service-one-icon-box">
                            <i class="flaticon-{{$item->service_card_icon}}"></i>
                        </div>
                        <div class="service-one-info">
                            <h4>{{$item->service_card_heading}}</h4>
                            <p>{{$item->service_card_text}}.</p>
                        </div>
                        @if(isset($serviceItems[$item->id]))
                            <a href="{{ route('sites.details', $item->id) }}" class="read-more-btn">
                                <i class="flaticon-next"></i>
                            </a>
                        @endif

                    </div>
                @empty
                    <p>No Service found</p>
                @endforelse
            </div>
           {{--  <div class="text-center">
                <a href="service.html" class="btn btn-secondary">View More<i class="flaticon-next"></i></a>
            </div> --}}
        </div>
    </section>