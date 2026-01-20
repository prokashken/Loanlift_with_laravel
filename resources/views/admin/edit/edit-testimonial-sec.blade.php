@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Edit & Update Testimonial</h4>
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
    <form class="form-sample" action="{{route('testimonials.update',$testimonial_item->id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6">
                 <div class="form-group">
                     <label>Client Name</label>
                     <input type="text" name="testimonial_client_name" value="{{$testimonial_item !=null ? $testimonial_item->testimonial_client_name : ''}}" class="form-control" placeholder="" />
                 </div>
             </div>
             <div class="col-md-6">
                 <div class="form-group">
                     <label>Client Comment</label>
                     <input type="text" name="testimonial_client_cmnt" value="{{$testimonial_item !=null ? $testimonial_item->testimonial_client_cmnt : ''}}" class="form-control" placeholder="" />
                 </div>
             </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Upload Client Photo <span style="color:green; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:78x78 ]</span></label>
                    <input type="file" name="testimonial_client_img" class="file-upload-default" />
                    <div class="input-group col-xs-12">
                        <input type="text" class="form-control file-upload-info" disabled="" placeholder="Upload Image" />
                        <span class="input-group-append">
                            <button class="file-upload-browse btn btn-primary" type="button">Upload</button>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <img src="{{$testimonial_item !=null ? asset('storage/'.$testimonial_item->testimonial_client_img) : ''}}" alt="case_sttestimonial_client_imgudy_bg"  width="200px" height="100px" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <button type="submit" class="btn btn-primary mr-2">Update</button>
            </div>
        </div>
    </form>
@endsection