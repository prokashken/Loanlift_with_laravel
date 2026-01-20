@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Contact Page Setting <span style="color:darkred; font-size: small;font-weight: bold;">[ To update the contents you can remove the contents from the fields and enter the desire text or image and hit update ]</span></h4>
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
                <form action="{{route('contacts.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >Upload Banner Image <span style="color:green; font-size: small; font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:1920x450 ]</span></label>
                                <input type="file" name="bg" class="file-upload-default" />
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
                                <img src="{{ $contact_data != null ? asset('storage/'.$contact_data->bg) : ''}}" width="200px" height="100px" alt="bg" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >Upload Right Card Image <span style="color:green; font-size: small; font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:1110x741 ]</span></label>
                                <input type="file" name="right_banner_img" class="file-upload-default" />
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
                                <img src="{{ $contact_data != null ? asset('storage/'.$contact_data->right_banner_img) : ''}}" width="200px" height="100px" alt="bg" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >Main Hedline</label>
                                <input type="text" name="heding" value="{{$contact_data == null ? '' : $contact_data->heding}}" class="form-control" placeholder="E.g Who We are" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >Right Card Headline</label>
                                <input type="text" name="right_banner_heading" value="{{$contact_data == null ? '' : $contact_data->right_banner_heading}}"  class="form-control" placeholder="E.g Flexible, quick and fast business loans" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >Card First Paragraph</label>
                                <textarea class="form-control" name="right_banner_p1" id="exampleTextarea1" style="field-sizing: content;">{{$contact_data == null ? '' : $contact_data->right_banner_p1}}</textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >Card Second Paragraph</label>
                                <textarea class="form-control" name="right_banner_p2" id="exampleTextarea1" style="field-sizing: content;">{{$contact_data == null ? '' : $contact_data->right_banner_p2}}</textarea>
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

    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">List Of Client </h4>
                <div class="table-responsive pt-3">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Client Name</th>
                                <th>Mobile</th>                      
                                <th>Email</th>                      
                                <th>Loan Type</th>                      
                                <th>Message</th>                     
                                <th>Created At</th>                     
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($contact_form_items as $item)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>
                                        <form action="{{ route('contacts.destroy', $item->id) }}" method="POST" style="display: inline-block;" >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-inverse-danger for inverse buttons" onclick="return confirm('Are you sure you want to delete this item?')">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        {{$item->name}}
                                    </td>
                                    <td>{{$item->mobile_number}}</td>
                                    <td>{{$item->email}}</td>
                                    <td>{{$item->loan_type}}</td>
                                    <td>{{$item->massage}}</td>
                                    <td>{{$item->created_at}}</td>
                                </tr>
                            @empty
                                <p>No data found</p>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
