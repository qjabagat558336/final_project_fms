<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold mb-4">Edit Food</h2>
            <form action="{{ route('foods.update',$food->id) }}" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block">Name</label>
                    <input type="text" name="name" value="{{ $food->name }}" class="border rounded w-full p-2">
                </div>
                <div>
                    <label class="block">Category</label>
                    <input type="text" name="category" value="{{ $food->category }}" class="border rounded w-full p-2">
                </div>
                <div>
                    <label class="block">Quantity</label>
                    <input type="number" name="quantity" value="{{ $food->quantity }}" class="border rounded w-full p-2">
                </div>
                <div>
                    <label class="block">Price</label>
                    <input type="number" step="0.01" name="price" value="{{ $food->price }}" class="border rounded w-full p-2">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
            </form>
        </div>
    </div>
</x-app-layout>
