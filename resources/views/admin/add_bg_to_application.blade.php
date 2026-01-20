@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Application Form Background Image <span style="color:darkred;font-size: small;font-weight: bold;">[you can update as many times as you want. ] </span></h4>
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
    <form class="form-sample" action="{{route('nex.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                  <label>Upload Background Image</label>
                  <input type="file" name="nexera_bg_img" class="file-upload-default">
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
                    <img src="{{ $nexEra_data != null ? asset('storage/'.$nexEra_data->nexera_bg_img) : ''}}" alt="nexera_bg_img" width="200px" height="100px" />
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