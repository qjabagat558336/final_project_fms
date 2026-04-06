<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold mb-4">Add Food</h2>
            <form action="{{ route('foods.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block">Name</label>
                    <input type="text" name="name" class="border rounded w-full p-2">
                </div>
                <div>
                    <label class="block">Category</label>
                    <input type="text" name="category" class="border rounded w-full p-2">
                </div>
                <div>
                    <label class="block">Quantity</label>
                    <input type="number" name="quantity" class="border rounded w-full p-2">
                </div>
                <div>
                    <label class="block">Price</label>
                    <input type="number" step="0.01" name="price" class="border rounded w-full p-2">
                </div>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Save</button>
            </form>
        </div>
    </div>
</x-app-layout>
