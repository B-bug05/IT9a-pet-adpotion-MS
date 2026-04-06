<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::all();
    
        // Get the IDs of pets this user has already applied for
        $userApplications = [];
        if (auth()->check()) {
            $userApplications = \DB::table('adoption_applications')
                ->where('user_id', auth()->id())
                ->pluck('status', 'pet_id') // This gets [pet_id => status]
                ->toArray();
        }
        
        return view('pets.index', compact('pets', 'userApplications'));
    }

    public function create()
    {
        if (Auth::user()->isAdopter()) {
            abort(403, 'Unauthorized action.');
        }
        return view('pets.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string',
            'breed' => 'nullable|string',
            'age' => 'required|integer',
            'gender' => 'required|string',
            'health_issues' => 'nullable|string',
            'vaccines' => 'nullable|string',
            'last_immunization_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // FIXED: Only assign to the image key
            $data['image'] = $request->file('image')->store('pets', 'public');
        }

        Pet::create($data);

        return redirect()->route('pets.index')->with('success', 'Pet added successfully!');
    }

    public function edit(Pet $pet)
    {
        if (Auth::user()->role === 'adopter') {
            abort(403, 'Adopters cannot edit pet profiles.');
        }
        return view('pets.edit', compact('pet'));
    }

    public function update(Request $request, Pet $pet)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string',
            'breed' => 'nullable|string',
            'age' => 'required|integer',
            'gender' => 'required|string',
            'status' => 'required|string',
            'health_issues' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
    // Make sure it has ['image'] so it doesn't overwrite your whole $data array
    $data['image'] = $request->file('image')->store('pets', 'public');
}

        $pet->update($data);

        return redirect()->route('pets.index')->with('success', 'Pet updated successfully!');
    }

    public function destroy(Pet $pet)
    {
        if (Auth::user()->isStaff() || Auth::user()->isAdopter()) {
            return redirect()->back()->with('error', 'Unauthorized to delete.');
        }

        $pet->delete();
        return redirect()->route('pets.index');
    }
}