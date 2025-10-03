@extends('layout')

@section('content')
<div class="card p-4" style="width: 350px; box-shadow: 0 0 10px rgba(0,0,0,0.2);">
    <h2 class="text-center mb-3">Register</h2>

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="form-group">
            <input type="text" name="name" placeholder="Name" value="{{ old('name') }}" class="form-control" required>
            @error('name') <p class="text-danger">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" class="form-control" required>
            @error('email') <p class="text-danger">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="Password" class="form-control" required>
            @error('password') <p class="text-danger">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <input type="password" name="password_confirmation" placeholder="Confirm Password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success btn-block">Register</button>
    </form>

    <p class="mt-2 text-center">Already have an account? <a href="{{ route('login.form') }}">Login</a></p>
</div>
@endsection
