@extends('admin.layouts.app') 
@section('content')
<h4 class="card-title">Service Details Section Setting <span style="color:darkred; font-size: small;font-weight: bold;">[you can remove the contents from the below fields and enter the desire text and hit update]</span></h4>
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
            <div class="card-body" style="background-color:goldenrod;">
                <form action="{{route('details.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color:white;">Upload Right Card Background Image <span style="color:white; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:358x403 ]</span></label>
                                <input type="file" name="card_bg_img" class="file-upload-default" />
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
                                <img src="{{$details_data != null ? asset('storage/'.$details_data->card_bg_img) : ''}}" alt="card_bg_img" width="200px" height="100px" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color:white;"> Card Heading</label>
                                <input type="text" name="card_headline" value="{{$details_data == null ? '' : $details_data->card_headline}}" class="form-control" />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Starting Image Section</label>
                                <div class="col-sm-4">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="show_first_img" id="membershipRadios1" value="1" @if($details_data != null && $details_data->show_first_img == 1) checked @endif />
                                            Show
                                        </label>
                                    </div>
                                </div>
                                <div class="col-sm-5">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="show_first_img" id="membershipRadios2" value="0" @if($details_data != null && $details_data->show_first_img == 0) checked @endif  />
                                            Hide
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">2nd & 3rd Image Section</label>
                                <div class="col-sm-4">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="show_second_third_img" id="membershipRadios1" value="1" @if($details_data != null && $details_data->show_second_third_img == 1) checked @endif />
                                            Show
                                        </label>
                                    </div>
                                </div>
                                <div class="col-sm-5">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="show_second_third_img" id="membershipRadios2" value="0" @if($details_data != null && $details_data->show_second_third_img == 0) checked @endif  />
                                            Hide
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Download Brochure Section</label>
                                <div class="col-sm-4">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="show_download" id="membershipRadios1" value="1" @if($details_data != null && $details_data->show_download == 1) checked @endif />
                                            Show
                                        </label>
                                    </div>
                                </div>
                                <div class="col-sm-5">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="show_download" id="membershipRadios2" value="0" @if($details_data != null && $details_data->show_download == 0) checked @endif  />
                                            Hide
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Card Section</label>
                                <div class="col-sm-4">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="show_card" id="membershipRadios1" value="1" @if($details_data != null && $details_data->show_card == 1) checked @endif />
                                            Show
                                        </label>
                                    </div>
                                </div>
                                <div class="col-sm-5">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="show_card" id="membershipRadios2" value="0" @if($details_data != null && $details_data->show_card == 0) checked @endif  />
                                            Hide
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Question & Answer Section</label>
                                <div class="col-sm-4">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="show_questions" id="membershipRadios1" value="1" @if($details_data != null && $details_data->show_questions == 1) checked @endif />
                                            Show
                                        </label>
                                    </div>
                                </div>
                                <div class="col-sm-5">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="show_questions" id="membershipRadios2" value="0" @if($details_data != null && $details_data->show_questions == 0) checked @endif  />
                                            Hide
                                        </label>
                                    </div>
                                </div>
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
    <form action="{{route('details.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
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
            <p class="card-description col-md-12">
                Create Individual Question with Answer <span style="color:darkred; font-size: small;font-weight: bold;">[You can create new Question with Answer each time by filling up the below fields and hit <strong style="color:yellowgreen;">Create New One</strong> button]</span>
            </p>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Question</label>
                    <textarea class="form-control" name="question" required></textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Answer</label>
                    <textarea class="form-control" name="answer" required></textarea>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <button type="submit" class="btn btn-primary mr-2">Create/Add New One</button>
            </div>
        </div>
    </form>
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">List Of Question & Answer</h4>
                <div class="table-responsive pt-3">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Qusetion</th>
                                <th>Answer</th>                       
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($details_data) && !empty($details_data->qa_pairs))
                                @forelse ($details_data->qa_pairs as $section => $qa)
                                    @foreach ($qa as $question => $answer)
                                        <tr>
                                            <td>{{$section}}</td>
                                            <td>
                                                <form action="{{ route('details.destroy', $section) }}" method="POST" style="display: inline-block;" >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-inverse-danger for inverse buttons" onclick="return confirm('Are you sure you want to delete this item?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            
                                                <a href="{{route('details.edit',$section)}}" class="btn-inverse-warning for inverse buttons" style="text-decoration: none;">Edit</a>
                                            </td>
                                            <td>{{$question}}</td>
                                            <td>{{$answer}}</td>
                                        </tr>
                                    @endforeach
                                @empty
                                    <p>No data found</p>
                                @endforelse
                            @else
                                <tr><td colspan="4">Nothing found</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
