<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sneat Admin') }}</title>

    @include('layouts.partials.styles')
</head>
<body>
    <div class="layout-wrapper">
        
        
            @include('layouts.partials.sidebar')
        

        <div class="layout-page">
            
        
                @include('layouts.partials.navbar')
            

            <div class="content-wrapper">
                @yield('content')
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>