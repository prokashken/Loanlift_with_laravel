@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Blog Section Setting <span style="color:darkred; font-size: small;font-weight: bold;">[ To update the contents you can remove the contents from the fields and enter the desire text or image and hit update ]</span></h4>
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
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body" style="background-color: #007bff;">
                <form action="{{route('blogs.store')}}" method="POST">
                    @csrf
                    <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label style="color:white;">Sub-Title</label>
                            <input type="text" name="blog_sub_title" value="{{$blog_data != null ? $blog_data->blog_sub_title : ''}}" class="form-control" placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label style="color:white;">Heading</label>
                            <input type="text" name="blog_heading" value="{{$blog_data != null ? $blog_data->blog_heading : ''}}" class="form-control" placeholder="" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label style="color:white;">Description</label>
                            <input type="text" name="blog_description"  value="{{$blog_data != null ? $blog_data->blog_description : ''}}" class="form-control" placeholder="" />
                        </div>
                    </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-sm-12">
                            <button type="submit" class="btn btn-primary mr-2">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <form class="form-sample" action="{{route('blogs.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <p class="card-description col-md-12">
                Create Blog Card <span style="color:darkred; font-size: small;font-weight: bold;">[You can create new Blog card each time by filling up the below fields and hit <strong style="color:yellowgreen;">Create New One</strong> button]</span>
            </p>
             <div class="col-md-6">
                 <div class="form-group">
                     <label>Topic</label>
                     <input type="text" name="blog_tag1" class="form-control" placeholder="E.g Loan" />
                 </div>
             </div>
             <div class="col-md-6">
                 <div class="form-group">
                     <label>Writter Name</label>
                     <input type="text" name="blog_tag2" class="form-control" placeholder="E.g By Deni" />
                 </div>
             </div>
             <div class="col-md-6">
                 <div class="form-group">
                     <label>Date</label>
                     <input type="text" name="blog_tag3" class="form-control" placeholder="E.g On 29 Sup 2024" />
                 </div>
             </div>
             <div class="col-md-6">
                 <div class="form-group">
                     <label>Blog Title</label>
                     <input type="text" name="blog_heading2" class="form-control" placeholder="" />
                 </div>
             </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Upload Blog Image <span style="color:green; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:418x267 ]</span></label>
                    <input type="file" name="blog_client_img" class="file-upload-default" />
                    <div class="input-group col-xs-12">
                        <input type="text" class="form-control file-upload-info" disabled="" placeholder="Upload Image" />
                        <span class="input-group-append">
                            <button class="file-upload-browse btn btn-primary" type="button">Upload</button>
                        </span>
                    </div>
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
                <h4 class="card-title text-center">List Of Blogs</h4>
                <div class="table-responsive pt-3">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Topic</th>
                                <th>Writer Name</th>
                                <th>Date</th>                    
                                <th>Blog Title</th>
                                <th>Blog Image</th>                                      
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($blog_items as $item)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>
                                        <form action="{{ route('blogs.destroy', $item->id) }}" method="POST" style="display: inline-block;" >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-inverse-danger for inverse buttons" onclick="return confirm('Are you sure you want to delete this item?')">
                                                Delete
                                            </button>
                                        </form>
                                    
                                        <a href="{{route('blogs.edit',$item->id)}}" class="btn-inverse-warning for inverse buttons" style="text-decoration: none;">Edit</a>
                                    </td>
                                    <td>{{$item->blog_tag1}}</td>
                                    <td>{{$item->blog_tag2}}</td>
                                    <td>{{$item->blog_tag3}}</td>
                                    <td>{{$item->blog_heading2}}</td>
                                    <td><img src="{{asset('storage/'.$item->blog_client_img)}}" alt="blog_client_img"></td>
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