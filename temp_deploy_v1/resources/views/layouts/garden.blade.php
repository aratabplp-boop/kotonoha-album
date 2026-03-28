<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'コトノハ・ガーデン')</title>
    <!-- Google Fonts: Kiwi Maru -->
    <link href="https://fonts.googleapis.com/css2?family=Kiwi+Maru&display=swap" rel="stylesheet">
    <!-- Tailwindを使わず、完全自作のstyle.cssを適用 -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="garden-viewport">
    <div class="garden-container">
        
        @auth
            @include('includes.header')
        @endauth

        <div class="garden-content-area" style="flex: 1; overflow-y: auto; -webkit-overflow-scrolling: touch;">
            @yield('content')
            {{ $slot ?? '' }}
        </div>

        @auth
            @include('includes.footer')
        @endauth

    </div>
</div>

<script src="{{ asset('js/main.js') }}"></script>
@stack('scripts')
</body>
</html>
