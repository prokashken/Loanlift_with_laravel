@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Edit & Update Feature Bullet Point</h4>
    <form action="{{route('features.update',$feature_item->id)}}" method="POST" enctype="multipart/form-data" class="form-sample">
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
                    <label>Bullet Text</label>
                    <input type="text" name="feature_bullet" value="{{$feature_item != null ? $feature_item->feature_bullet : ''}}"  class="form-control" />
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
