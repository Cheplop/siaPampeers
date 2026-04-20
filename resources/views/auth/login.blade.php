<x-guest-layout>
    <div class="min-h-250 flex items-center justify-center bg-[#FAF6EC] px-6">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-[0_20px_60px_rgba(0,0,0,0.08)] p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <img src="{{ asset('images/pampeerlogo.png') }}" class="w-16 h-16 mx-auto mb-3" alt="Logo">

                <h1 class="text-2xl font-semibold text-[#111111]">
                    Welcome Back
                </h1>

                <p class="text-sm text-[#555] mt-1">
                    Sign in to continue to Pampeers
                </p>
            </div>

            <x-auth-session-status class="mb-4 text-sm text-[#000000]" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div class="space-y-1">
                    <x-input-label for="email" :value="__('Email Address')" class="text-[#000000]" />

                    <x-text-input
                        id="email"
                        class="block w-full rounded-lg border border-[#00000020] bg-transparent
                        focus:border-[#111111] focus:ring-0"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus
                        autocomplete="username"
                    />

                    <x-input-error :messages="$errors->get('email')" class="text-sm text-[#555]" />
                </div>

                <!-- Password -->
                <div class="space-y-1">
                    <x-input-label for="password" :value="__('Password')" class="text-[#000000]" />

                    <x-text-input
                        id="password"
                        class="block w-full rounded-lg border border-[#00000020] bg-transparent
                        focus:border-[#111111] focus:ring-0"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                    />

                    <x-input-error :messages="$errors->get('password')" class="text-sm text-[#555]" />
                </div>

                <!-- Remember + Forgot -->
                <div class="flex items-center justify-between text-sm pt-1">
                    <label class="inline-flex items-center">
                        <input
                            type="checkbox"
                            class="rounded border-[#00000030] text-[#111111] focus:ring-0"
                            name="remember"
                        >
                        <span class="ml-2 text-[#555]">
                            Remember me
                        </span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-[#111111] hover:opacity-70 transition"
                           href="{{ route('password.request') }}">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <!-- Button -->
                <button type="submit"
                        class="w-full py-3 bg-[#111111] text-white rounded-lg hover:opacity-80 transition mt-2">
                    Log in
                </button>

            </form>
        </div>
    </div>
</x-guest-layout>