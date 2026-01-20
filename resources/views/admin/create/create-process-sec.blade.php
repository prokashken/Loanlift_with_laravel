@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Process Section Setting <span style="color:darkred; font-size: small;font-weight: bold;">[ To update the contents you can remove the contents from the fields and enter the desire text or image and hit update ]</span></h4>
    <form class="form-sample" action="{{route('processes.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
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
                    <label>Sub-Title</label>
                    <input type="text" name="process_subtitle" value="{{$process_data != null ? $process_data->process_subtitle : ''}}" class="form-control" placeholder="E.g OUR PROCESS" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Main Heading</label>
                    <input type="text" name="process_heading" value="{{$process_data != null ? $process_data->process_heading : ''}}"  class="form-control" placeholder="E.g Consultation successful loan approval process" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Main Text</label>
                    <textarea class="form-control" name="process_text" id="exampleTextarea1" placeholder="Our comprehensive process ensures a seamless journey from initial consultation to successful loan approval. Experience personalized guidance and expert support every step of the way." style="field-sizing: content;">{{$process_data != null ? $process_data->process_text : ''}}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Video Link</label>
                    <input type="text" name="process_video_link" value="{{$process_data != null ? $process_data->process_video_link : ''}}" class="form-control" placeholder="E.g Personalized Loan" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Upload Video Thumbnail <span style="color:green; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:642x300 ]</span></label>
                    <input type="file" name="process_thumbnail" class="file-upload-default" />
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
                    <img src="{{$process_data != null ? asset('storage/'.$process_data->process_thumbnail) : ''}}" alt="process_thumbnail" width="200px" height="100px" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Upload Image <span style="color:green; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:306x385 ]</span></label>
                    <input type="file" name="process_image" class="file-upload-default" />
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
                    <img src="{{$process_data != null ? asset('storage/'.$process_data->process_image) : ''}}" alt="process_image" width="200px" height="100px" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>First Step Of The Process</label>
                    <input type="text" name="process_sub_h1" value="{{$process_data != null ? $process_data->process_sub_h1 : ''}}" class="form-control" placeholder="E.g Application" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>First Setp Description</label>
                    <textarea class="form-control" name="process_sub_text1" id="exampleTextarea1" style="field-sizing: content;" placeholder="E.g Start by filling out our easy online application form. Provide basic information about yourself and your financial needs.">{{$process_data != null ? $process_data->process_sub_text1 : ''}}</textarea>
                </div>
            </div>
  {{--           <div class="col-md-6">
                <div class="form-group">
                    <label>Second Step Of The Process</label>
                    <input type="text" name="process_sub_h2" value="{{$process_data != null ? $process_data->process_sub_h2 : ''}}"  class="form-control" placeholder="E.g Documentation" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Second Step Description</label>
                    <textarea class="form-control" name="process_sub_text2" id="exampleTextarea1" style="field-sizing: content;" placeholder="E.g Upon approval, you'll receive clear instructions on the required documentation. this may include income verification.">{{$process_data != null ? $process_data->process_sub_text2 : ''}}</textarea>
                </div>
            </div> --}}
            <div class="col-md-6">
                <div class="form-group">
                    <label>Second Step Of The Process</label>
                    <input type="text" name="process_sub_h3" value="{{$process_data != null ? $process_data->process_sub_h3 : ''}}"  class="form-control" placeholder="E.g Approval" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Second Step Description</label>
                    <textarea class="form-control" name="process_sub_text3" id="exampleTextarea1" style="field-sizing: content;" placeholder="E.g Once your application is reviewed, we aim to provide swift approval decisions. Our goal is to get you approved.">{{$process_data != null ? $process_data->process_sub_text3 : ''}}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Third Step Of THe Process</label>
                    <input type="text" name="process_sub_h4" value="{{$process_data != null ? $process_data->process_sub_h4 : ''}}"  class="form-control" placeholder="E.g Funding" />
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Third Step Description</label>
                    <textarea class="form-control" name="process_sub_text4" id="exampleTextarea1" style="field-sizing: content;" placeholder="E.g After your documentation is verified and finalized, we initiate the funding process. Funds are typically deposited.">{{$process_data != null ? $process_data->process_sub_text4 : ''}}</textarea>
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