<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DrugController extends Controller
{
    public function index()
    {
        $drugs = \App\Models\Drug::with('category')->get();
        return view('drugs.index', compact('drugs'));
    }

    public function create()
    {
        if (request()->user()->role !== 'admin') {
            return redirect()->route('drugs.index')->with('error', 'Unauthorized action. Only admins can create drugs.');
        }
        $categories = \App\Models\DrugCategory::all();
        return view('drugs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return redirect()->route('drugs.index')->with('error', 'Unauthorized action. Only admins can create drugs.');
        }
        $request->validate([
            'name' => 'required',
            'drug_category_id' => 'required|exists:drug_categories,id',
            'price' => 'required|numeric',
            'stock_quantity' => 'required|integer',
        ]);
        \App\Models\Drug::create($request->all());
        return redirect()->route('drugs.index')->with('success', 'Drug added.');
    }

    public function edit(\App\Models\Drug $drug)
    {
        if (request()->user()->role !== 'admin') {
            return redirect()->route('drugs.index')->with('error', 'Unauthorized action. Only admins can edit drugs.');
        }
        $categories = \App\Models\DrugCategory::all();
        return view('drugs.edit', compact('drug', 'categories'));
    }

    public function update(Request $request, \App\Models\Drug $drug)
    {
        if ($request->user()->role !== 'admin') {
            return redirect()->route('drugs.index')->with('error', 'Unauthorized action. Only admins can edit drugs.');
        }
        $request->validate([
            'name' => 'required',
            'drug_category_id' => 'required|exists:drug_categories,id',
            'price' => 'required|numeric',
            'stock_quantity' => 'required|integer',
        ]);
        $drug->update($request->all());
        return redirect()->route('drugs.index')->with('success', 'Drug updated.');
    }

    public function destroy(\App\Models\Drug $drug)
    {
        if (request()->user()->role !== 'admin') {
            return redirect()->route('drugs.index')->with('error', 'Unauthorized action. Only admins can delete drugs.');
        }
        $drug->delete();
        return redirect()->route('drugs.index')->with('success', 'Drug removed.');
    }
}
