@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Edit & Update Protfolio Card</h4>
    <form class="form-sample" action="{{route('studies.update',$case_study_item->id)}}" method="POST" enctype="multipart/form-data">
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
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                  <label>Upload First Background Image <span style="color:green; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:1900x700 ]</span></label>
                  <input type="file" name="case_study_bg" class="file-upload-default">
                  <div class="input-group col-xs-12">
                    <input type="text" class="form-control file-upload-info" disabled placeholder="Upload Image">
                    <span class="input-group-append">
                      <button class="file-upload-browse btn btn-primary" type="button">Upload</button>
                    </span>
                  </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <img src="{{$case_study_item != null ? asset('storage/'.$case_study_item->case_study_bg) : ''}}" alt="case_study_bg" width="200px" height="100px" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Card Heading</label>
                    <input type="text" name="case_study_heading2" value="{{$case_study_item != null ? $case_study_item->case_study_heading2 : ''}}" class="form-control" placeholder="" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Card Tag</label>
                    <input type="text" name="case_study_tag" value="{{$case_study_item != null ? $case_study_item->case_study_tag : ''}}" class="form-control" placeholder="" />

                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Card Client Name</label>
                    <input type="text" name="case_study_client_name" value="{{$case_study_item != null ? $case_study_item->case_study_client_name : ''}}" class="form-control" placeholder="" />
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