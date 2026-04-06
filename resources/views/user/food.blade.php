<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold mb-4">Food Records</h2>
            <table class="table-auto w-full mt-4 border">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Category</th>
                        <th class="px-4 py-2">Quantity</th>
                        <th class="px-4 py-2">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($foods as $food)
                    <tr>
                        <td class="border px-4 py-2">{{ $food->name }}</td>
                        <td class="border px-4 py-2">{{ $food->category }}</td>
                        <td class="border px-4 py-2">{{ $food->quantity }}</td>
                        <td class="border px-4 py-2">{{ $food->price }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
