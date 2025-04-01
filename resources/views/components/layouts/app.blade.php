<!DOCTYPE html>
<!--
* CoreUI - Free Bootstrap Admin Template
* @version v5.2.0
* @link https://coreui.io/product/free-bootstrap-admin-template/
* Copyright (c) 2025 creativeLabs Łukasz Holeczek
* Licensed under MIT (https://github.com/coreui/coreui-free-bootstrap-admin-template/blob/main/LICENSE)
-->

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.head')
</head>

<body>
    <div id="app">
        @include('components.layouts.app.sidebar')
        <div class="wrapper d-flex flex-column min-vh-100">
            @include('components.layouts.app.header')
            <div class="body flex-grow-1">
                <div class="container-lg px-4">
                    @yield('content')
                </div>
            </div>
            <footer class="footer px-4">
                <div><a href="https://coreui.io">CoreUI </a><a
                        href="https://coreui.io/product/free-bootstrap-admin-template/">Bootstrap Admin Template</a> &copy;
                    2025 creativeLabs.</div>
                <div class="ms-auto">Powered by&nbsp;<a href="https://coreui.io/docs/">CoreUI UI Components</a></div>
            </footer>
        </div>
    </div>
</body>

</html>