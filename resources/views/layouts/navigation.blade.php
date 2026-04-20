<nav class="bg-[#FAF6EC] border-b border-[#00000010]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center h-16">

            <!-- LEFT -->
            <div class="flex items-center gap-8">

                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <img src="{{ asset('images/pampeerlogo.png') }}" class="w-8 h-8">
                    <span class="font-semibold text-[#111111]">Pampeers</span>
                </a>

                <!-- Links -->
                <div class="hidden sm:flex items-center gap-6 text-sm">
                    <a href="{{ route('dashboard') }}" class="text-[#555] hover:text-[#111111]">
                        Dashboard
                    </a>

                    <a href="{{ route('customers.index') }}" class="text-[#555] hover:text-[#111111]">
                        Customers
                    </a>
                </div>
            </div>

            <!-- RIGHT -->
            <div class="flex items-center gap-4">

                @php
                    // 👇 JPG avatars
                    $avatars = ['avatar1.jpg', 'avatar2.jpg', 'avatar3.jpg'];

                    // 👇 Dynamic selection based on user ID
                    $avatar = $avatars[auth()->id() % count($avatars)];
                @endphp

                <!-- Avatar + Name -->
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/avatars/' . $avatar) }}"
                         class="w-10 h-10 rounded-full object-cover border border-[#00000020]"
                         alt="Avatar">

                    <span class="text-sm text-[#555]">
                        {{ Auth::user()->name }}
                    </span>
                </div>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="px-4 py-2 bg-[#111111] text-white rounded-lg hover:opacity-80 text-sm">
                        Logout
                    </button>
                </form>

            </div>

        </div>
    </div>
</nav>