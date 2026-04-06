<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold mb-4">Food Records</h2>
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('foods.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">Add Food</a>
            @endif
            <table class="table-auto w-full mt-4 border">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Category</th>
                        <th class="px-4 py-2">Quantity</th>
                        <th class="px-4 py-2">Price</th>
                        @if(Auth::user()->role === 'admin')
                            <th class="px-4 py-2">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($foods as $food)
                    <tr>
                        <td class="border px-4 py-2">{{ $food->name }}</td>
                        <td class="border px-4 py-2">{{ $food->category }}</td>
                        <td class="border px-4 py-2">{{ $food->quantity }}</td>
                        <td class="border px-4 py-2">{{ $food->price }}</td>
                        @if(Auth::user()->role === 'admin')
                        <td class="border px-4 py-2">
                            <a href="{{ route('foods.edit',$food->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                            <form action="{{ route('foods.destroy',$food->id) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button class="bg-red-600 text-white px-2 py-1 rounded">Delete</button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
