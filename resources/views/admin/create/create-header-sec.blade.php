@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Header Section Setting <span style="color:darkred; font-size: small;font-weight: bold;">[To update the contents you can remove the contents from the fields and enter the desire text or image and hit update]</span></h4>
    <form action="{{route('headers.store')}}" method="POST" enctype="multipart/form-data" class="form-sample">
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
                    <label>Upload Header Left Logo<span style="color:green; font-size: small;font-weight: bold;">[Logo should be jpeg,png,jpg,gif,svg and size:218x31]</span></label>
                    <input type="file" name="header_logo" class="file-upload-default" />
                    <div class="input-group col-xs-12">
                        <input type="text" class="form-control file-upload-info" disabled="" placeholder="Upload Image" />
                        <span class="input-group-append">
                            <button class="file-upload-browse btn btn-primary" type="button">Upload</button>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group row">
                    <img src="{{$header_data != null ? asset('storage/'.$header_data->header_logo) : ''}}" style="background-color: black;" alt="header_left_logo" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Address</label>
                    <input type="text" class="form-control" name="top_header_address" placeholder="Top Header Address" value="{{$header_data != null ? $header_data->top_header_address : ''}}" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Email</label>
                    <input type="text" class="form-control" name="top_header_email" value="{{$header_data != null ? $header_data->top_header_email : ''}}" placeholder="Top Header Email" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" class="form-control" name="top_header_phone" value="{{$header_data != null ? $header_data->top_header_phone : ''}}" placeholder="Top Header Phone" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Facebook</label>
                    <input type="text" class="form-control" name="top_header_fb" value="{{$header_data != null ? $header_data->top_header_fb : ''}}" placeholder="Top Header Facebook Link" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>X</label>
                    <input type="text" class="form-control" name="top_header_x" value="{{$header_data != null ? $header_data->top_header_x : ''}}" placeholder="Top Header X Link" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Instagram</label>
                    <input type="text" class="form-control" name="top_header_instagram" value="{{$header_data != null ? $header_data->top_header_instagram : ''}}" placeholder="Top Header Instagram Link" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Linkdin</label>
                    <input type="text" class="form-control" name="top_header_linkdin" value="{{$header_data != null ? $header_data->top_header_linkdin : ''}}" placeholder="Top Header Linkdin Link" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group"></div>
            </div>
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Facebooke</label>
                    <div class="col-sm-4">
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input" name="fb" id="membershipRadios1" value="1" @if($header_data != null && $header_data->fb) checked @endif />
                                Show
                            </label>
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input" name="fb" id="membershipRadios2" value="0" @if($header_data != null && $header_data->fb == 0) checked @endif />
                                Hide
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">X</label>
                    <div class="col-sm-4">
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input" name="x" id="membershipRadios1" value="1" @if($header_data != null && $header_data->x) checked @endif />
                                Show
                            </label>
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input" name="x" id="membershipRadios2" value="0" @if($header_data != null && $header_data->x == 0) checked @endif />
                                Hide
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Instagram</label>
                    <div class="col-sm-4">
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input" name="instagram" id="membershipRadios1" value="1" @if($header_data != null && $header_data->instagram) checked @endif />
                                Show
                            </label>
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input" name="instagram" id="membershipRadios2" value="0" @if($header_data != null && $header_data->instagram == 0) checked @endif />
                                Hide
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Linkdin</label>
                    <div class="col-sm-4">
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input" name="linkdin" id="membershipRadios1" value="1" @if($header_data != null && $header_data->linkdin) checked @endif />
                                Show
                            </label>
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <div class="form-check">
                            <label class="form-check-label">
                                <input type="radio" class="form-check-input" name="linkdin" id="membershipRadios2" value="0" @if($header_data != null && $header_data->linkdin == 0) checked @endif />
                                Hide
                            </label>
                        </div>
                    </div>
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
