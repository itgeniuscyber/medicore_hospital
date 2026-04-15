<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DrugCategoryController extends Controller
{
    public function index()
    {
        $categories = \App\Models\DrugCategory::all();
        return view('drug_categories.index', compact('categories'));
    }

    public function create()
    {
        if (request()->user()->role !== 'admin') {
            return redirect()->route('drug_categories.index')->with('error', 'Unauthorized action. Only admins can create categories.');
        }
        return view('drug_categories.create');
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return redirect()->route('drug_categories.index')->with('error', 'Unauthorized action. Only admins can create categories.');
        }
        $request->validate(['name' => 'required']);
        \App\Models\DrugCategory::create($request->all());
        return redirect()->route('drug_categories.index')->with('success', 'Category added.');
    }

    public function edit(\App\Models\DrugCategory $drugCategory)
    {
        if (request()->user()->role !== 'admin') {
            return redirect()->route('drug_categories.index')->with('error', 'Unauthorized action. Only admins can edit categories.');
        }
        return view('drug_categories.edit', compact('drugCategory'));
    }

    public function update(Request $request, \App\Models\DrugCategory $drugCategory)
    {
        if ($request->user()->role !== 'admin') {
            return redirect()->route('drug_categories.index')->with('error', 'Unauthorized action. Only admins can edit categories.');
        }
        $request->validate([
            'name' => 'required',
        ]);
        $drugCategory->update($request->all());
        return redirect()->route('drug_categories.index')->with('success', 'Category updated.');
    }

    public function destroy(\App\Models\DrugCategory $drugCategory)
    {
        if (request()->user()->role !== 'admin') {
            return redirect()->route('drug_categories.index')->with('error', 'Unauthorized action. Only admins can delete categories.');
        }
        $drugCategory->delete();
        return redirect()->route('drug_categories.index')->with('success', 'Category removed.');
    }
}
