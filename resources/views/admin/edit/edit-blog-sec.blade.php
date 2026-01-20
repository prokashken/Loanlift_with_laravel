@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Edit & Update Blog Card</h4>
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
    <form class="form-sample" action="{{route('blogs.update',$blog_item->id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
             <div class="col-md-6">
                 <div class="form-group">
                     <label>Topic</label>
                     <input type="text" name="blog_tag1" value="{{$blog_item != null ? $blog_item->blog_tag1 : ''}}" class="form-control" placeholder="" />
                 </div>
             </div>
             <div class="col-md-6">
                 <div class="form-group">
                     <label>Writer Name</label>
                     <input type="text" name="blog_tag2" value="{{$blog_item != null ? $blog_item->blog_tag2 : ''}}"  class="form-control" placeholder="" />
                 </div>
             </div>
             <div class="col-md-6">
                 <div class="form-group">
                     <label>Date</label>
                     <input type="text" name="blog_tag3" value="{{$blog_item != null ? $blog_item->blog_tag3 : ''}}"  class="form-control" placeholder="" />
                 </div>
             </div>
             <div class="col-md-6">
                 <div class="form-group">
                     <label>Blog Title</label>
                     <input type="text" name="blog_heading2" value="{{$blog_item != null ? $blog_item->blog_heading2 : ''}}"class="form-control" placeholder="" />
                 </div>
             </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Upload Blog Image <span style="color:green; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:418x267 ]</span></label>
                    <input type="file" name="blog_client_img" class="file-upload-default" />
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
                    <img src="{{$blog_item != null ? asset('storage/'.$blog_item->blog_client_img) : ''}}" alt="case_study_bg" width="200px" height="100px" />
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