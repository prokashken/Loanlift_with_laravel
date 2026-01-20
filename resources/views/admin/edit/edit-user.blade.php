@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Create New User</h4>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif 
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body">
                <form action="{{route('users.update',$user)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >User Name <span style="color:red;">*<span></label>
                                <input type="text" name="user_name" value="{{ old('user_name', $user->name) }}" class="form-control @error('user_name') is-invalid @enderror">
                                    @error('user_name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >User Email <span style="color:red;">*<span></label>
                                <input type="text" name="user_email" value="{{ old('user_email', $user->email) }}" class="form-control @error('user_email') is-invalid @enderror">
                                    @error('user_email')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >Password <span style="color:red;">*<span></label>
                                <input type="password" name="user_password" class="form-control @error('user_password') is-invalid @enderror" placeholder="Leave blank to keep current password">
                                    @error('user_password')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >Confirm Password <span style="color:red;">*<span></label>
                                <input type="password" name="user_confirm_password" class="form-control @error('user_confirm_password') is-invalid @enderror">
                                    @error('user_confirm_password')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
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
@endsection
