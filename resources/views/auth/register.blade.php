@extends('layouts.main')

@section('content')
<div class="register-container form-container">
    <h2>Register</h2>
    <form method="POST" action="/register">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control" name="name" id="name" placeholder="Full Name" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" placeholder="Confirm Password" required>
        </div>

        {{-- <div class="mb-3">
            <label for="role_id" class="form-label">Role</label>
            <select class="form-select" name="role_id" id="role_id">
                <option value="3">Staff</option>
            </select>
        </div> --}}

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary">Register</button>
        </div>

        @if($errors->any())
            <ul class="errors mt-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    </form>
</div>
@endsection