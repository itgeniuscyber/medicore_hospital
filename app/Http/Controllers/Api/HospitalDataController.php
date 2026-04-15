<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Drug;
use App\Models\DrugCategory;
use Illuminate\Support\Facades\Gate;

class HospitalDataController extends Controller
{
    /**
     * Get all patients.
     */
    public function patients()
    {
        Gate::authorize('view-data'); // Ensure only admins or doctors can GET this data
        return response()->json(Patient::latest()->get());
    }

    /**
     * Create a new patient via API.
     */
    public function storePatient(Request $request)
    {
        Gate::authorize('manage-data'); // Ensure ONLY admins can create data

        // 1. Validate the incoming JSON data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|string|in:Male,Female,Other',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        // 2. Create the patient in the database
        $patient = Patient::create($validatedData);

        // 3. Return the newly created patient with a 201 (Created) status code
        return response()->json([
            'message' => 'Patient successfully created!',
            'data' => $patient
        ], 201);
    }

    /**
     * Update (edit) a patient via API.
     */
    public function updatePatient(Request $request, $id)
    {
        Gate::authorize('manage-data'); // Ensure ONLY admins can edit data

        // 1. Find the patient or return 404
        $patient = Patient::find($id);

        if (!$patient) {
            return response()->json([
                'message' => 'Patient not found.',
            ], 404);
        }

        // 2. Validate the incoming data
        $validatedData = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'dob' => 'sometimes|required|date',
            'gender' => 'sometimes|required|string|in:Male,Female,Other',
            'phone' => 'sometimes|required|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        // 3. Update the patient record
        $patient->update($validatedData);

        // 4. Return success response
        return response()->json([
            'message' => 'Patient successfully updated!',
            'data' => $patient
        ]);
    }

    /**
     * Delete a patient via API.
     */
    public function destroyPatient($id)
    {
        Gate::authorize('manage-data'); // Ensure ONLY admins can delete data

        // Find the patient or return a 404 Not Found error
        $patient = Patient::find($id);

        if (!$patient) {
            return response()->json([
                'message' => 'Patient not found.',
            ], 404);
        }

        // Delete the patient record
        $patient->delete();

        // Return a success message
        return response()->json([
            'message' => 'Patient record deleted successfully.'
        ]);
    }

    /**
     * Get all drugs with categories.
     */
    public function drugs()
    {
        Gate::authorize('view-data');
        // Includes the category relation for richer data
        return response()->json(Drug::with('category')->latest()->get());
    }

    /**
     * Get all categories with drug counts.
     */
    public function categories()
    {
        Gate::authorize('view-data');
        // Includes the count of drugs in each category
        return response()->json(DrugCategory::withCount('drugs')->get());
    }
}
