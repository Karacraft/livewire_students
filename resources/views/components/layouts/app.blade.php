<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Page Title' }}</title>

        {{-- Sakura CSS --}}
        {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sakura.css/css/sakura.css" type="text/css"> --}}
        
        {{-- Simple.Css --}}
        <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">

        {{-- MVP.css --}}
        {{-- <link rel="stylesheet" href="https://unpkg.com/mvp.css">  --}}

        {{-- Tacit --}}
        {{-- <link rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/tacit-css@1.9.3/dist/tacit-css.min.css"
            /> --}}

        {{-- Picnic --}}
        {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/picnic"> --}}
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
<body>
    {{ $slot }}
</body>
</html>
