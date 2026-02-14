<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('layouts.include.compatibility')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts -->
    @include('layouts.include.style')
    <!-- Scripts -->
    {{-- @vite(['resources/sass/app.scss', 'resources/js/app.js']) --}}
</head>

<body>
    <div class="page-box">
        @include('layouts.include.sidebar')
        <div class="main-content">
            @include('layouts.include.header')
            @yield('content') 
        </div>
    </div>

    @include('layouts.include.scripts')
    @stack('js')
</body>

</html>
