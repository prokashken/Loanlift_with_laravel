@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Edit & Update Service Section</h4>
    <form action="{{route('services.update',$service_item->id)}}" method="POST" enctype="multipart/form-data" class="form-sample">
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
                    <label>Service Background Image <span style="color:green; font-size: small;">[Image should be jpeg,png,jpg,gif,svg and size:642x218]</span></label>
                    <input type="file" name="service_card_bg" class="file-upload-default" />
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
                    <img src="{{$service_item != null ? asset('storage/'.$service_item->service_card_bg) : ''}}" width="200px" height="100px" alt="service_card_bg" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Service Name</label>
                    <input type="text" class="form-control" name="service_card_heading" placeholder="Top Header Address" value="{{$service_item->service_card_heading}}" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Service Description <span style="color:green; font-size: small;">[20 wrods will be good]</span></label></label>
                    <textarea class="form-control" name="service_card_text" id="exampleTextarea1" style="field-sizing: content;">{{$service_item->service_card_text}}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Service Icon</label>
                    <select name="service_card_icon" class="form-control">
                        <option disabled>-- Select One --</option>
                        <option value="personal" @if($service_item->service_card_icon == 'personal') selected @endif >personal</option>
                        <option value="money-bag-1" @if($service_item->service_card_icon == 'money-bag-1') selected @endif >money-bag-1</option>
                        <option value="money-bag" @if($service_item->service_card_icon == 'money-bag') selected @endif >money-bag2</option>
                        <option value="mortarboard" @if($service_item->service_card_icon == 'mortarboard') selected @endif >mortarboard</option>
                        <option value="mortgage-loan" @if($service_item->service_card_icon == 'mortgage-loan') selected @endif >mortgage-loan</option>
                        <option value="loan-1" @if($service_item->service_card_icon == 'loan-1') selected @endif >loan-1</option>
                    </select>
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
