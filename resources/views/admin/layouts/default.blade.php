<!DOCTYPE html>
<html lang="eng">

<head>
    <meta charset="utf-8" />

    {{-- Title Section --}}
    <title>{{ config('app.name') }} | @yield('title', $page_title ?? 'Login')</title>

    {{-- Meta Data --}}
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('/media/logos/amins.png') }}" />
    @include('admin.layouts.base._header')
    {{-- Includable CSS --}}
    @yield('styles')
    @stack('styles')
</head>

<body class="bg-silver-300">
    @include('admin.layouts.partials.errors.error_messages')
    @yield('content')
    @include('admin.layouts.base._footer')
    {{-- Includable JS --}}
    @yield('scripts')
    @stack('scripts')
</body>

</html>
