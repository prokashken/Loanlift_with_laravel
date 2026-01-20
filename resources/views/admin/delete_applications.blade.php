@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">You can delete specific item or all at once</span></h4>
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">List Of Sevices with details</h4>
                <div class="table-responsive pt-3">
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
                    <form action="{{ route('applications.destroyAll') }}" method="POST" style="display: inline-block;" >
                        @csrf
                        <button type="submit" class="btn-inverse-danger for inverse buttons" onclick="return confirm('Are you sure you want to delete all items?')">
                            Delete All
                        </button>
                    </form>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Applicant Name</th>
                                <th>email</th>
                                <th>Phone</th>
                                <th>Dropbox Link</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($application_data)
                                @forelse ($application_data as $item)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>
                                                <form action="{{ route('applications.destroy',$item->id ) }}" method="POST" style="display: inline-block;" >
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="text" name="from_create" hidden>
                                                    <button type="submit" class="btn-inverse-danger for inverse buttons" onclick="return confirm('Are you sure you want to delete this item?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            </td>
                                            <td>{{$item->your_name}}</td>
                                            <td>{{$item->email}}</td>
                                            <td>{{$item->primary_contact}}</td>
                                            <td>{{$item->pdf}}</td>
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
