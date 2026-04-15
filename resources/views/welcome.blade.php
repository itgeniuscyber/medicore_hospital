@extends('layouts.admin')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Left Column (Welcome & Stats & Charts) -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Welcome Section -->
        <div class="mb-4">
            <!-- Greeting Outside Card -->
            <div class="mb-6 flex justify-between items-start relative z-20">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 font-medium mb-1">Hi {{ Auth::user()->name ?? 'Doctor' }}!</p>
                    <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Welcome Back!</h1>
                </div>
                <!-- Action Buttons Top Right (Optional matching the design) -->
                <div class="hidden md:flex gap-3">
                    <button class="w-10 h-10 rounded-full border border-gray-200 dark:border-gray-700 text-gray-400 dark:text-gray-500 flex items-center justify-center hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors"><i class="fa-solid fa-plus"></i></button>
                    <button class="w-10 h-10 rounded-full bg-teal-50 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400 flex items-center justify-center hover:bg-teal-100 dark:hover:bg-teal-900 transition-colors"><i class="fa-solid fa-search"></i></button>
                </div>
            </div>
            
            <!-- Teal Card (No overflow-hidden on main wrapper to allow image pop-out) -->
            <div class="relative bg-teal-500 dark:bg-teal-700 rounded-[2rem] p-6 md:p-8 flex items-center shadow-xl shadow-teal-500/30 dark:shadow-none mt-12 md:mt-16 h-64 transition-colors">
                
                <!-- Background Decoration (Clipped via inner inset div) -->
                <div class="absolute inset-0 overflow-hidden rounded-[2rem] pointer-events-none">
                    <div class="absolute top-0 right-0 w-[500px] h-[500px] border-[1px] border-white/20 rounded-full transform translate-x-1/3 -translate-y-1/4"></div>
                    <div class="absolute top-10 right-10 w-[600px] h-[600px] border-[1px] border-white/10 rounded-full transform translate-x-1/4 -translate-y-1/3"></div>
                </div>
                
                <!-- Card Content -->
                <div class="relative z-10 text-white max-w-sm mt-2">
                    <p class="text-white/80 text-xs font-bold uppercase tracking-wider mb-2">Reminder</p>
                    <h2 class="text-2xl md:text-3xl font-bold mb-6 leading-tight">Have You Had a<br>Routine Health Check<br>this Month?</h2>
                    
                    <div class="flex gap-3">
                        <a href="{{ route('patients.index') }}" class="bg-white dark:bg-gray-800 text-teal-600 dark:text-teal-400 px-6 py-2.5 rounded-xl font-bold text-sm shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">Check Now</a>
                        <a href="{{ route('drugs.index') }}" class="bg-transparent border border-white/50 text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-white/20 transition-all">View Report</a>
                    </div>
                </div>

                <!-- Stacked Doctor Image Popping Out -->
                <div class="hidden sm:block absolute bottom-0 right-4 lg:right-16 z-20 h-[145%] w-64 md:w-[340px] pointer-events-none">
                    <img src="{{ asset('images/doctor1.png') }}" alt="Doctor" class="h-full w-full object-contain object-bottom filter drop-shadow-[0_20px_20px_rgba(0,0,0,0.25)]">
                </div>
            </div>
        </div>

        <!-- Quick Stats Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <!-- Stat Card 1 -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all">
                <div class="w-10 h-10 rounded-full bg-teal-50 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400 flex items-center justify-center mb-4">
                    <i class="fa-solid fa-users"></i>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Total Patients</p>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['patients'] }}</h3>
            </div>
            <!-- Stat Card 2 -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all">
                <div class="w-10 h-10 rounded-full bg-indigo-50 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 flex items-center justify-center mb-4">
                    <i class="fa-solid fa-pills"></i>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Total Drugs</p>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['drugs'] }}</h3>
            </div>
            <!-- Stat Card 3 -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all">
                <div class="w-10 h-10 rounded-full bg-emerald-50 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mb-4">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Categories</p>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['categories'] }}</h3>
            </div>
            <!-- Stat Card 4 -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all">
                <div class="w-10 h-10 rounded-full {{ $stats['low_stock'] > 0 ? 'bg-red-50 dark:bg-red-900/50 text-red-600 dark:text-red-400' : 'bg-emerald-50 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400' }} flex items-center justify-center mb-4">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Low Stock</p>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['low_stock'] }}</h3>
            </div>
        </div>

        <!-- Advanced Charts Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Patient Demographics (Doughnut Chart) -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col transition-colors">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-lg text-gray-800 dark:text-white">Patient Demographics</h3>
                    <div class="w-8 h-8 rounded-full bg-pink-50 dark:bg-pink-900/50 text-pink-500 dark:text-pink-400 flex items-center justify-center">
                        <i class="fa-solid fa-venus-mars"></i>
                    </div>
                </div>
                <div class="flex-1 relative w-full flex items-center justify-center min-h-[220px]">
                    <canvas id="genderChart"></canvas>
                </div>
            </div>

            <!-- Patient Growth / Revenue Mock (Line Chart) -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col transition-colors">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-lg text-gray-800 dark:text-white">Hospital Revenue Trend</h3>
                    <span class="text-xs font-bold text-emerald-500 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/30 px-2 py-1 rounded-lg">+14.5%</span>
                </div>
                <div class="flex-1 relative w-full min-h-[220px]">
                    <canvas id="growthChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Full Width Bar Chart -->
        <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 mt-6 transition-colors">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-lg text-gray-800 dark:text-white">Drugs Distribution by Category</h3>
                <a href="{{ route('drug_categories.index') }}" class="text-sm text-teal-600 dark:text-teal-400 font-medium hover:underline">Manage Categories</a>
            </div>
            <div class="h-64 relative w-full">
                <canvas id="drugsChart"></canvas>
            </div>
        </div>

    </div>

    <!-- Right Column -->
    <div class="space-y-6">
        
        <!-- Quick Calendar/Checkup Mockup -->
        <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 transition-colors">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-lg text-gray-800 dark:text-white">Today's Schedule</h3>
                <div class="bg-teal-50 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400 text-xs font-bold px-2 py-1 rounded">
                    {{ date('M d, Y') }}
                </div>
            </div>
            <div class="space-y-4">
                <!-- Mock Appointment 1 -->
                <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors border border-transparent hover:border-gray-100 dark:hover:border-gray-700">
                    <div class="w-12 h-12 rounded-full bg-orange-100 dark:bg-orange-900/50 text-orange-600 dark:text-orange-400 flex items-center justify-center font-bold">
                        09:00
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 dark:text-gray-200 text-sm">General Checkup</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Room 302 • Dr. Mukasa Ibrahim</p>
                    </div>
                </div>
                <!-- Mock Appointment 2 -->
                <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors border border-transparent hover:border-gray-100 dark:hover:border-gray-700">
                    <div class="w-12 h-12 rounded-full bg-teal-100 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400 flex items-center justify-center font-bold">
                        11:30
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 dark:text-gray-200 text-sm">Dental Check</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Room 105 • Dr. Ssegujja Mark</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Patients -->
        <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 transition-colors">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-lg text-gray-800 dark:text-white">Recent Patients</h3>
                <a href="{{ route('patients.index') }}" class="text-sm text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors"><i class="fa-solid fa-arrow-right"></i></a>
            </div>
            
            <div class="space-y-4">
                @forelse($recent_patients as $patient)
                    <div class="flex items-center justify-between p-3 rounded-xl border border-gray-50 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 font-bold text-sm">
                                {{ substr($patient->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800 dark:text-gray-200">{{ $patient->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $patient->gender }} • {{ \Carbon\Carbon::parse($patient->dob)->age }} yrs</p>
                            </div>
                        </div>
                        <span class="text-xs font-medium text-gray-400">{{ $patient->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <div class="text-center py-6">
                        <div class="text-gray-300 dark:text-gray-600 mb-2"><i class="fa-solid fa-folder-open text-3xl"></i></div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">No patients added yet.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Low Stock Alerts -->
        <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 transition-colors">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center gap-2">
                    <h3 class="font-bold text-lg text-gray-800 dark:text-white">Low Stock Alerts</h3>
                    @if($stats['low_stock'] > 0)
                        <span class="bg-red-100 dark:bg-red-900/50 text-red-600 dark:text-red-400 text-xs font-bold px-2 py-0.5 rounded-full">{{ $stats['low_stock'] }}</span>
                    @endif
                </div>
                <a href="{{ route('drugs.index') }}" class="text-sm text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors"><i class="fa-solid fa-arrow-right"></i></a>
            </div>
            
            <div class="space-y-3">
                @forelse($low_stock_list as $drug)
                    <div class="flex items-center justify-between p-3 rounded-xl border {{ $drug->stock_quantity == 0 ? 'border-red-100 dark:border-red-900/30 bg-red-50/50 dark:bg-red-900/20' : 'border-orange-100 dark:border-orange-900/30 bg-orange-50/50 dark:bg-orange-900/20' }} transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full {{ $drug->stock_quantity == 0 ? 'bg-red-100 dark:bg-red-900/50 text-red-500' : 'bg-orange-100 dark:bg-orange-900/50 text-orange-500' }} flex items-center justify-center font-bold">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800 dark:text-gray-200">{{ $drug->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $drug->category->name ?? 'Pharmacy' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold {{ $drug->stock_quantity == 0 ? 'text-red-600 dark:text-red-400' : 'text-orange-600 dark:text-orange-400' }}">{{ $drug->stock_quantity }} Left</p>
                            <a href="{{ route('drugs.edit', $drug) }}" class="text-[10px] uppercase font-bold text-gray-400 hover:text-teal-600 dark:hover:text-teal-400">Restock</a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6">
                        <div class="text-emerald-300 dark:text-emerald-600 mb-2"><i class="fa-solid fa-circle-check text-3xl"></i></div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">All drugs are sufficiently stocked.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

<!-- Chart Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // ----------------------------------------------------
        // 1. DRUGS PER CATEGORY (BAR CHART)
        // ----------------------------------------------------
        const ctxDrugs = document.getElementById('drugsChart').getContext('2d');
        const categoriesData = JSON.parse('{!! json_encode($drugs_by_category) !!}');
        const labelsDrugs = categoriesData.map(c => c.name);
        const dataDrugs = categoriesData.map(c => c.drugs_count);

        let gradientDrugs = ctxDrugs.createLinearGradient(0, 0, 0, 400);
        gradientDrugs.addColorStop(0, 'rgba(59, 130, 246, 0.8)'); // blue-500
        gradientDrugs.addColorStop(1, 'rgba(59, 130, 246, 0.2)');

        new Chart(ctxDrugs, {
            type: 'bar',
            data: {
                labels: labelsDrugs.length > 0 ? labelsDrugs : ['No Data'],
                datasets: [{
                    label: 'Number of Drugs',
                    data: dataDrugs.length > 0 ? dataDrugs : [0],
                    backgroundColor: gradientDrugs,
                    borderRadius: 8,
                    barThickness: 24,
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1 } },
                    x: { grid: { display: false } }
                }
            }
        });

        // ----------------------------------------------------
        // 2. PATIENT DEMOGRAPHICS (DOUGHNUT CHART)
        // ----------------------------------------------------
        const ctxGender = document.getElementById('genderChart').getContext('2d');
        const genderStats = JSON.parse('{!! json_encode($gender_stats) !!}');
        
        const genderLabels = Object.keys(genderStats);
        const genderData = Object.values(genderStats);
        
        // Colors mapping based on gender
        const genderColors = genderLabels.map(label => {
            if(label === 'Male') return '#3b82f6'; // Blue
            if(label === 'Female') return '#ec4899'; // Pink
            return '#94a3b8'; // Gray for other
        });

        new Chart(ctxGender, {
            type: 'doughnut',
            data: {
                labels: genderLabels.length > 0 ? genderLabels : ['No Data'],
                datasets: [{
                    data: genderData.length > 0 ? genderData : [1],
                    backgroundColor: genderLabels.length > 0 ? genderColors : ['#e2e8f0'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true, boxWidth: 8 } }
                }
            }
        });

        // ----------------------------------------------------
        // 3. HOSPITAL REVENUE / PATIENT GROWTH MOCK (LINE CHART)
        // ----------------------------------------------------
        const ctxGrowth = document.getElementById('growthChart').getContext('2d');
        
        // Mock data for the last 6 months
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
        const revenueData = [12000, 19000, 15000, 22000, 20000, 28000];

        let gradientLine = ctxGrowth.createLinearGradient(0, 0, 0, 400);
        gradientLine.addColorStop(0, 'rgba(16, 185, 129, 0.4)'); // Emerald green
        gradientLine.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

        new Chart(ctxGrowth, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Revenue ($)',
                    data: revenueData,
                    borderColor: '#10b981',
                    backgroundColor: gradientLine,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4, // Smooth curves
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#10b981',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { display: false, beginAtZero: true }, // Hide Y axis for a clean look
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endsection