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
                <form action="{{route('users.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >User Name <span style="color:red;">*<span></label>
                                <input type="text" name="user_name" value="{{old('user_name')}}" class="form-control @error('user_name') is-invalid @enderror" placeholder="" />
                                    @error('user_name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >User Email <span style="color:red;">*<span></label>
                                <input type="text" name="user_email" value="{{old('user_email')}}" class="form-control @error('user_email') is-invalid @enderror" placeholder="" />
                                @error('user_email')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >Password <span style="color:red;">*<span></label>
                                <input type="password" name="user_password" class="form-control @error('user_password') is-invalid @enderror" placeholder="" />
                                @error('user_password')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label >Confirm Password <span style="color:red;">*<span></label>
                                <input type="password" name="user_confirm_password" class="form-control @error('user_confirm_password') is-invalid @enderror" placeholder="" />
                                @error('user_confirm_password')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <button type="submit" class="btn btn-primary mr-2">Create</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">List Of Users</h4>
                <div class="table-responsive pt-3">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Name</th>
                                <th>Email</th>                   
                                <th>Created At</th>
                                <th>Updated At</th>                                      
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $item)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>
                                        @auth
                                            @if(auth()->user()->is_admin)
                                                <form action="{{ route('users.destroy', $item) }}" method="POST" style="display: inline-block;" >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-inverse-danger for inverse buttons" onclick="return confirm('Are you sure you want to delete this item?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            
                                                <a href="{{route('users.edit',$item)}}" class="btn-inverse-warning for inverse buttons" style="text-decoration: none;">Edit</a>
                                            @endif
                                        @endauth
                                    </td>
                                    <td>{{$item->name}}</td>
                                    <td>{{$item->email}}</td>
                                    <td>{{$item->created_at}}</td>
                                    <td>{{$item->updated_at}}</td>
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
