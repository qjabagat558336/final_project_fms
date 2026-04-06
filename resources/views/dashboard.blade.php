<x-app-layout>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Welcome Section -->
            <div class="bg-white shadow-md rounded-lg p-6 mb-6 text-center">
                <h1 class="text-3xl font-bold mb-2">Welcome to Dashboard</h1>
                <p class="text-gray-700 mb-4">
                    This is the central hub of the Food Management System.
                </p>
            </div>

            <!-- Role-based content -->
            @if(Auth::user()->role === 'admin')
                <div class="bg-blue-500 text-white rounded-lg shadow-lg p-6 mb-6 text-center">
                    <h2 class="text-xl font-bold mb-2">Admin Panel</h2>
                    <p class="mb-4">You have full access to manage foods.</p>
                    
                </div>
            @elseif(Auth::user()->role === 'user')
                <div class="bg-green-500 text-white rounded-lg shadow-lg p-6 mb-6 text-center">
                    <h2 class="text-xl font-bold mb-2">User Panel</h2>
                    <p class="mb-4">You can browse available foods but cannot add or edit.</p>
                    <a href="{{ route('user.food') }}" 
                       class="bg-white text-green-600 px-4 py-2 rounded shadow hover:bg-gray-100">
                        View Foods
                    </a>
                </div>
            @else
                <div class="bg-gray-500 text-white rounded-lg shadow-lg p-6 mb-6 text-center">
                    <h2 class="text-xl font-bold mb-2">No Role Assigned</h2>
                    <p class="mb-4">Please contact the administrator to assign your role.</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
