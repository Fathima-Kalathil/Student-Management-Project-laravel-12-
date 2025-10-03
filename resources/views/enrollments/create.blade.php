@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Enrollment</div>
        <div class="card-body">
            <form action="{{url('enrollments')}}" method="post">
                @csrf
                <label>Enroll no</label><br>
                <input type="text" name="enroll_no" id="enroll_no" class="form-control"><br>
                <label>Batch</label><br>
                {{-- <input type="text" name="batch_id" id="batch_id" class="form-control"><br> --}}
                <select name="batch_id" id="batch_id" class="form-control">
                    @foreach ($batches as $id => $name )
                    <option value="{{$id}}">{{$name}}</option>
                    @endforeach
                </select>

                <label>Student</label><br>
                {{-- <input type="text" name="student_id" id="student_id" class="form-control"><br> --}}
                  <select name="student_id" id="student_id" class="form-control">
                    @foreach ($students as $id => $name )
                    <option value="{{$id}}">{{$name}}</option>
                    @endforeach
                </select>
                <label>Join Date</label><br>
                <input type="text" name="join_date" id="join_date" class="form-control"><br>
                <label>Fee</label><br>
                <input type="text" name="fee" id="fee" class="form-control"><br>
                <button class="btn btn-success btn-sm" type="submit"><i class="fa fa-save"></i>Submit</button>
            </form>
        </div>
</div>

@endsection
