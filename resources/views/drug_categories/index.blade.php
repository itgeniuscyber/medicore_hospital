@extends('layouts.admin')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Drug Categories</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Organize and manage pharmacy categories</p>
    </div>
    @if(Auth::user()->isAdmin())
    <a href="{{ route('drug_categories.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2.5 rounded-xl font-medium text-sm shadow-md shadow-teal-200/50 dark:shadow-none transition-all flex items-center gap-2">
        <i class="fa-solid fa-folder-plus"></i> Add Category
    </a>
    @endif
</div>

<div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-colors">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50/80 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider font-semibold">
                <tr>
                    <th class="px-6 py-4">ID</th>
                    <th class="px-6 py-4">Category Name</th>
                    <th class="px-6 py-4">Description</th>
                    <th class="px-6 py-4">Created Date</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                @forelse($categories as $category)
                <tr class="hover:bg-teal-50/30 dark:hover:bg-gray-700/30 transition-colors group">
                    <td class="px-6 py-4">
                        <span class="text-sm font-bold text-gray-400 dark:text-gray-500">#{{ str_pad($category->id, 3, '0', STR_PAD_LEFT) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400 flex items-center justify-center font-bold text-sm border border-teal-100 dark:border-teal-800">
                                <i class="fa-solid fa-layer-group"></i>
                            </div>
                            <p class="font-bold text-gray-800 dark:text-gray-200">{{ $category->name }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400 truncate max-w-[300px]">{{ $category->description ?: 'No description provided' }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                        {{ $category->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if(Auth::user()->isAdmin())
                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('drug_categories.edit', $category) }}" class="w-8 h-8 rounded-full bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 hover:bg-teal-50 dark:hover:bg-gray-600 transition-colors flex items-center justify-center" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('drug_categories.destroy', $category) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this category?');">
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
                            <i class="fa-solid fa-folder-open"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-1">No Categories Found</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4 max-w-sm mx-auto">There are currently no drug categories set up. Create categories to better organize your pharmacy.</p>
                        <a href="{{ route('drug_categories.create') }}" class="inline-flex items-center gap-2 text-sm font-medium text-teal-600 dark:text-teal-400 hover:text-teal-800 dark:hover:text-teal-300 bg-teal-50 dark:bg-teal-900/30 hover:bg-teal-100 dark:hover:bg-teal-900/50 px-4 py-2 rounded-lg transition-colors">
                            <i class="fa-solid fa-plus"></i> Add Category Now
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection