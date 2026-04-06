<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdoptionController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validation
        $request->validate([
            'pet_id' => 'required|exists:pets,id',
        ]);

        // 2. Save the application to a table
        // (If you don't have an Adoption model yet, we can use DB table directly)
        DB::table('adoption_applications')->insert([
            'user_id' => Auth::id(),
            'pet_id' => $request->pet_id,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Optional: Change the pet status to 'pending'
        $pet = Pet::find($request->pet_id);
        $pet->status = 'pending';
        $pet->save();

        return redirect()->back()->with('success', 'Application submitted successfully!');
    }
}