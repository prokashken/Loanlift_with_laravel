@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Cta Section Setting <span style="color:darkred; font-size: small;font-weight: bold;">[ To update the contents you can remove the contents from the fields and enter the desire text or image and hit update ]</span></h4>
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
    <form class="form-sample" action="{{route('ctas.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Upload CTA Logo <span style="color:green; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:300x300 ]</span></label>
                    <input type="file" name="cta_logo" class="file-upload-default" />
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
                    <img src="{{$cta_data != null ? asset('storage/'.$cta_data->cta_logo) : ''}}" alt="cta_logo" width="200px" height="100px" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>CTA Text</label>
                    <textarea class="form-control" name="cta_text" id="exampleTextarea1" style="field-sizing: content;">{{$cta_data != null ? $cta_data->cta_text : ''}}</textarea>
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