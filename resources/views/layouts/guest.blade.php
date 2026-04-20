<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pampeers</title>

    <!-- Fonts -->
    <link rel="icon" type="image/png" href="{{ asset('images/pampeerlogo.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#FAF6EC] text-[#111111]">

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">


        <!-- Auth Card -->
        <div class="w-full sm:max-w-md mt-6 px-6 py-6 shadow-[0_20px_60px_rgba(0,0,0,0.08)] border border-[#00000010] overflow-hidden sm:rounded-2xl">

            {{ $slot }}

        </div>
    </div>

</body>
</html>