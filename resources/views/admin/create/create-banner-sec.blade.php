@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Banner Section Setting <span style="color:darkred; font-size: small;font-weight: bold;">[ To update the contents you can remove the contents from the fields and enter the desire text or image and hit update ]</span></h4>
    <form action="{{route('banners.store')}}" method="POST" enctype="multipart/form-data" class="form-sample">
        @csrf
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
                    <label>Upload First Background Image <span style="color:green; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:1920x1000 ]</span></label>
                    <input type="file" name="banner_bg_1" class="file-upload-default" />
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
                    <img src="{{ $banner_data != null ? asset('storage/'.$banner_data->banner_bg_1) : ''}}" alt="bannder_bg_1" width="200px" height="100px" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>First Headline<span style="color:green; font-size: small;">[Will appear with the first background Image]</span></label>
                    <input type="text" name="banner_h1" value="{{$banner_data != null ? $banner_data->banner_h1 : ''}}" class="form-control" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>First Text<span style="color:green; font-size: small;">[Will appear with the first background Image]</span></label>
                    <textarea class="form-control" name="banner_text1" id="exampleTextarea1" style="field-sizing: content;">{{$banner_data != null ? $banner_data->banner_text1 : ''}}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Upload Second Background Image<span style="color:green; font-size: small;font-weight: bold;">[Image should be jpeg,png,jpg,gif,svg and size:1920x1000]</span></label>
                    <input type="file" name="banner_bg_2" class="file-upload-default" />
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
                    <img src="{{ $banner_data != null ? asset('storage/'.$banner_data->banner_bg_2) : ''}}" alt="bannder_bg_2" width="200px" height="100px" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Second Headline <span style="color:green; font-size: small;font-weight: bold;">[Will appear with the second background Image]</span></label>
                    <input type="text" name="banner_h2" value="{{$banner_data != null ? $banner_data->banner_h1 : ''}}" class="form-control" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Second Text <span style="color:green; font-size: small;font-weight: bold;">[Will appear with the second background Image]</span></label>
                    <textarea class="form-control" name="banner_text2" id="exampleTextarea1" style="field-sizing: content;">{{$banner_data != null ? $banner_data->banner_text2 : ''}}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>One Box Title</label>
                    <input type="text" name="banner_h3" value="{{$banner_data != null ? $banner_data->banner_h3 : ''}}" class="form-control" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>One Box Description</label>
                    <textarea class="form-control" name="banner_text3" id="exampleTextarea1" style="field-sizing: content;">{{$banner_data != null ? $banner_data->banner_text3 : ''}}</textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary mr-2">Update</button>
                </div>
            </div>
        </div>
    </form>
@endsection