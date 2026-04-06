<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class PetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
    $pets = Pet::all();
    
    return view('pets.index', compact('pets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::user()->isAdopter()) {
            abort(403, 'Unauthorized action.');
        }
        return view('pets.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Task 1: Validation (FIXED: Added the array inside the parentheses)
        // This provides the 1 argument Laravel is looking for.
        $request->validate();

        // 1. Capture all form input as an array
        $data = $request->all();

        // 2. Handle the image (Task 4 UI Requirement)
        if ($request->hasFile('image')) {
            // FIXED: Added brackets so it stays an array
            // Previously you had $data = ... which turned the whole list into a single string.
            $data = $request->file('image')->store('pets', 'public');
        }

        // 3. Save to Database (Task 1: Create)
        \App\Models\Pet::create($data);

        return redirect()->route('pets.index')->with('success', 'Pet added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pet $pet)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pet $pet)
    {
         if (Auth::user()->role === 'adopter') {
        abort(403, 'Adopters cannot edit pet profiles.');
    }
    
    return view('pets.edit', compact('pet'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pet $pet)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // FIXED: Added so it stays as an array
            $data = $request->file('image')->store('pets', 'public');
        }

        $pet->update($data);

        return redirect()->route('pets.index')->with('success', 'Pet updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pet $pet)
    {
        if (Auth::user()->isStaff() || Auth::user()->isAdopter()) {
        return redirect()->back()->with('error', 'Unauthorized to delete.');
        }

        $pet->delete();
        return redirect()->route('pets.index');
    }
}
