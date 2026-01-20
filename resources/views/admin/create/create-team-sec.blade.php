@extends('admin.layouts.app')
@section('content')
<h4 class="card-title">Team Section Setting <span style="color:darkred; font-size: small;font-weight: bold;">[ To update the contents you can remove the contents from the fields and enter the desire text and hit update ]</span></h4>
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
                <form action="{{route('teams.store')}}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color:white;"> Team Subtitle</label>
                                <input type="text" name="team_sub_title" value="{{$team_data == null ? '' : $team_data->team_sub_title}}" class="form-control" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label style="color:white;">Team Heading</label>
                            <input type="text" name="team_heading" value="{{$team_data == null ? '' : $team_data->team_heading}}" class="form-control" />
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
    <form class="form-sample" action="{{route('teams.store')}}" method="POST" enctype="multipart/form-data" >
        @csrf
        <div class="row">
            <p class="card-description col-md-12">
                Create a team member <span style="color:darkred; font-size: small;font-weight: bold;">[You can create new team member each time by filling up the below fields and hit <strong style="color:yellowgreen;">Create New One</strong> button]</span>
            </p>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Upload Team Member Photo <span style="color:green; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:305x435 ]</span></label>
                    <input type="file" name="team_img" class="file-upload-default" />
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
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Team Member Name</label>
                    <input type="text" name="team_name" class="form-control" placeholder="E.g Joan Johnson" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Team Member Designation</label>
                    <input type="text" name="team_designation" class="form-control" placeholder="E.g Joan Johnson" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Team Member Facebook Link</label>
                    <input type="text" name="team_fb_link" class="form-control" placeholder="" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Team Member Instagram Link</label>
                    <input type="text" name="team_insta_link" class="form-control" placeholder="" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Team Member X link</label>
                    <input type="text" name="team_x_link" class="form-control" placeholder="" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Team Member Linkdin Link</label>
                    <input type="text" name="team_linkdin_link" class="form-control" placeholder="" />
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
                <h4 class="card-title text-center">List Of Team Members</h4>
                <div class="table-responsive pt-3">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Member Name</th>
                                <th>Designation</th>
                                <th>Image</th>
                                <th>Facebook Link</th>                      
                                <th>Instagram Link</th>                      
                                <th>X Link</th>                      
                                <th>Linkdin Link</th>                      
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($team_items as $item)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>
                                        <form action="{{ route('teams.destroy', $item->id) }}" method="POST" style="display: inline-block;" >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-inverse-danger for inverse buttons" onclick="return confirm('Are you sure you want to delete this item?')">
                                                Delete
                                            </button>
                                        </form>
                                    
                                        <a href="{{route('teams.edit',$item->id)}}" class="btn-inverse-warning for inverse buttons" style="text-decoration: none;">Edit</a>
                                    </td>
                                    <td>{{$item->team_name}}</td>
                                    <td>{{$item->team_designation}}</td>
                                    <td><img src="{{asset('storage/'.$item->team_img)}}" alt="team_img"></td>
                                    <td>{{$item->team_fb_link}}</td>
                                    <td>{{$item->team_insta_link}}</td>
                                    <td>{{$item->team_x_link}}</td>
                                    <td>{{$item->team_linkdin_link}}</td>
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