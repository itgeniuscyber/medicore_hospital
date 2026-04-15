@extends('layouts.admin')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Patients Directory</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Manage and view all registered patients</p>
    </div>
    @if(Auth::user()->isAdmin())
    <a href="{{ route('patients.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2.5 rounded-xl font-medium text-sm shadow-md shadow-teal-200/50 dark:shadow-none transition-all flex items-center gap-2">
        <i class="fa-solid fa-user-plus"></i> Add New Patient
    </a>
    @endif
</div>

<div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-colors">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50/80 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider font-semibold">
                <tr>
                    <th class="px-6 py-4">Patient Profile</th>
                    <th class="px-6 py-4">Gender</th>
                    <th class="px-6 py-4">Contact Info</th>
                    <th class="px-6 py-4">Registered Date</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                @forelse($patients as $patient)
                <tr class="hover:bg-teal-50/30 dark:hover:bg-gray-700/30 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-teal-50 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400 flex items-center justify-center font-bold text-lg border border-teal-100 dark:border-teal-800">
                                {{ substr($patient->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-bold text-gray-800 dark:text-gray-200">{{ $patient->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">ID: #{{ str_pad($patient->id, 4, '0', STR_PAD_LEFT) }} • {{ \Carbon\Carbon::parse($patient->dob)->age }} yrs old</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-medium border
                            {{ $patient->gender == 'Male' ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 border-blue-100 dark:border-blue-800' : 
                              ($patient->gender == 'Female' ? 'bg-pink-50 dark:bg-pink-900/30 text-pink-700 dark:text-pink-400 border-pink-100 dark:border-pink-800' : 'bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300 border-gray-200 dark:border-gray-600') }}">
                            {{ $patient->gender }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col gap-1">
                            <p class="text-sm text-gray-700 dark:text-gray-300"><i class="fa-solid fa-phone text-gray-400 dark:text-gray-500 mr-2 w-4 text-center"></i>{{ $patient->phone ?: 'Not provided' }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate max-w-[200px]" title="{{ $patient->address }}"><i class="fa-solid fa-location-dot text-gray-400 dark:text-gray-500 mr-2 w-4 text-center"></i>{{ $patient->address ?: 'No address' }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                        {{ $patient->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if(Auth::user()->isAdmin())
                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('patients.edit', $patient) }}" class="w-8 h-8 rounded-full bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 hover:bg-teal-50 dark:hover:bg-gray-600 transition-colors flex items-center justify-center" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this patient?');">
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
                            <i class="fa-solid fa-hospital-user"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-1">No Patients Found</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4 max-w-sm mx-auto">There are currently no patients registered in the system. Click the button below to add your first patient.</p>
                        <a href="{{ route('patients.create') }}" class="inline-flex items-center gap-2 text-sm font-medium text-teal-600 dark:text-teal-400 hover:text-teal-800 dark:hover:text-teal-300 bg-teal-50 dark:bg-teal-900/30 hover:bg-teal-100 dark:hover:bg-teal-900/50 px-4 py-2 rounded-lg transition-colors">
                            <i class="fa-solid fa-plus"></i> Add Patient Now
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection