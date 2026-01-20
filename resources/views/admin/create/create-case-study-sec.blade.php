@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Protfolio Section Setting <span style="color:darkred; font-size: small;font-weight: bold;">[you can remove the contents from the <strong style="color:yellowgreen;"> Protfolio Subtitle</strong> and <strong style="color:yellowgreen;">Protfolio Heading</strong> and enter the desire text and hit update]</span></h4>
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
                <form action="{{route('studies.store')}}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color:white;"> Protfolio Subtitle</label>
                                <input type="text" name="case_study_sub_title" value="{{$case_study_data == null ? '' : $case_study_data->case_study_sub_title}}" class="form-control" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label style="color:white;">Protfolio Heading</label>
                            <input type="text" name="case_study_heading" value="{{$case_study_data == null ? '' : $case_study_data->case_study_heading}}" class="form-control" />
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-sm-12">
                            <button type="submit" class="btn btn-primary mr-2">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <form class="form-sample" action="{{route('studies.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <p class="card-description col-md-12">
                Protfolio Card Section
            </p>
            <div class="col-md-6">
                <div class="form-group">
                  <label>Upload Background Image <span style="color:green; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:1900x700 ]</span></label>
                  <input type="file" name="case_study_bg" class="file-upload-default">
                  <div class="input-group col-xs-12">
                    <input type="text" class="form-control file-upload-info" disabled placeholder="Upload Image">
                    <span class="input-group-append">
                      <button class="file-upload-browse btn btn-primary" type="button">Upload</button>
                    </span>
                  </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Card Heading</label>
                    <input type="text" name="case_study_heading2" class="form-control" placeholder="E.g LoanLift's strategies for enhancing loan accessibility" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Card Tag</label>
                    <textarea class="form-control" name="case_study_tag" id="exampleTextarea1" style="field-sizing: content;" placeholder="Business"></textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Card Client Name</label>
                    <input type="text" name="case_study_client_name" class="form-control" placeholder="E.g Streamlined Application" />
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
                                <th>Heading</th>
                                <th>Tag</th>
                                <th>Client Name</th>
                                <th>Background Image</th>                      
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($case_study_items as $item)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>
                                        <form action="{{ route('studies.destroy', $item->id) }}" method="POST" style="display: inline-block;" >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-inverse-danger for inverse buttons" onclick="return confirm('Are you sure you want to delete this item?')">
                                                Delete
                                            </button>
                                        </form>
                                    
                                        <a href="{{route('studies.edit',$item->id)}}" class="btn-inverse-warning for inverse buttons" style="text-decoration: none;">Edit</a>
                                    </td>
                                    <td>{{$item->case_study_heading2}}</td>
                                    <td>{{$item->case_study_tag}}</td>
                                    <td>{{$item->case_study_client_name}}</td>
                                    <td><img src="{{asset('storage/'.$item->case_study_bg)}}" alt="case_study_bg"></td>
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