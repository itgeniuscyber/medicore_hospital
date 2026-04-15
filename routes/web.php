<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DrugCategoryController;
use App\Http\Controllers\DrugController;

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/', function () {
        $stats = [
            'patients' => \App\Models\Patient::count(),
            'categories' => \App\Models\DrugCategory::count(),
            'drugs' => \App\Models\Drug::count(),
            'low_stock' => \App\Models\Drug::where('stock_quantity', '<', 10)->count(),
        ];
        $recent_patients = \App\Models\Patient::latest()->take(5)->get();
        $drugs_by_category = \App\Models\DrugCategory::withCount('drugs')->get();
        $gender_stats = \App\Models\Patient::selectRaw('gender, count(*) as count')->groupBy('gender')->pluck('count', 'gender')->toArray();
        $low_stock_list = \App\Models\Drug::where('stock_quantity', '<', 20)->with('category')->take(4)->get();

        return view('welcome', compact('stats', 'recent_patients', 'drugs_by_category', 'gender_stats', 'low_stock_list'));
    })->name('dashboard');

    Route::resource('patients', PatientController::class);
    Route::resource('drug_categories', DrugCategoryController::class);
    Route::resource('drugs', DrugController::class);

    // User Management
    Route::get('/users', [\App\Http\Controllers\UserController::class, 'webIndex'])->name('users.index');
    Route::put('/users/{user}/role', [\App\Http\Controllers\UserController::class, 'updateRole'])->name('users.updateRole');

    // Appointments
    Route::get('/appointments', [\App\Http\Controllers\AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [\App\Http\Controllers\AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [\App\Http\Controllers\AppointmentController::class, 'store'])->name('appointments.store');
    Route::put('/appointments/{appointment}/status', [\App\Http\Controllers\AppointmentController::class, 'updateStatus'])->name('appointments.updateStatus');

    // not to forget bro - Future Modules Placeholders
    Route::get('/billing', function () {
        return view('coming-soon', ['title' => 'Billing & Invoices']);
    })->name('billing.index');

    Route::get('/settings', function () {
        return view('coming-soon', ['title' => 'System Settings']);
    })->name('settings.index');
});
