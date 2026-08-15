<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    

    <meta
        http-equiv="X-UA-Compatible"
        content="ie=edge"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        {{ config('app.name', 'PharmaInsight') }}
    </title>

    {{-- Google/Bunny Font --}}
   
   <title>{{ config('app.name', 'PharmaInsight') }}</title>



<link
    rel="icon"
    type="image/png"
    href="{{ asset('pharmainsight.png') }}?v=10"
>
   
   
   
    <link
        rel="preconnect"
        href="https://fonts.bunny.net"
    >

    <link
        href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap"
        rel="stylesheet"
    >

    {{-- Bootstrap Icons --}}
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>
        :root {
            --sidebar-width: 250px;
            --topbar-height: 70px;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
            padding: 0;
            background: #f8fafc;
        }

        body {
            font-family: 'Figtree', sans-serif;
            color: #0f172a;
        }

        [x-cloak] {
            display: none !important;
        }

        /*
        |--------------------------------------------------------------------------
        | Sidebar Position
        |--------------------------------------------------------------------------
        | Sidebar-এর design navigation.blade.php-এ থাকবে।
        | এখানে শুধু position এবং size থাকবে।
        */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            z-index: 1100;
        }

        /*
        |--------------------------------------------------------------------------
        | Topbar Position
        |--------------------------------------------------------------------------
        | Topbar-এর design topbar.blade.php-এ থাকবে।
        | এখানে শুধু position এবং size থাকবে।
        */

        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--topbar-height);
            z-index: 1000;
        }

        /*
        |--------------------------------------------------------------------------
        | Authenticated Application Area
        |--------------------------------------------------------------------------
        */

        .pharma-app-area {
            min-width: 0;
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            padding-top: var(--topbar-height);
            background: #f8fafc;
        }

        /*
        |--------------------------------------------------------------------------
        | Guest Area
        |--------------------------------------------------------------------------
        | Login, register এবং forgot-password page-এর জন্য।
        */

        .guest-app-area {
            width: 100%;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            background: #f8fafc;
        }

        /*
        |--------------------------------------------------------------------------
        | Authenticated Page Content
        |--------------------------------------------------------------------------
        */

        .pharma-page-content {
            width: 100%;
            min-width: 0;
            min-height: calc(100vh - var(--topbar-height));
            margin: 0;
            padding: 24px;
            background: #f8fafc;
        }

        /*
        |--------------------------------------------------------------------------
        | Guest Page Content
        |--------------------------------------------------------------------------
        */

        .guest-page-content {
            width: 100%;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            background: #f8fafc;
        }

        /*
        |--------------------------------------------------------------------------
        | Optional Breeze Header
        |--------------------------------------------------------------------------
        */

        .pharma-page-heading {
            width: 100%;
            margin: 0;
            padding: 20px 24px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }

        /*
        |--------------------------------------------------------------------------
        | Responsive Content Padding
        |--------------------------------------------------------------------------
        */

        @media (max-width: 991px) {
            .pharma-page-content {
                padding: 18px;
            }
        }
    </style>

    {{-- Laravel Vite Assets --}}
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="font-sans antialiased">

    {{-- Sidebar এবং Topbar শুধু login করার পর দেখাবে --}}
    @auth
        @include('layouts.sidebar')
        @include('layouts.topbar')
    @endauth

    {{-- Authenticated application --}}
    @auth
        <div class="pharma-app-area">

            {{-- Optional page heading --}}
            @isset($header)
                <header class="pharma-page-heading">
                    {{ $header }}
                </header>
            @endisset

            {{-- Main page content --}}
            <main class="pharma-page-content">
                {{ $slot }}
            </main>

        </div>
    @endauth

    {{-- Guest application --}}
    @guest
        <div class="guest-app-area">

            <main class="guest-page-content">
                {{ $slot }}
            </main>

        </div>
    @endguest

</body>

</html>