@extends('layout')

@section('content')
<div class="card p-4" style="width: 350px; box-shadow: 0 0 10px rgba(0,0,0,0.2);">
    <h2 class="text-center mb-3">Login</h2>

    @if(session('success'))
        <p class="text-success">{{ session('success') }}</p>
    @endif
    @if(session('error'))
        <p class="text-danger">{{ session('error') }}</p>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="form-group">
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" class="form-control" required>
            @error('email') <p class="text-danger">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="Password" class="form-control" required>
            @error('password') <p class="text-danger">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>

    <p class="mt-2 text-center">Don't have an account? <a href="{{ route('register.form') }}">Register</a></p>
</div>
@endsection
