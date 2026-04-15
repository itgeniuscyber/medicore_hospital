@extends('layouts.admin')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">User Management</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Manage system access and assign roles to personnel</p>
    </div>
</div>

<div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-colors">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50/80 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider font-semibold">
                <tr>
                    <th class="px-6 py-4">User Details</th>
                    <th class="px-6 py-4">Current Role</th>
                    <th class="px-6 py-4">Registered</th>
                    <th class="px-6 py-4 text-right">Change Role</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                @forelse($users as $user)
                <tr class="hover:bg-teal-50/30 dark:hover:bg-gray-700/30 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-full bg-teal-50 dark:bg-teal-900/50 border border-teal-100 dark:border-teal-800 object-cover">
                            <div>
                                <p class="font-bold text-gray-800 dark:text-gray-200">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @if($user->role === 'admin')
                            <span class="px-3 py-1 rounded-full text-xs font-bold border bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 border-purple-200 dark:border-purple-800 flex items-center gap-1.5 w-fit">
                                <i class="fa-solid fa-shield-halved"></i> Admin
                            </span>
                        @elseif($user->role === 'doctor')
                            <span class="px-3 py-1 rounded-full text-xs font-bold border bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400 border-teal-200 dark:border-teal-800 flex items-center gap-1.5 w-fit">
                                <i class="fa-solid fa-user-doctor"></i> Doctor
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold border bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 border-gray-200 dark:border-gray-600 flex items-center gap-1.5 w-fit">
                                <i class="fa-solid fa-user"></i> Standard User
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                        {{ $user->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if($user->id !== auth()->id())
                        <form action="{{ route('users.updateRole', $user) }}" method="POST" class="flex items-center justify-end gap-2">
                            @csrf
                            @method('PUT')
                            <select name="role" class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-800 dark:text-white text-xs rounded-lg focus:ring-2 focus:ring-teal-100 dark:focus:ring-teal-900/50 focus:border-teal-500 dark:focus:border-teal-500 block py-2 px-3 transition-colors outline-none" required onchange="this.form.submit()">
                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="doctor" {{ $user->role === 'doctor' ? 'selected' : '' }}>Doctor</option>
                                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                            </select>
                        </form>
                        @else
                        <span class="text-xs text-gray-400 dark:text-gray-500 italic">Current User</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-16 text-center text-gray-500 dark:text-gray-400">
                        No users found in the system.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection