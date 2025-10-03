@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Courses Page</div>
        <div class="card-body">
            <form action="{{url('courses')}}" method="post">
                @csrf
                <label>Name</label><br>
                <input type="text" name="name" id="name" class="form-control"><br>
                <label>Syllabus</label><br>
                <input type="text" name="syllabus" id="syllabus" class="form-control"><br>
                <label>Duration</label><br>
                <input type="text" name="duration" id="duration" class="form-control"><br>
                <button class="btn btn-success btn-sm" type="submit"><i class="fa fa-save"></i>Submit</button>

            </form>
        </div>
</div>

@endsection
