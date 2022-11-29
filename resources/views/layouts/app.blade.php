<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Unity IT Solutions') }}</title>

    <x-favicons />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <livewire:styles />
</head>

<body class="font-sans antialiased">

    {{ $slot }}

    <div class="fixed z-[9999] inset-0 bg-primary/10 grid place-items-center hidden" id="spinner">
        <x-loading class="w-20 h-20 text-red" />
    </div>

    <livewire:scripts />
</body>

</html>
