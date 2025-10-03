@extends('layout')
@section('content')
    <div class="card">
    <div class="card-header">Edit Page</div>
        <div class="card-body">
            <form action="{{ url('batches/' . $batches->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Name</label><br>
    <input type="text" name="name" value="{{ $batches->name }}" class="form-control"><br>

    <label>Course</label><br>
    <input type="text" name="syllabus" value="{{ $batches->course->name }}" class="form-control"><br>

    <label>Start Date</label><br>
    <input type="text" name="duration" value="{{ $batches->start_date}}" class="form-control"><br><br>

    <input type="submit" value="Update" class="btn btn-success"><br>
</form>

        </div>
</div>

@endsection
