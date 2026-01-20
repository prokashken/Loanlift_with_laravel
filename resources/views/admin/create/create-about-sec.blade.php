@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">About Page Setting <span style="color:darkred; font-size: small;font-weight: bold;">[ To update the contents you can remove the contents from the fields and enter the desire text or image and hit update ]</span></h4>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body">
                <form action="{{route('abouts.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Upload Banner Image <span style="color:green; font-size: small; font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:1920x450 ]</span></label>
                                <input type="file" name="about_bg_img" class="file-upload-default" />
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
                                <img src="{{ $about_data != null ? asset('storage/'.$about_data->about_bg_img) : ''}}" width="200px" height="100px" alt="img1" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Upload First Image <span style="color:green; font-size: small; font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:306x545 ]</span></label>
                                <input type="file" name="img1" class="file-upload-default" />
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
                                <img src="{{ $about_data != null ? asset('storage/'.$about_data->img1) : ''}}" width="200px" height="100px" alt="img1" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >Upload Second Image <span style="color:green; font-size: small; font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:194x311 ]</span></label>
                                <input type="file" name="img2" class="file-upload-default" />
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
                                <img src="{{ $about_data != null ? asset('storage/'.$about_data->img2) : ''}}" width="200px" height="100px" alt="img2" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >Upload CEO/Founder Photo <span style="color:green; font-size: small; font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:73x71 ]</span></label>
                                <input type="file" name="ceo_img" class="file-upload-default" />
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
                                <img src="{{ $about_data != null ? asset('storage/'.$about_data->ceo_img) : ''}}" width="200px" height="100px" alt="ceo_img" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >Upload The Signature <span style="color:green; font-size: small; font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg ]</span></label>
                                <input type="file" name="signature_img" class="file-upload-default" />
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
                                <img src="{{ $about_data != null ? asset('storage/'.$about_data->signature_img) : ''}}" width="200px" height="100px" alt="signature_img" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >CEO/Founder Name</label>
                                <input type="text" name="ceo_name" value="{{$about_data == null ? '' : $about_data->ceo_name}}" class="form-control" placeholder="" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >Headline</label>
                                <input type="text" name="heading" value="{{$about_data == null ? '' : $about_data->heading}}" class="form-control" placeholder="" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >About You</label>
                                <textarea class="form-control" name="about_description" id="exampleTextarea1" style="field-sizing: content;">{{$about_data == null ? '' : $about_data->about_description}}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <button type="submit" class="btn btn-primary mr-2">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
