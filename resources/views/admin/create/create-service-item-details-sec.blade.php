@php
    use App\Models\ServiceItem;
@endphp
@extends('admin.layouts.app')
@section('content')
    <h4 class="card-title">Add Service Item Details<span style="color:darkred; font-size: small;font-weight: bold;">[ To update the contents you can remove the contents from the fields and enter the desire text or image and hit update ]</span></h4>
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body" style="background-color:goldenrod;">
                <form action="{{route('itemdetails.store')}}" method="POST" enctype="multipart/form-data" class="form-sample">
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
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                           <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Select the service you want to add detail</label>
                                <select name="service_item_id" class="form-control" required>
                                    <option value="" selected disabled>-- Select One --</option>
                                    @foreach($service_items as $item)
                                        <option value="{{$item->id}}">{{$item->service_card_heading}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color:white;">Upload Banner Image <span style="color:white; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:1920x450 ]</span></label>
                                <input type="file" name="details_banner_img" class="file-upload-default" />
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
                                <label style="color:white;">Upload First Image <span style="color:white; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:866x507 ]</span></label>
                                <input type="file" name="first_img" class="file-upload-default" />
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
                                <label style="color:white;">Upload Second Image <span style="color:white; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:530x345 ]</span></label>
                                <input type="file" name="second_img" class="file-upload-default" />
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
                                <label style="color:white;">Upload Third Image <span style="color:white; font-size: small;font-weight: bold;">[ Image should be jpeg,png,jpg,gif,svg and size:306x345 ]</span></label>
                                <input type="file" name="third_img" class="file-upload-default" />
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
                                <label>First Paragraph</label>
                                {{-- <input type="text" name="hidden_id" value="{{$item_details != null ? $item_details->id : ''}}" hidden> --}}
                                <textarea class="form-control" name="p1" id="exampleTextarea1" style="field-sizing: content;"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Second Paragraph</label>
                                <textarea class="form-control" name="p2" id="exampleTextarea1" style="field-sizing: content;"></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <button type="submit" class="btn btn-primary mr-2">Create New</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">List Of Sevices with details</h4>
                <div class="table-responsive pt-3">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Action</th>
                                <th>Service Name</th>
                                <th>First Paragraph</th>
                                <th>Second Paragraph</th>
                                <th>Bullet Points</th>
                                <th>Banner Image</th>
                                <th>First Image</th>
                                <th>Second Image</th>
                                <th>Third Image</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($items_details)
                                @forelse ($items_details as $item)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>
                                                <form action="{{ route('itemdetails.destroy',$item->id ) }}" method="POST" style="display: inline-block;" >
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="text" name="from_create" hidden>
                                                    <button type="submit" class="btn-inverse-danger for inverse buttons" onclick="return confirm('Are you sure you want to delete this item?')">
                                                        Delete
                                                    </button>
                                                </form>
                                                <a href="{{route('itemdetails.edit',$item->id)}}" class="btn-inverse-warning for inverse buttons" style="text-decoration: none;">Edit</a>
                                            </td>
                                            <td>{{ServiceItem::find($item->service_item_id)->service_card_heading != null ? ServiceItem::find($item->service_item_id)->service_card_heading : ''}}</td>
                                            <td>{{$item->p1}}</td>
                                            <td>{{$item->p2}}</td>
                                            <td>
                                                @if(isset($item->detail_bullet) && is_array($item->detail_bullet))
                                                    <ul>
                                                        @foreach($item->detail_bullet as $bullet)
                                                            <li>{{ $bullet }}</li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    {{ $item->detail_bullet }}
                                                @endif
                                            </td>
                                            <td><img src="{{$item != null ? asset('storage/'.$item->details_banner_img) : ''}}" alt="details_banner_img" width="200px" height="100px" /></td>
                                            <td><img src="{{$item != null ? asset('storage/'.$item->first_img) : ''}}" alt="first_img" width="200px" height="100px" /></td>
                                            <td><img src="{{$item != null ? asset('storage/'.$item->second_img) : ''}}" alt="second_img" width="200px" height="100px" /></td>
                                            <td><img src="{{$item != null ? asset('storage/'.$item->third_img) : ''}}" alt="third_img" width="200px" height="100px" /></td>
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
@push('script')
<script>
    document.querySelector('form').addEventListener('submit', function(event) {
        let selectElement = document.querySelector('select[name="service_item_id"]');
        if (!selectElement.value) {
            alert("Please select a service.");
            event.preventDefault();
        }
    });
</script>
@endpush