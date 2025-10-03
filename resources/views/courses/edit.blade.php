@extends('layout')
@section('content')
    <div class="card">
    <div class="card-header">Edit Page</div>
        <div class="card-body">
            <form action="{{ url('courses/' . $courses->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Name</label><br>
    <input type="text" name="name" value="{{ $courses->name }}" class="form-control"><br>

    <label>Syllabus</label><br>
    <input type="text" name="syllabus" value="{{ $courses->syllabus }}" class="form-control"><br>

    <label>Duration</label><br>
    <input type="text" name="duration" value="{{ $courses->duration}}" class="form-control"><br><br>

    <input type="submit" value="Update" class="btn btn-success"><br>
</form>

        </div>
</div>

@endsection
