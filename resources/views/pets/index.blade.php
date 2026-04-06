<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-orange-800 leading-tight">
                🐾 {{ __('Pet Adoption Gallery') }}
            </h2>
            {{-- Task 3: RBAC - Button only for Staff/Admin --}}
            @if(!Auth::user()->isAdopter())
                <a href="{{ route('pets.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded-lg shadow-md transition text-sm">
                    + Add New Pet
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12 bg-orange-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Task 4: UI Design - Card Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($pets as $pet)
                    <div class="bg-white overflow-hidden shadow-lg rounded-xl border-t-8 border-orange-500 transform hover:scale-105 transition duration-300">
                        
                        {{-- Pet Image (Task 4) --}}
                        <img src="{{ $pet->image ? asset('storage/' . $pet->image) : 'https://placeholder.com' }}" 
                             alt="{{ $pet->name }}" class="w-full h-56 object-cover">

                        <div class="p-6">
                            <div class="flex justify-between items-center mb-3">
                                <h3 class="text-2xl font-bold text-gray-800">{{ $pet->name }}</h3>
                                <span class="px-3 py-1 bg-orange-100 text-orange-700 text-xs font-bold rounded-full uppercase">
                                    {{ $pet->status }}
                                </span>
                            </div>

                            <p class="text-gray-600 text-sm mb-4">
                                <strong>Breed:</strong> {{ $pet->breed }} | <strong>Age:</strong> {{ $pet->age }} yrs
                            </p>

                            {{-- Medical Info (Task 1 & 4) --}}
                            <div class="bg-gray-50 p-3 rounded-lg mb-6 border border-gray-100 text-xs">
                                <p><strong>Health:</strong> {{ $pet->health_issues ?? 'Healthy' }}</p>
                                <p><strong>Vaccines:</strong> {{ $pet->vaccines ?? 'None' }}</p>
                            </div>

                            {{-- Task 3: RBAC Buttons --}}
                            <div class="flex flex-col space-y-2">
                                @if(Auth::user()->isAdopter())
                                    <button class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg shadow">
                                        Apply for Adoption
                                    </button>
                                @else
                                    <div class="flex space-x-2">
                                        <a href="{{ route('pets.edit', $pet->id) }}" class="flex-1 text-center bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-lg text-sm font-bold shadow">
                                            Edit
                                        </a>

                                        {{-- Task 3: Only Admin/Manager can Delete --}}
                                        @if(Auth::user()->isAdmin() || Auth::user()->isManager())
                                            <form action="{{ route('pets.destroy', $pet->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Delete this pet?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg text-sm font-bold shadow">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-10">
                        <p class="text-gray-500 italic">No pets found. Click "Add New Pet" to get started!</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>