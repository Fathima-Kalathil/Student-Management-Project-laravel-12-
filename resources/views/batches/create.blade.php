@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Batches</div>
        <div class="card-body">
            <form action="{{url('batches')}}" method="post">
                @csrf
                <label>Batch Name</label><br>
                <input type="text" name="name" id="name" class="form-control"><br>
                <label>Course</label><br>

                {{-- <input type="text" name="course_id" id="course_id" class="form-control"><br> --}}
                <select name="course_id" id="course_id" class="form-control">
                    @foreach ($courses as $id => $name)
                    <option value="{{$id}}">{{$name}}</option>

                    @endforeach
                </select>

                <label>Start Date</label><br>
                <input type="text" name="start_date" id="start_date" class="form-control"><br>
                <button class="btn btn-success btn-sm" type="submit"><i class="fa fa-save"></i>Submit</button>
            </form>
        </div>
</div>

@endsection
