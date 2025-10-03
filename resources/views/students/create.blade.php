@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Students Page</div>
        <div class="card-body">
            <form action="{{url('students')}}" method="post">
                @csrf
                <label>Name</label><br>
                <input type="text" name="name" id="name" class="form-control"><br>
                <label>Address</label><br>
                <input type="text" name="address" id="address" class="form-control"><br>
                <label>Mobile</label><br>
                <input type="text" name="mobile" id="mobile" class="form-control"><br>
                <button class="btn btn-success btn-sm" type="submit"><i class="fa fa-save"></i>Submit</button>

            </form>
        </div>
</div>

@endsection
