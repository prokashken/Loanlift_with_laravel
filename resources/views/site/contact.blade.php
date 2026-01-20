@extends('site.layouts.app')
@section('content')
<!-- about three start -->
<div class="contact-section">
    <div class="container">
        <div class="heading-box text-center">
            <span class="heading-subtitle wow fadeInUp animated animated">🤝 CONTACT US</span>
            <h2 class="heading-title wow fadeInUp animated animated">{{$contact_data == null ? '' : $contact_data->heding}}</h2>
        </div>
    </div>
</div>
<!-- about three end -->
<!-- contact start  -->
<div class="contact-form">
     <div class="container">
        <div class="row gutter-y-30">
            <div class="col-lg-8">
                <div class="contact-form-inner">
                    @if(session('success'))
                       <div class="alert alert-success alert-dismissible fade show" role="alert">
                           {{ session('success') }}
                           <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                       </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{route('sites.store')}}" method="POST" onsubmit="disableButton()">
                        @csrf
                        <div class="inquiry-form-group-one">
                            <label><i class="fa-regular fa-user"></i></label>
                            <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                        </div>
                        <div class="inquiry-form-group-one">
                            <label><i class="fa-solid fa-phone"></i></label>
                            <input type="number" name="mobile_number" class="form-control" placeholder="Your Mobile Number" required="">
                        </div>
                        <div class="inquiry-form-group-one">
                            <label><i class="fa-regular fa-envelope"></i></label>
                            <input type="email" name="email" class="form-control" placeholder="Your Email" required="">
                        </div>
                        <div class="form-group">
                            <label><i class="fa-solid fa-layer-group"></i></label>
                            <select name="loan_type" class="loan-type">
                                <option >Loan type</option>
                                @forelse($service_items as $item)
                                    <option value="{{$item->service_card_heading}}" >{{$item->service_card_heading}}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="inquiry-form-group-one">
                            <label><i class="fa-solid fa-message"></i></label>
                            <textarea name="massage" rows="4" class="form-control" placeholder="Your Message Here"></textarea>
                        </div>
                         <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                        <div class="form-group">
                           <button type="submit" class="btn btn-outline-secondary" id="submitButton">Get a Quote <i class="flaticon-next"></i></button>
                              <p id="loadingMessage" style="display: none;">Submitting...</p>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="contact-form-right">
                    <h3>{{$contact_data == null ? '' : $contact_data->right_banner_heading}} 👋</h3>
                    <img src="{{$contact_data == null ? '' : asset('storage/'.$contact_data->right_banner_img)}}" alt="" loading="lazy">
                    <div class="contact-details">
                        <p>{{$contact_data == null ? '' : $contact_data->right_banner_p1}}</p>
                        <p>{{$contact_data == null ? '' : $contact_data->right_banner_p2}}</p>
                    </div>
                    <h4>Social media</h4>
                    @if($header_data != null)
                        <ul class="contact-social-media">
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
                        </ul>
                    @endif
                </div>
            </div>
        </div>
     </div>
</div>
<!-- contact end  -->
@endsection
@push('script')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
    function disableButton() {
        document.getElementById('submitButton').disabled = true; // Disable the button
        document.getElementById('loadingMessage').style.display = 'block'; // Show loading message
    }
</script>
@endpush