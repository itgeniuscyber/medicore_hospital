@extends('layouts.admin')

@section('content')
<div class="flex flex-col items-center justify-center h-[70vh] text-center">
    <div class="w-24 h-24 bg-blue-50 rounded-[2rem] flex items-center justify-center text-blue-500 text-4xl mb-6 shadow-inner border border-blue-100">
        <i class="fa-solid fa-person-digging"></i>
    </div>
    <h1 class="text-3xl font-bold text-gray-800 mb-3">{{ $title }} Module</h1>
    <p class="text-gray-500 max-w-md mb-8">This module is currently under construction. It will be available in a future update to the hospital management system.</p>
    <a href="/" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-medium shadow-md shadow-blue-200 transition-all flex items-center gap-2">
        <i class="fa-solid fa-arrow-left"></i> Return to Dashboard
    </a>
</div>
@endsection