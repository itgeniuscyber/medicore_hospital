@extends('layouts.admin')

@section('content')
<div class="mb-6 flex items-center gap-4">
    <a href="{{ route('drugs.index') }}" class="w-10 h-10 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-teal-600 dark:hover:text-teal-400 transition-colors shadow-sm">
        <i class="fa-solid fa-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Edit Drug</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Update medicine details in the pharmacy inventory</p>
    </div>
</div>

<div class="bg-white dark:bg-gray-800 rounded-3xl p-6 md:p-8 shadow-sm border border-gray-100 dark:border-gray-700 max-w-4xl transition-colors">
    <form action="{{ route('drugs.update', $drug) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-8 pb-6 border-b border-gray-50 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                <i class="fa-solid fa-pills text-teal-500 dark:text-teal-400"></i> Drug Information
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Drug Name <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400 dark:text-gray-500">
                            <i class="fa-solid fa-capsules"></i>
                        </div>
                        <input type="text" name="name" value="{{ old('name', $drug->name) }}" class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-800 dark:text-white text-sm rounded-xl focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900/50 focus:border-teal-500 dark:focus:border-teal-500 block w-full pl-10 p-3 transition-colors outline-none" placeholder="e.g. Paracetamol 500mg" required>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Category <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400 dark:text-gray-500">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>
                        <select name="drug_category_id" class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-800 dark:text-white text-sm rounded-xl focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900/50 focus:border-teal-500 dark:focus:border-teal-500 block w-full pl-10 p-3 transition-colors outline-none appearance-none" required>
                            <option value="" disabled>Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('drug_category_id', $drug->drug_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400 dark:text-gray-500">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                <i class="fa-solid fa-boxes-stacked text-teal-500 dark:text-teal-400"></i> Pricing & Inventory
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Unit Price ($) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400 dark:text-gray-500">
                            <i class="fa-solid fa-dollar-sign"></i>
                        </div>
                        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $drug->price) }}" class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-800 dark:text-white text-sm rounded-xl focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900/50 focus:border-teal-500 dark:focus:border-teal-500 block w-full pl-10 p-3 transition-colors outline-none" placeholder="0.00" required>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Stock Quantity</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400 dark:text-gray-500">
                            <i class="fa-solid fa-cubes"></i>
                        </div>
                        <input type="number" min="0" name="stock_quantity" value="{{ old('stock_quantity', $drug->stock_quantity) }}" class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-800 dark:text-white text-sm rounded-xl focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900/50 focus:border-teal-500 dark:focus:border-teal-500 block w-full pl-10 p-3 transition-colors outline-none" placeholder="0">
                    </div>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                    <div class="relative">
                        <div class="absolute top-3 left-3 pointer-events-none text-gray-400 dark:text-gray-500">
                            <i class="fa-solid fa-align-left"></i>
                        </div>
                        <textarea name="description" rows="3" class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-800 dark:text-white text-sm rounded-xl focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900/50 focus:border-teal-500 dark:focus:border-teal-500 block w-full pl-10 p-3 transition-colors outline-none" placeholder="Enter dosage instructions, manufacturer, or other details...">{{ old('description', $drug->description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-100 dark:border-gray-700">
            <a href="{{ route('drugs.index') }}" class="text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-800 dark:hover:text-white transition-colors px-4 py-2">Cancel</a>
            <button type="submit" class="bg-teal-600 hover:bg-teal-700 dark:bg-teal-600 dark:hover:bg-teal-500 text-white px-6 py-2.5 rounded-xl font-medium text-sm shadow-md shadow-teal-200/50 dark:shadow-none transition-all flex items-center gap-2">
                <i class="fa-solid fa-check"></i> Update Drug
            </button>
        </div>
    </form>
</div>
@endsection