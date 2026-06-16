@extends('layouts.main')

@section('content')
<div class="login-container form-container">
    <h2>Login</h2>

    <form method="POST" action="/login">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   placeholder="Enter your email"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Enter your password"
                   required>
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary">
                Login
            </button>
        </div>

        @if($errors->any())
            <div class="alert alert-danger mt-3">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif


        <p class="mt-4">
            <a href="/forgot-password" class="d-block mt-2">
                Forgot password?
            </a>
        </p>
    </form>
</div>
@endsection