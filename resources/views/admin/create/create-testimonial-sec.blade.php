@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Testimonial Section Setting <span style="color:darkred; font-size: small;font-weight: bold;">[ To update the contents you can remove the contents from the fields and enter the desire text or image and hit update ]</span></h4>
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
                <form action="{{route('testimonials.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color: white;">Upload Left Video Thumbnail <span style="color:white; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:521x590 ]</span></label>
                                <input type="file" name="testimonial_thumbnail" class="file-upload-default" />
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
                                <img src="{{$testimonial_data !=null ? asset('storage/'.$testimonial_data->testimonial_thumbnail) : ''}}" alt="testimonial_thumbnail"  width="200px" height="100px" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color: white;">Video Link</label>
                                <input type="text" name="testimonial_video_link" value="{{$testimonial_data !=null ? $testimonial_data->testimonial_video_link : ''}}" class="form-control" placeholder="E.g Joan Johnson" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color: white;">Sub-Title</label>
                                 <input type="text" name="testimonial_sub_title" value="{{$testimonial_data !=null ? $testimonial_data->testimonial_sub_title : ''}}" class="form-control" placeholder="E.g Joan Johnson" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color: white;">Heading</label>
                                <input type="text" name="testimonial_heading" value="{{$testimonial_data !=null ? $testimonial_data->testimonial_heading : ''}}" class="form-control" placeholder="" />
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
    <form class="form-sample" action="{{route('testimonials.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <p class="card-description col-md-12">
                Creat Testimonial <span style="color:darkred; font-size: small;font-weight: bold;">[You can create new testimonial each time by filling up the below fields and hit <strong style="color:yellowgreen;">Create New One</strong> button]</span>
            </p>
            <div class="col-md-6">
                 <div class="form-group">
                     <label>Client Name</label>
                     <input type="text" name="testimonial_client_name" class="form-control" placeholder="E.g Alexandra Southern" />
                 </div>
             </div>
             <div class="col-md-6">
                 <div class="form-group">
                     <label>Client Comment</label>
                        <textarea class="form-control" name="testimonial_client_cmnt" id="exampleTextarea1" style="field-sizing: content;" placeholder="Signing the agreement and completing the documentation with Loanlift was seamless and straightforward. Their team guided me through every step, ensuring I understood all the details. I felt confident and well-informed throughout the entire process"></textarea>
                 </div>
             </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Upload Client Photo <span style="color:green; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:78x78 ]</span></label>
                    <input type="file" name="testimonial_client_img" class="file-upload-default" />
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
                <h4 class="card-title text-center">List Of Cards</h4>
                <div class="table-responsive pt-3">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Client</th>
                                <th>Comment</th>
                                <th>Client Image</th>                    
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($testimonial_items as $item)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>
                                        <form action="{{ route('testimonials.destroy', $item->id) }}" method="POST" style="display: inline-block;" >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-inverse-danger for inverse buttons" onclick="return confirm('Are you sure you want to delete this item?')">
                                                Delete
                                            </button>
                                        </form>
                                    
                                        <a href="{{route('testimonials.edit',$item->id)}}" class="btn-inverse-warning for inverse buttons" style="text-decoration: none;">Edit</a>
                                    </td>
                                    <td>{{$item->testimonial_client_name}}</td>
                                    <td>{{$item->testimonial_client_cmnt}}</td>
                                    <td><img src="{{asset('storage/'.$item->testimonial_client_img)}}" alt="case_study_bg"></td>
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