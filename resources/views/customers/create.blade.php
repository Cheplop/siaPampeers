<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-[#111111]">
            Add Customer
        </h2>
    </x-slot>

    <div class="p-6 bg-[#FAF6EC] min-h-screen flex justify-center">

        <div class="w-full max-w-xl bg-white rounded-2xl shadow p-8">

            <form method="POST" action="{{ route('customers.store') }}" class="space-y-5">
                @csrf

                <input type="text" name="name" placeholder="Name"
                    class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-black">

                <input type="email" name="email" placeholder="Email"
                    class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-black">

                <input type="text" name="phone" placeholder="Phone"
                    class="w-full border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-black">

                <button class="w-full bg-[#111111] text-white py-3 rounded-lg hover:opacity-80">
                    Save Customer
                </button>
            </form>

        </div>
    </div>
</x-app-layout>