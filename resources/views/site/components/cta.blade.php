    <section class="cta-one">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-xl-8 col-md-9 col-sm-9 col-9">
                    <div class="cta-title">
                        <h2>{{$cta_data != null ? $cta_data->cta_text : ''}}</h2>
                    </div>
                    <a href="{{route('sites.contact')}}" class="btn btn-secondary">Contact us <i class="flaticon-next"></i></a>
                </div>
                <div class="col-md-3 col-sm-3 col-3">
                    <img src="{{$cta_data != null ? asset('storage/'.$cta_data->cta_logo) : ''}}" alt="logo" loading="lazy">
                </div>
            </div>
        </div>
    </section>