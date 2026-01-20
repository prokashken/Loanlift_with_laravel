@push('css')
@endpush
@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Home Page View Control</h4>
    <form class="form-sample" action="{{route('dashboards.update',1)}}" method="POST" >
        @csrf
        @method('PUT')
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
       <div class="col-md-12">
           <div class="form-group row">
               <label class="col-sm-3 col-form-label">Banner Section</label>
               <div class="col-sm-4">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="banner_sec" id="membershipRadios1" value="1" @if($dashboard_data != null && $dashboard_data->banner_sec == 1) checked @endif />
                           Show
                       </label>
                   </div>
               </div>
               <div class="col-sm-5">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="banner_sec" id="membershipRadios2" value="0" @if($dashboard_data != null && $dashboard_data->banner_sec == 0) checked @endif  />
                           Hide
                       </label>
                   </div>
               </div>
           </div>
       </div>
       <div class="col-md-12">
           <div class="form-group row">
               <label class="col-sm-3 col-form-label">Service Section</label>
               <div class="col-sm-4">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="service_sec" id="membershipRadios1" value="1" @if($dashboard_data != null && $dashboard_data->service_sec == 1) checked @endif  />
                           Show
                       </label>
                   </div>
               </div>
               <div class="col-sm-5">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="service_sec" id="membershipRadios2" value="0" @if($dashboard_data != null && $dashboard_data->service_sec == 0) checked @endif />
                           Hide
                       </label>
                   </div>
               </div>
           </div>
       </div>
       <div class="col-md-12">
           <div class="form-group row">
               <label class="col-sm-3 col-form-label">Feature Section</label>
               <div class="col-sm-4">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="feature_sec" id="membershipRadios1" value="1" @if($dashboard_data != null && $dashboard_data->feature_sec == 1) checked @endif />
                           Show
                       </label>
                   </div>
               </div>
               <div class="col-sm-5">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="feature_sec" id="membershipRadios2" value="0"  @if($dashboard_data != null && $dashboard_data->feature_sec == 0) checked @endif />
                           Hide
                       </label>
                   </div>
               </div>
           </div>
       </div>
       <div class="col-md-12">
           <div class="form-group row">
               <label class="col-sm-3 col-form-label">Why Choose Section</label>
               <div class="col-sm-4">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="why_choose" id="membershipRadios1" value="1"  @if($dashboard_data != null && $dashboard_data->why_choose == 1) checked @endif />
                           Show
                       </label>
                   </div>
               </div>
               <div class="col-sm-5">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="why_choose" id="membershipRadios2" value="0" @if($dashboard_data != null && $dashboard_data->why_choose == 0) checked @endif />
                           Hide
                       </label>
                   </div>
               </div>
           </div>
       </div>
       <div class="col-md-12">
           <div class="form-group row">
               <label class="col-sm-3 col-form-label">Partners Section</label>
               <div class="col-sm-4">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="partner_sec" id="membershipRadios1" value="1" @if($dashboard_data != null && $dashboard_data->partner_sec == 1) checked @endif />
                           Show
                       </label>
                   </div>
               </div>
               <div class="col-sm-5">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="partner_sec" id="membershipRadios2" value="0" @if($dashboard_data != null && $dashboard_data->partner_sec == 0) checked @endif/>
                           Hide
                       </label>
                   </div>
               </div>
           </div>
       </div>
       <div class="col-md-12">
           <div class="form-group row">
               <label class="col-sm-3 col-form-label">Process Section</label>
               <div class="col-sm-4">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="process_sec" id="membershipRadios1" value="1" @if($dashboard_data != null && $dashboard_data->process_sec == 1) checked @endif />
                           Show
                       </label>
                   </div>
               </div>
               <div class="col-sm-5">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="process_sec" id="membershipRadios2" value="0" @if($dashboard_data != null && $dashboard_data->process_sec == 0) checked @endif />
                           Hide
                       </label>
                   </div>
               </div>
           </div>
       </div>
       <div class="col-md-12">
           <div class="form-group row">
               <label class="col-sm-3 col-form-label">Case Study Section</label>
               <div class="col-sm-4">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="case_study_sec" id="membershipRadios1" value="1" @if($dashboard_data != null && $dashboard_data->case_study_sec == 1) checked @endif />
                           Show
                       </label>
                   </div>
               </div>
               <div class="col-sm-5">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="case_study_sec" id="membershipRadios2" value="0" @if($dashboard_data != null && $dashboard_data->case_study_sec == 0) checked @endif />
                           Hide
                       </label>
                   </div>
               </div>
           </div>
       </div>
       <div class="col-md-12">
           <div class="form-group row">
               <label class="col-sm-3 col-form-label">Team Section</label>
               <div class="col-sm-4">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="team_sec" id="membershipRadios1" value="1" @if($dashboard_data != null && $dashboard_data->team_sec == 1) checked @endif />
                           Show
                       </label>
                   </div>
               </div>
               <div class="col-sm-5">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="team_sec" id="membershipRadios2" value="0" @if($dashboard_data != null && $dashboard_data->team_sec == 0) checked @endif />
                           Hide
                       </label>
                   </div>
               </div>
           </div>
       </div>
       <div class="col-md-12">
           <div class="form-group row">
               <label class="col-sm-3 col-form-label">Testimonial Section</label>
               <div class="col-sm-4">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="testimonial_sec" id="membershipRadios1" value="1" @if($dashboard_data != null && $dashboard_data->testimonial_sec == 1) checked @endif />
                           Show
                       </label>
                   </div>
               </div>
               <div class="col-sm-5">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="testimonial_sec" id="membershipRadios2" value="0" @if($dashboard_data != null && $dashboard_data->testimonial_sec == 0) checked @endif />
                           Hide
                       </label>
                   </div>
               </div>
           </div>
       </div>
       <div class="col-md-12">
           <div class="form-group row">
               <label class="col-sm-3 col-form-label">Blog Section</label>
               <div class="col-sm-4">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="blog_section" id="membershipRadios1" value="1" @if($dashboard_data != null && $dashboard_data->blog_section == 1) checked @endif />
                           Show
                       </label>
                   </div>
               </div>
               <div class="col-sm-5">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="blog_section" id="membershipRadios2" value="0" @if($dashboard_data != null && $dashboard_data->blog_section == 0) checked @endif />
                           Hide
                       </label>
                   </div>
               </div>
           </div>
       </div>
       <div class="col-md-12">
           <div class="form-group row">
               <label class="col-sm-3 col-form-label">CTA Section</label>
               <div class="col-sm-4">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="cta_section" id="membershipRadios1" value="1" @if($dashboard_data != null && $dashboard_data->cta_section == 1) checked @endif />
                           Show
                       </label>
                   </div>
               </div>
               <div class="col-sm-5">
                   <div class="form-check">
                       <label class="form-check-label">
                           <input type="radio" class="form-check-input" name="cta_section" id="membershipRadios2" value="0" @if($dashboard_data != null && $dashboard_data->cta_section == 0) checked @endif />
                           Hide
                       </label>
                   </div>
               </div>
           </div>
           <div class="row">
               <div class="col-sm-12">
                   <button type="submit" class="btn btn-primary mr-2">Submit</button>
               </div>
           </div>
       </div>
    </form>
@endsection 
@push('script')

@endpush
