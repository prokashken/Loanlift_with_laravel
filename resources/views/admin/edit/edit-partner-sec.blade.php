@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Partner Section Setting</h4>
    <form action="{{route('partners.update',$partner_data->id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label >Upload Partner Logo</label>
                    <input type="file" name="partner_logo" class="file-upload-default" />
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
                    <img src="{{ $partner_data != null ? asset('storage/'.$partner_data->partner_logo) : ''}}" width="200px" height="100px" alt="feature_image" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <button type="submit" class="btn btn-primary mr-2">Submit</button>
            </div>
        </div>
    </form>
@endsection