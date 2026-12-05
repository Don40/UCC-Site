<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Union Christian College, Umiam, Meghalaya - one of the unique educational institutions in the North Eastern region, popularly known as UCC.">
    <meta name="author" content="Union Christian College, Umiam">
    <meta property="og:title" content="Official Website | Union Christian College, Meghalaya">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('ms-icon-310x310.png') }}">
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <title>@yield('title', 'Official Website | Union Christian College, Meghalaya')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 font-sans text-slate-800 antialiased">

    @include('partials.site.header')

    <main>
        @yield('content')
    </main>

    @include('partials.site.footer')

    @stack('scripts')
</body>

</html>
