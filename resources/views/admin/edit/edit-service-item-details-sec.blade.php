@php
    use App\Models\ServiceItem;
@endphp
@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Edit Service Item Details and also you can store bullet points here<span style="color:darkred; font-size: small;font-weight: bold;">[ To update the contents you can remove the contents from the fields and enter the desire text or image and hit update ]</span></h4>
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body" style="background-color:goldenrod;">
                <form action="{{route('itemdetails.update',$item_details != null ? $item_details->id : 1)}}" method="POST" enctype="multipart/form-data" class="form-sample">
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
                                <label style="color:white;">Upload Banner Image <span style="color:white; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:1920x450 ]</span></label>
                                <input type="file" name="details_banner_img" class="file-upload-default" />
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
                                <img src="{{$item_details != null ? asset('storage/'.$item_details->details_banner_img) : ''}}" alt="details_banner_img" width="200px" height="100px" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color:white;">Upload First Image <span style="color:white; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:866x507 ]</span></label>
                                <input type="file" name="first_img" class="file-upload-default" />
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
                                <img src="{{$item_details != null ? asset('storage/'.$item_details->first_img) : ''}}" alt="first_img" width="200px" height="100px" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color:white;">Upload Second Image <span style="color:white; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:530x345 ]</span></label>
                                <input type="file" name="second_img" class="file-upload-default" />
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
                                <img src="{{$item_details != null ? asset('storage/'.$item_details->second_img) : ''}}" alt="second_img" width="200px" height="100px" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color:white;">Upload Third Image <span style="color:white; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:306x345 ]</span></label>
                                <input type="file" name="third_img" class="file-upload-default" />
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
                                <img src="{{$item_details != null ? asset('storage/'.$item_details->third_img) : ''}}" alt="third_img" width="200px" height="100px" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>First Paragraph</label>
                                <textarea class="form-control" name="p1" id="exampleTextarea1" style="field-sizing: content;">{{$item_details != null ? $item_details->p1 : '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Second Paragraph</label>
                                <textarea class="form-control" name="p2" id="exampleTextarea1" style="field-sizing: content;">{{$item_details != null ? $item_details->p1 : '' }}</textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <button type="submit" class="btn btn-primary mr-2">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <form action="{{route('itemdetails.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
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
            <p class="card-description col-md-12">
                Create Individual Bullet points each time by filling up the below field and hit <strong style="color:yellowgreen;">Create New One</strong> button]</span>
            </p>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Bullet Point</label>
                    <input type="text" class="form-control" name="detail_bullet" required />
                    <input type="text" name="from_bullet" value="{{$item_details != null ? $item_details->id : 1}}" hidden>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <button type="submit" class="btn btn-primary mr-2">Create New</button>
            </div>
        </div>
    </form>
   <div class="col-lg-12 grid-margin stretch-card">
       <div class="card">
           <div class="card-body">
               <h4 class="card-title text-center">List Of Bullet Points</h4>
               <div class="table-responsive pt-3">
                   <table class="table table-bordered">
                       <thead>
                           <tr>
                               <th>#</th>
                               <th>Action</th>
                               <th>Bullet Point</th>
                           </tr>
                       </thead>
                       <tbody>
                           @if($item_details && isset($item_details->detail_bullet))
                               @forelse ($item_details->detail_bullet as $section => $qa)
                                       <tr>
                                           <td>{{$section}}</td>
                                           <td>
                                               <form action="{{ route('itemdetails.destroy', $section) }}" method="POST" style="display: inline-block;" >
                                                   @csrf
                                                   @method('DELETE')
                                                   <input type="text" name="edit" value="{{$item_details != null ? $item_details->id : 1}}" hidden>
                                                   <button type="submit" class="btn-inverse-danger for inverse buttons" onclick="return confirm('Are you sure you want to delete this item?')">
                                                       Delete
                                                   </button>
                                               </form>
                                           </td>
                                           <td>{{$qa}}</td>
                                       </tr>
                               @empty
                                   <p>No data found</p>
                               @endforelse
                           @endif
                       </tbody>
                   </table>
               </div>
           </div>
       </div>
   </div>
@endsection