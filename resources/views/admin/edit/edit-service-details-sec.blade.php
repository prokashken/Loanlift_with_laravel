@extends('admin.layouts.app')
@section('content')
<form action="{{ route('details.update', $id) }}" method="POST" style="display: inline-block;" >
	@csrf
	@method('PUT')
	@foreach($data as $question => $answer)
		<div class="row">
		    <p class="card-description col-md-12">
		        Edit Individual Question with Answer <span style="color:darkred; font-size: small;font-weight: bold;">[You can create new Question with Answer each time by filling up the below fields and hit <strong style="color:yellowgreen;">Create New One</strong> button]</span>
		    </p>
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
		    <div class="col-md-6">
		        <div class="form-group">
		            <label>Question</label>
		            <textarea class="form-control" name="question" required>{{$question}}</textarea>
		        </div>
		    </div>
		    <div class="col-md-6">
		        <div class="form-group">
		            <label>Answer</label>
		            <textarea class="form-control" name="answer" required>{{$answer}}</textarea>
		        </div>
		    </div>
		</div>
		<div class="row">
		    <div class="col-sm-12">
		        <button type="submit" class="btn btn-primary mr-2">Update</button>
		    </div>
		</div>
	@endforeach
</form>
@endsection