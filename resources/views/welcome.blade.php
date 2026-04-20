<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Pampeers</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="icon" type="image/png" href="{{ asset('images/pampeerlogo.png') }}">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FAF6EC] text-[#111111] min-h-screen flex items-center justify-center p-6">

    <!-- MAIN CARD WRAPPER -->
    <main class="w-full max-w-5xl flex flex-col-reverse lg:flex-row
                 rounded-2xl overflow-hidden
                 border border-[#00000010]
                 shadow-[0_20px_60px_rgba(0,0,0,0.08)]
                 bg-white">

        <!-- LEFT CARD (TEXT) -->
        <section class="flex-1 p-8 lg:p-16 flex flex-col justify-center">

            <div class="inline-flex w-fit  rounded-full mb-4 items-center">
                <img src="{{ asset('images/pampeerlogo.png') }}" alt="Pampeers logo" class="w-20 h-20 mr-2">
            </div>

            <h1 class="text-3xl lg:text-4xl font-semibold leading-tight mb-3">
                Pampeers
            </h1>

            <p class="text-[#555] text-base leading-relaxed mb-6 max-w-md">
                Find trusted babysitters at ease. Book quickly, manage easily, and ensure your child’s safety with verified caregivers.
            </p>

            <!-- CTA -->
            <div class="flex gap-3 flex-wrap">
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="px-6 py-3 bg-[#111111] text-white rounded-lg hover:opacity-80 transition">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-6 py-3 bg-[#111111] text-white rounded-lg hover:opacity-80 transition">
                        Log In
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-6 py-3 border border-[#11111120] rounded-lg hover:bg-[#111111] hover:text-white transition">
                            Create Account
                        </a>
                    @endif
                @endauth
            </div>


        </section>

        <!-- RIGHT CARD (IMAGE) -->
        <section class="relative w-full lg:w-[450px] h-[320px] lg:h-[480px] overflow-hidden">

            <img src="{{ asset('images/bebe.jpg') }}"
                 class="w-full h-full object-cover object-center"
                 alt="Babysitter image">

            <!-- modern soft overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-black/5 to-transparent"></div>

        </section>

    </main>

</body>
</html>