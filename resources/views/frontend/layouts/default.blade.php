<!DOCTYPE html>
<html lang="eng">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" />
    {{-- Title Section --}}
    <title>{{ config('app.name') }} | @yield('title')</title>
       <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Meta Data --}}
    @yield('seo-header')
    @include('frontend.layouts.base._header')
    @yield('styles')
    {{-- Includable CSS --}}

</head>

<body class="bg-silver-300">
    @include('frontend.layouts.base._navbar')
    @yield('content')
    @include('frontend.layouts.base._footer')
    {{-- Includable JS --}}
    @yield('scripts')
</body>

</html>
