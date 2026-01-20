@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Edit & Update The Member Info</h4>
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
    <form class="form-sample" action="{{route('teams.update',$team_item->id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Upload Team Member Photo</label>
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
                    <img src="{{$team_item != null ? asset('storage/'.$team_item->team_img) : ''}}" alt="team_img" height="100px" width="200px" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Team Member Name</label>
                    <input type="text" name="team_name" value="{{$team_item != null ? $team_item->team_name : ''}}" class="form-control" placeholder="E.g Joan Johnson" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Team Member Designation</label>
                    <input type="text" name="team_designation" value="{{$team_item != null ? $team_item->team_designation : ''}}" class="form-control" placeholder="E.g Joan Johnson" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Team Member Facebook Link</label>
                    <input type="text" name="team_fb_link" value="{{$team_item != null ? $team_item->team_fb_link : ''}}" class="form-control" placeholder="" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Team Member Instagram Link</label>
                    <input type="text" name="team_insta_link" value="{{$team_item != null ? $team_item->team_insta_link : ''}}" class="form-control" placeholder="" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Team Member X link</label>
                    <input type="text" name="team_x_link" value="{{$team_item != null ? $team_item->team_x_link : ''}}" class="form-control" placeholder="" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Team Member Linkdin Link</label>
                    <input type="text" name="team_linkdin_link" value="{{$team_item != null ? $team_item->team_linkdin_link : ''}}" class="form-control" placeholder="" />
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