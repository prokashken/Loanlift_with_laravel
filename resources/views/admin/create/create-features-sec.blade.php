@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Feature Section Setting <span style="color:darkred; font-size: small;font-weight: bold;">[ you can remove the contents from the <strong style="color:yellowgreen;"> Sub-Title</strong> , <strong style="color:yellowgreen;">Feature Heading</strong> , <strong style="color:yellowgreen;">Feature Description</strong> and enter the desire text and hit update. you can also update the <strong style="color:yellowgreen;">Feature Left Image</strong> ]</span></h4>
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
            <div class="card-body" style="background-color: #007bff;">
                <form action="{{route('features.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color:white;">Upload Feature Left Image <span style="color:white; font-size: small; font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:500x800 ]</span></label>
                                <input type="file" name="feature_image" class="file-upload-default" />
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
                                <img src="{{ $feature_data != null ? asset('storage/'.$feature_data->feature_image) : ''}}" width="200px" height="100px" alt="feature_image" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color:white;">Sub-Title</label>
                                <input type="text" name="feature_subtitle" value="{{$feature_data == null ? '' : $feature_data->feature_subtitle}}" class="form-control" placeholder="E.g Who We are" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color:white;">Feature Heading</label>
                                <input type="text" name="feature_heading" value="{{$feature_data == null ? '' : $feature_data->feature_heading}}"  class="form-control" placeholder="E.g Flexible, quick and fast business loans" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color:white;">Feature Description</label>
                                <textarea class="form-control" name="feature_text" id="exampleTextarea1" style="field-sizing: content;">{{$feature_data == null ? '' : $feature_data->feature_text}}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <button type="submit" class="btn btn-primary mr-2">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <form action="{{route('features.store')}}" method="POST">
        @csrf
        <div class="row">
            <p class="card-description col-md-12">
                Feature Bullet Section <span style="color:darkred; font-size: small; font-weight: bold;">[ Here you can create new bullet point in your feature section, you can see the right image as an example of how the bullet points will be shown, To create new bullet point each time you can fill up the below field and hit Create New One button ]</span>
            </p>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Bullet Point</label>
                    <input type="text" name="feature_bullet" class="form-control" placeholder="E.g Robust data ensuring client privacy." />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <img src="{{ $feature_data != null ? asset('storage/images/bullet.png') : ''}}" width="400rem" height="100px" alt="feature_image" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <button type="submit" class="btn btn-primary mr-2">Create New One</button>
            </div>
        </div>
    </form>
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">List Of Cards</h4>
                <div class="table-responsive pt-3">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Bullet Text</th>                      
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($feature_items as $item)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>
                                        <form action="{{ route('features.destroy', $item->id) }}" method="POST" style="display: inline-block;" >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-inverse-danger for inverse buttons" onclick="return confirm('Are you sure you want to delete this item?')">
                                                Delete
                                            </button>
                                        </form>
                                    
                                        <a href="{{route('features.edit',$item->id)}}" class="btn-inverse-warning for inverse buttons" style="text-decoration: none;">Edit</a>
                                    </td>
                                    <td>{{$item->feature_bullet}}</td>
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
