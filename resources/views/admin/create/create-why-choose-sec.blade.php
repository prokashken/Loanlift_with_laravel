@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Why Choose Section Setting <span style="color:darkred; font-size: small; font-weight: bold;">[ You can update the below fields by removing the contents and write the desire text and hit the update button. ]</span></h4>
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
    <form class="form-sample" action="{{route('chooses.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Sub-Title</label>
                    <input type="text" name="chose_subtitle" class="form-control" value="{{$why_choose_data != null ? $why_choose_data->chose_subtitle : ''}}" placeholder="E.g Who We are" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Main Heading</label>
                    <input type="text" name="chose_heading" class="form-control" value="{{$why_choose_data != null ? $why_choose_data->chose_heading : ''}}" placeholder="E.g Who We are" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Upload Image <span style="color:green; font-size: small; font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:2603x952 ]</span></label>
                    <input type="file" name="chose_image" class="file-upload-default" />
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
                    <img src="{{ $why_choose_data != null ? asset('storage/'.$why_choose_data->chose_image) : ''}}" width="200px" height="100px" alt="chose_image" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Bottom Box 1 Heading</label>
                    <input type="text" name="chose_sub_h1" class="form-control" value="{{$why_choose_data != null ? $why_choose_data->chose_sub_h1 : ''}}" placeholder="E.g Personalized Loan" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Bottom Box 1 Text</label>
                    <textarea class="form-control" name="chose_sub_text1"  id="exampleTextarea1" style="field-sizing: content;">{{$why_choose_data != null ? $why_choose_data->chose_sub_text1 : ''}}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Bottom Box 2 Heading</label>
                    <input type="text" name="chose_sub_h2" class="form-control" value="{{$why_choose_data != null ? $why_choose_data->chose_sub_h2 : ''}}" placeholder="E.g Competitive Rates" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Bottom Box 2 Text</label>
                    <textarea class="form-control" name="chose_sub_text2"  id="exampleTextarea1" style="field-sizing: content;">{{$why_choose_data != null ? $why_choose_data->chose_sub_text2 : ''}}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Bottom Box 3 Heading</label>
                    <input type="text" name="chose_sub_h3" value="{{$why_choose_data != null ? $why_choose_data->chose_sub_h3 : ''}}" class="form-control" placeholder="E.g Trusted Partner" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Bottom Box 4 Text</label>
                    <textarea class="form-control" name="chose_sub_text3" id="exampleTextarea1" style="field-sizing: content;">{{$why_choose_data != null ? $why_choose_data->chose_sub_text3 : ''}}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Years Of Trusted  Expertise You Have</label>
                    <input type="text" name="chose_years_expertise" value="{{$why_choose_data != null ? $why_choose_data->chose_years_expertise : ''}}" class="form-control" placeholder="Enter any number" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>How Many Loans You Approved</label>
                    <input type="text" name="chose_loan_approved" value="{{$why_choose_data != null ? $why_choose_data->chose_loan_approved : ''}}" class="form-control" placeholder="Enter any number" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Number Of Satisfied Clients You Have</label>
                    <input type="text" name="chose_satisfied_clients" value="{{$why_choose_data != null ? $why_choose_data->chose_satisfied_clients : ''}}" class="form-control" placeholder="Enter any number" />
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