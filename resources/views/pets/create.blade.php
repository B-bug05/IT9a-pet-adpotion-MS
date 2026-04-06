<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-orange-800 leading-tight">
            🐾 {{ __('Add New Pet Profile') }}
        </h2>
    </x-slot>

    {{-- min-h-screen ensures the orange background covers the whole page --}}
    <div class="py-12 bg-orange-50 min-h-screen flex items-center justify-center">
        {{-- max-w-3xl makes the form more narrow and professional-looking --}}
        <div class="w-full max-w-3xl px-6">
            
            <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border-t-8 border-orange-500">
                <form action="{{ route('pets.store') }}" method="POST" enctype="multipart/form-data" class="p-10 md:p-16">
                    @csrf

                    {{-- Section 1: Basic Details --}}
                    <div class="mb-12">
                        <div class="flex items-center mb-8 border-b-2 border-orange-100 pb-3">
                            <span class="text-3xl mr-3">📝</span>
                            <h3 class="text-xl font-black text-orange-700 uppercase tracking-widest">Basic Details</h3>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                            <div class="space-y-2">
                                <x-input-label for="name" :value="__('Pet Name')" class="text-sm font-bold text-gray-600 uppercase" />
                                <x-text-input id="name" name="name" type="text" class="w-full border-gray-200 focus:ring-orange-500" required placeholder="e.g. Max" />
                            </div>
                            <div class="space-y-2">
                                <x-input-label for="species" :value="__('Species')" class="text-sm font-bold text-gray-600 uppercase" />
                                <select name="species" class="w-full border-gray-200 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500">
                                    <option value="Dog">Dog</option>
                                    <option value="Cat">Cat</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <x-input-label for="breed" :value="__('Breed')" class="text-sm font-bold text-gray-600 uppercase" />
                                <x-text-input id="breed" name="breed" type="text" class="w-full border-gray-200" placeholder="e.g. Beagle" />
                            </div>
                            <div class="space-y-2">
                                <x-input-label for="age" :value="__('Age (Years)')" class="text-sm font-bold text-gray-600 uppercase" />
                                <x-text-input id="age" name="age" type="number" class="w-full border-gray-200" required />
                            </div>
                            <div class="space-y-2">
                                <x-input-label for="gender" :value="__('Gender')" class="text-sm font-bold text-gray-600 uppercase" />
                                <select name="gender" class="w-full border-gray-200 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500" required>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Section 2: Medical Records --}}
                    <div class="mb-12">
                        <div class="flex items-center mb-8 border-b-2 border-orange-100 pb-3">
                            <span class="text-3xl mr-3">🏥</span>
                            <h3 class="text-xl font-black text-orange-700 uppercase tracking-widest">Health Records</h3>
                        </div>
                        
                        <div class="space-y-8">
                            <div class="space-y-2">
                                <x-input-label for="health_issues" :value="__('Known Health Issues')" class="text-sm font-bold text-gray-600 uppercase" />
                                <textarea name="health_issues" rows="3" class="w-full border-gray-200 rounded-xl shadow-sm focus:border-orange-500" placeholder="Describe any allergies or conditions..."></textarea>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                                <div class="space-y-2">
                                    <x-input-label for="vaccines" :value="__('Vaccines Received')" class="text-sm font-bold text-gray-600 uppercase" />
                                    <x-text-input name="vaccines" type="text" class="w-full border-gray-200" placeholder="e.g. Anti-rabies" />
                                </div>
                                <div class="space-y-2">
                                    <x-input-label for="last_immunization_date" :value="__('Last Immunization')" class="text-sm font-bold text-gray-600 uppercase" />
                                    <x-text-input name="last_immunization_date" type="date" class="w-full border-gray-200" />
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section 3: Photo --}}
                    <div class="mb-12 p-8 bg-orange-50 rounded-2xl border-2 border-dashed border-orange-200 text-center">
                        <x-input-label for="image" :value="__('Upload Pet Photo')" class="text-lg font-bold text-orange-800 mb-4" />
                        <input type="file" name="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-orange-600 file:text-white hover:file:bg-orange-700 transition cursor-pointer" />
                    </div>

                    <div class="flex justify-center">
                        <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-black py-5 px-10 rounded-2xl shadow-xl transform transition hover:-translate-y-1 active:scale-95 text-xl uppercase tracking-widest">
                            Save Pet Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>