@extends('layouts.main')

@section('content')
<div class="reset-container form-container">
    <h2>Reset Password</h2>

    <form method="POST" action="/reset-password">
        @csrf

        <div class="mb-3">
            <input type="hidden" name="token" value="{{ $token }}" class="form-control">
        </div>

        <div class="mb-3">
            <input type="password" name="password" placeholder="New password" class="form-control" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password_confirmation" placeholder="Confirm password" class="form-control" required>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">
                Reset Password
            </button>
        </div>

    </form>
</div>
@endsection