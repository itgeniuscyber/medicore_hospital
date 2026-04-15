<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $patients = \App\Models\Patient::all();
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        if (request()->user()->role !== 'admin') {
            return redirect()->route('patients.index')->with('error', 'Unauthorized action. Only admins can create patients.');
        }
        return view('patients.create');
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return redirect()->route('patients.index')->with('error', 'Unauthorized action. Only admins can create patients.');
        }
        $request->validate([
            'name' => 'required',
            'dob' => 'required|date',
            'gender' => 'required',
        ]);
        \App\Models\Patient::create($request->all());
        return redirect()->route('patients.index')->with('success', 'Patient added.');
    }

    public function edit(\App\Models\Patient $patient)
    {
        if (request()->user()->role !== 'admin') {
            return redirect()->route('patients.index')->with('error', 'Unauthorized action. Only admins can edit patients.');
        }
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, \App\Models\Patient $patient)
    {
        if ($request->user()->role !== 'admin') {
            return redirect()->route('patients.index')->with('error', 'Unauthorized action. Only admins can edit patients.');
        }
        $request->validate([
            'name' => 'required',
            'dob' => 'required|date',
            'gender' => 'required',
        ]);
        $patient->update($request->all());
        return redirect()->route('patients.index')->with('success', 'Patient updated.');
    }

    public function destroy(\App\Models\Patient $patient)
    {
        if (request()->user()->role !== 'admin') {
            return redirect()->route('patients.index')->with('error', 'Unauthorized action. Only admins can delete patients.');
        }
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient removed.');
    }
}
