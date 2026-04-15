@extends('layouts.admin')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Appointments</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Schedule and manage patient appointments</p>
    </div>
    @if(Auth::user()->role === 'admin' || Auth::user()->role === 'doctor')
    <a href="{{ route('appointments.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2.5 rounded-xl font-medium text-sm shadow-md shadow-teal-200/50 dark:shadow-none transition-all flex items-center gap-2">
        <i class="fa-solid fa-plus"></i> Schedule Appointment
    </a>
    @endif
</div>

<div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-colors">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50/80 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider font-semibold">
                <tr>
                    <th class="px-6 py-4">Patient</th>
                    <th class="px-6 py-4">Doctor</th>
                    <th class="px-6 py-4">Date & Time</th>
                    <th class="px-6 py-4">Reason</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                @forelse($appointments as $appointment)
                <tr class="hover:bg-teal-50/30 dark:hover:bg-gray-700/30 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-teal-50 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400 flex items-center justify-center font-bold text-sm border border-teal-100 dark:border-teal-800">
                                {{ substr($appointment->patient->name, 0, 1) }}
                            </div>
                            <p class="font-bold text-gray-800 dark:text-gray-200">{{ $appointment->patient->name }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                        {{ $appointment->doctor->name }}
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200">{{ $appointment->appointment_date->format('M d, Y') }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $appointment->appointment_date->format('h:i A') }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300 truncate max-w-[200px]">
                        {{ $appointment->reason }}
                    </td>
                    <td class="px-6 py-4">
                        @if($appointment->status === 'scheduled')
                            <span class="px-3 py-1 rounded-full text-xs font-bold border bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 border-blue-200 dark:border-blue-800">
                                Scheduled
                            </span>
                        @elseif($appointment->status === 'completed')
                            <span class="px-3 py-1 rounded-full text-xs font-bold border bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800">
                                Completed
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold border bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 border-red-200 dark:border-red-800">
                                Cancelled
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'doctor')
                        <form action="{{ route('appointments.updateStatus', $appointment) }}" method="POST" class="inline-block">
                            @csrf
                            @method('PUT')
                            <select name="status" onchange="this.form.submit()" class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-800 dark:text-white text-xs rounded-lg px-2 py-1 outline-none">
                                <option value="scheduled" {{ $appointment->status === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="completed" {{ $appointment->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $appointment->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center">
                        <div class="w-20 h-20 bg-gray-50 dark:bg-gray-700/50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300 dark:text-gray-500 text-3xl">
                            <i class="fa-solid fa-calendar-xmark"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-1">No Appointments Found</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4 max-w-sm mx-auto">There are no appointments scheduled at the moment.</p>
                        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'doctor')
                        <a href="{{ route('appointments.create') }}" class="inline-flex items-center gap-2 text-sm font-medium text-teal-600 dark:text-teal-400 hover:text-teal-800 dark:hover:text-teal-300 bg-teal-50 dark:bg-teal-900/30 hover:bg-teal-100 dark:hover:bg-teal-900/50 px-4 py-2 rounded-lg transition-colors">
                            <i class="fa-solid fa-plus"></i> Schedule Now
                        </a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection