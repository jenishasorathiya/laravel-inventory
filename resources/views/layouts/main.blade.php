<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">
    <title>@yield('title', 'Inventory Management System')</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>
@include('partials.navbar')

{{-- PAGE CONTENT --}}
<div class="app-wrapper">
    @auth
        @if(auth()->user()->role->slug === 'admin')
            @include('partials.admin_sidebar')
        @else
            @include('partials.staff_sidebar')
        @endif
    @endauth

    <main class="app-content">
        @yield('content')
    </main>
</div>

{{-- @yield('content') --}}

{{-- JS --}}
<script src="{{ asset('assets/js/jquery-3.5.1.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
@stack('sidebar-script')
@stack('order-script')


</body>
</html>