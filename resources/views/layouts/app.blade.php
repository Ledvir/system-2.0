<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="userId" content="{{ Auth::check() ? Auth::user()->id : '' }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <!-- <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" /> -->

    <!-- Scripts -->
    @vite(['resources/scss/style.scss', 'resources/js/app.js'])
</head>

<body>
    <div id="app">        
        @if (Auth::check())
            @if (Auth::user()->role_id == 1)
                @include('layouts.sidebar-administrator')
            @elseif (Auth::user()->role_id == 2)
                @include('layouts.sidebar-seller')
            @else
                @include('layouts.sidebar-warehouseman')
            @endif
        @endif
    
        <div class="wrapper d-flex flex-column min-vh-100">
            @include('layouts.header')
            <div class="body flex-grow-1">
                <div class="container-lg px-4">
                    {{ $slot }}
                </div>
            </div>
            <footer class="footer px-4">
                <div><a href="https://coreui.io">CoreUI </a><a
                        href="https://coreui.io/product/free-bootstrap-admin-template/">Bootstrap Admin Template</a>
                    &copy;
                    2025 creativeLabs.</div>
                <div class="ms-auto">Powered by&nbsp;<a href="https://coreui.io/docs/">CoreUI UI Components</a></div>
            </footer>
        </div>
    </div>
</body>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js" integrity="sha512-CQBWl4fJHWbryGE+Pc7UAxWMUMNMWzWxF4SQo9CgkJIN1kx6djDQZjh3Y8SZ1d+6I+1zze6Z7kHXO7q3UyZAWw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

</html>