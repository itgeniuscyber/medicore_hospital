@extends('layouts.admin')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Pharmacy Inventory</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Manage drugs and stock levels</p>
    </div>
    @if(Auth::user()->isAdmin())
    <a href="{{ route('drugs.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2.5 rounded-xl font-medium text-sm shadow-md shadow-teal-200/50 dark:shadow-none transition-all flex items-center gap-2">
        <i class="fa-solid fa-plus"></i> Add New Drug
    </a>
    @endif
</div>

<div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-colors">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50/80 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider font-semibold">
                <tr>
                    <th class="px-6 py-4">Drug Name & Details</th>
                    <th class="px-6 py-4">Category</th>
                    <th class="px-6 py-4">Price</th>
                    <th class="px-6 py-4">Stock Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                @forelse($drugs as $drug)
                <tr class="hover:bg-teal-50/30 dark:hover:bg-gray-700/30 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400 flex items-center justify-center font-bold text-lg border border-teal-100 dark:border-teal-800">
                                <i class="fa-solid fa-pills text-sm"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800 dark:text-gray-200">{{ $drug->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 truncate max-w-[200px]">{{ $drug->description ?: 'No description' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300 font-medium">
                        {{ $drug->category->name ?? 'Uncategorized' }}
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-bold text-gray-800 dark:text-gray-200">${{ number_format($drug->price, 2) }}</p>
                    </td>
                    <td class="px-6 py-4">
                        @if($drug->stock_quantity <= 0)
                            <span class="px-3 py-1 rounded-full text-xs font-bold border bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 border-red-200 dark:border-red-800 flex items-center gap-1.5 w-fit">
                                <i class="fa-solid fa-circle-xmark"></i> Out of Stock
                            </span>
                        @elseif($drug->stock_quantity < 20)
                            <span class="px-3 py-1 rounded-full text-xs font-bold border bg-orange-50 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 border-orange-200 dark:border-orange-800 flex items-center gap-1.5 w-fit">
                                <i class="fa-solid fa-triangle-exclamation"></i> Low: {{ $drug->stock_quantity }}
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold border bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800 flex items-center gap-1.5 w-fit">
                                <i class="fa-solid fa-check"></i> Good: {{ $drug->stock_quantity }}
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if(Auth::user()->isAdmin())
                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('drugs.edit', $drug) }}" class="w-8 h-8 rounded-full bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 hover:bg-teal-50 dark:hover:bg-gray-600 transition-colors flex items-center justify-center" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('drugs.destroy', $drug) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this drug?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-full bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-gray-600 transition-colors flex items-center justify-center" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                        @else
                        <span class="text-xs text-gray-400 dark:text-gray-500">View Only</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-16 text-center">
                        <div class="w-20 h-20 bg-gray-50 dark:bg-gray-700/50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300 dark:text-gray-500 text-3xl">
                            <i class="fa-solid fa-capsules"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-1">No Drugs Found</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4 max-w-sm mx-auto">Your pharmacy inventory is currently empty. Add medicines to start tracking stock.</p>
                        <a href="{{ route('drugs.create') }}" class="inline-flex items-center gap-2 text-sm font-medium text-teal-600 dark:text-teal-400 hover:text-teal-800 dark:hover:text-teal-300 bg-teal-50 dark:bg-teal-900/30 hover:bg-teal-100 dark:hover:bg-teal-900/50 px-4 py-2 rounded-lg transition-colors">
                            <i class="fa-solid fa-plus"></i> Add Drug Now
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection