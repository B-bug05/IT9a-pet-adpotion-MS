<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-orange-800 leading-tight">
            {{ __('Edit Pet Profile: ') }} {{ $pet->name }}
        </h2>
    </x-slot>

    <div class="py-12 bg-orange-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8 border-t-8 border-orange-500">
                
                <form action="{{ route('pets.update', $pet->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') 

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <x-input-label for="name" value="Pet Name" />
                            <x-text-input name="name" value="{{ $pet->name }}" class="block mt-1 w-full border-orange-200" required />
                        </div>
                        <div>
                            <x-input-label for="gender" value="Gender" />
                            <select name="gender" class="block mt-1 w-full border-orange-200 rounded-md shadow-sm">
                                <option value="Male" {{ $pet->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ $pet->gender == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="status" value="Adoption Status" />
                            <select name="status" class="block mt-1 w-full border-orange-200 rounded-md shadow-sm">
                                <option value="available" {{ $pet->status == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="pending" {{ $pet->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="adopted" {{ $pet->status == 'adopted' ? 'selected' : '' }}>Adopted</option>
                                <option value="archived" {{ $pet->status == 'archived' ? 'selected' : '' }}>Archived (Staff Only)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Task 4: UI Design - Keep Health Info fields organized --}}
                    <div class="mb-6">
                        <x-input-label for="health_issues" value="Health Issues" />
                        <textarea name="health_issues" class="block mt-1 w-full border-orange-200 rounded-md shadow-sm">{{ $pet->health_issues }}</textarea>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-8 rounded-lg shadow-lg transition">
                            Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>