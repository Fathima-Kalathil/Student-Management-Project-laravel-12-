@extends('layout')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h2>Payment</h2>
                </div>
                <div class="card-body">
                    <a href="{{ url('/payments/create') }}" class="btn btn-success btn-sm" title="Add Payment">
                        <i class="fa fa-plus" aria-hidden="true"></i> Add Payment
                    </a>
                    <br><br>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Enrollment No</th>
                                    <th>Paid Date</th>
                                    <th>Amount</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payments as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ optional($item->enrollment)->enroll_no }}</td>

                                        {{-- <td>{{ $item->enrollment->enroll_no}}</td> --}}
                                        <td>{{ $item->paid_date}}</td>
                                        <td>{{ $item->amount}}</td>

                                        <td>
                                            <a href="{{ url('/payments/' . $item->id) }}" class="btn btn-info btn-sm">
                                                <i class="fa fa-eye"></i> View
                                            </a>
                                            <a href="{{ url('/payments/' . $item->id . '/edit') }}" class="btn btn-primary btn-sm">
                                                <i class="fa fa-pencil"></i> Edit
                                            </a>
                                            <form action="{{ url('/payments/' . $item->id) }}" method="POST" style="display:inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash"></i> Delete
                                                </button>
                                            </form>
                                              <a href="{{url('/report/report1/'.$item->id)}}" title="Edit Payment"><button class="btn btn-success">
                                                <i class="fa fa-print" aria-hidden="true"></i>Print</button></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
