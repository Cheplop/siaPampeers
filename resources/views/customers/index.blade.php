<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-[#111111]">
            Customers
        </h2>
    </x-slot>

    <div class="p-6 bg-[#FAF6EC] min-h-screen">

        <div class="max-w-6xl mx-auto">

            <!-- Top Bar -->
            <div class="flex justify-between items-center mb-6">
                <p class="text-[#555]">Manage your customers easily</p>

                <a href="{{ route('customers.create') }}"
                   class="px-5 py-2 bg-[#111111] text-white rounded-lg hover:opacity-80">
                    + Add Customer
                </a>
            </div>

            <!-- Card Table -->
            <div class="bg-white rounded-2xl shadow p-6">

                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-[#555] border-b">
                            <th class="py-3">Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($customers as $customer)
                        <tr class="border-b last:border-none">
                            <td class="py-4 font-medium text-[#111111]">
                                {{ $customer->name }}
                            </td>

                            <td class="text-[#555]">
                                {{ $customer->email }}
                            </td>

                            <td class="text-[#555]">
                                {{ $customer->phone }}
                            </td>

                            <td class="text-right space-x-3">

                                <a href="{{ route('customers.edit', $customer->id) }}"
                                   class="text-blue-500 hover:underline">
                                    Edit
                                </a>

                                <form action="{{ route('customers.destroy', $customer->id) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="text-red-500 hover:underline"
                                            onclick="return confirm('Delete this customer?')">
                                        Delete
                                    </button>
                                </form>

                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>