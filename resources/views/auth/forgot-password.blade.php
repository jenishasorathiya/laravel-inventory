@extends('layouts.main')

@section('content')
<div class="forgot-password-container form-container">
    <h2>Forgot Password</h2>

    <form method="POST" action="/forgot-password">
        @csrf
        
        <div class="mb-3">
            <input type="email" name="email" placeholder="Enter your email" class="form-control" required>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">
                Send Reset Link
            </button>
        </div>

        @if(session('success'))
            <p>{{ session('success') }}</p>
        @endif
    </form>
</div>
@endsection