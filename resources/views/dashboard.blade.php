<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-[#111111]">
            Dashboard
        </h2>
    </x-slot>

    <div class="p-6 bg-[#FAF6EC] min-h-screen">

        <div class="max-w-6xl mx-auto space-y-6">

            <!-- Welcome Card -->
            <div class="bg-white rounded-2xl shadow p-6">
                <h3 class="text-lg font-semibold text-[#111111] mb-2">
                    Welcome back 👋
                </h3>
                <p class="text-[#555]">
                    Manage your babysitters and customers easily from here.
                </p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Customers -->
                <div class="bg-white rounded-2xl shadow p-6">
                    <p class="text-[#555] text-sm">Total Customers</p>
                    <h3 class="text-2xl font-semibold text-[#111111] mt-2">
                        {{ \App\Models\Customer::count() }}
                    </h3>
                </div>

                <!-- Quick Action -->
                <div class="bg-white rounded-2xl shadow p-6 flex flex-col justify-between">
                    <p class="text-[#555] text-sm">Quick Action</p>

                    <a href="{{ route('customers.create') }}"
                       class="mt-4 px-4 py-2 bg-[#111111] text-white rounded-lg text-center hover:opacity-80">
                        + Add Customer
                    </a>
                </div>

            </div>

            <!-- Recent Customers -->
            <div class="bg-white rounded-2xl shadow p-6">
                <h3 class="text-lg font-semibold text-[#111111] mb-4">
                    Recent Customers
                </h3>

                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-[#555] border-b">
                            <th class="py-2">Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach(\App\Models\Customer::latest()->take(5)->get() as $customer)
                        <tr class="border-b last:border-none">
                            <td class="py-3 text-[#111111] font-medium">
                                {{ $customer->name }}
                            </td>
                            <td class="text-[#555]">{{ $customer->email }}</td>
                            <td class="text-[#555]">{{ $customer->phone }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>