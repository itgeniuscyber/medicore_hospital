<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management Dashboard</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9; 
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1; 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8; 
        }
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased overflow-hidden h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-[4px_0_24px_rgba(0,0,0,0.02)] flex-shrink-0 z-20 hidden md:flex flex-col h-full transition-all duration-300 border-r border-gray-50">
        <div class="h-20 flex items-center border-b border-gray-50 px-6">
            <a href="/" class="flex items-center gap-3">
                <img src="{{ asset('images/medicore_logo.png') }}" alt="MediCore Logo" class="h-10 w-auto object-contain">
                <span class="text-xl font-extrabold text-gray-800 tracking-tight">MediCore</span>
            </a>
        </div>

        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1.5 custom-scrollbar">
            <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Main Menu</p>
            
            <a href="/" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('/') ? 'bg-[#eff6ff] text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800 font-medium' }}">
                <i class="fa-solid fa-chart-pie w-5 text-center text-lg"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('patients.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('patients*') ? 'bg-[#eff6ff] text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800 font-medium' }}">
                <i class="fa-solid fa-users w-5 text-center text-lg"></i>
                <span>Patients</span>
            </a>

            <a href="{{ route('drug_categories.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('drug_categories*') ? 'bg-[#eff6ff] text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800 font-medium' }}">
                <i class="fa-solid fa-layer-group w-5 text-center text-lg"></i>
                <span>Categories</span>
            </a>

            <a href="{{ route('drugs.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('drugs*') ? 'bg-[#eff6ff] text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800 font-medium' }}">
                <i class="fa-solid fa-pills w-5 text-center text-lg"></i>
                <span>Pharmacy</span>
            </a>

            <div class="pt-4 pb-2">
                <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Management</p>
                
                <a href="{{ route('appointments.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('appointments*') ? 'bg-[#eff6ff] text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800 font-medium' }}">
                    <i class="fa-solid fa-calendar-check w-5 text-center text-lg"></i>
                    <span>Appointments</span>
                </a>

                <a href="{{ route('billing.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('billing*') ? 'bg-[#eff6ff] text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800 font-medium' }}">
                    <i class="fa-solid fa-file-invoice-dollar w-5 text-center text-lg"></i>
                    <span>Billing</span>
                </a>
                
                <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('settings*') ? 'bg-[#eff6ff] text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800 font-medium' }}">
                    <i class="fa-solid fa-gear w-5 text-center text-lg"></i>
                    <span>Settings</span>
                </a>
            </div>
        </nav>

        <div class="p-5">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-5 text-white shadow-lg shadow-blue-200 relative overflow-hidden">
                <div class="relative z-10">
                    <h4 class="font-bold text-sm mb-1">Database Manager</h4>
                    <p class="text-xs text-blue-100 mb-4 leading-tight opacity-90">For any assistance, please reach us out</p>
                    <button class="bg-white text-blue-600 text-xs font-bold py-2.5 px-4 rounded-xl shadow-sm w-full hover:bg-blue-50 transition-colors">Contact Us</button>
                </div>
                <i class="fa-solid fa-database absolute -bottom-4 -right-4 text-6xl text-white opacity-10"></i>
            </div>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-gray-50/50">
        
        <!-- Header -->
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-6 z-10">
            <!-- Mobile Menu Button -->
            <button class="md:hidden text-gray-500 hover:text-gray-800">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>

            <!-- Search -->
            <div class="hidden sm:flex items-center bg-gray-100 rounded-full px-4 py-2 w-96 focus-within:ring-2 focus-within:ring-blue-100 transition-all">
                <i class="fa-solid fa-search text-gray-400 mr-3"></i>
                <input type="text" placeholder="Search patients, drugs..." class="bg-transparent border-none outline-none text-sm w-full placeholder-gray-400 text-gray-700">
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-5">
                <button class="relative text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fa-solid fa-bell text-xl"></i>
                    <span class="absolute top-0 right-0 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                </button>
                
                <div class="flex items-center gap-3 pl-4 border-l border-gray-200">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-gray-800">Dr. Sserunjogi.M. Admin</p>
                        <p class="text-xs text-gray-500">Chief Medical Officer</p>
                    </div>
                    <img src="{{ asset('images/sseru.jpg') }}" alt="Profile" class="w-10 h-10 rounded-full object-cover shadow-sm border-2 border-white bg-blue-50">
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto p-6">
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded shadow-sm mb-6 flex items-center justify-between fade-in" role="alert">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.style.display='none'" class="text-green-500 hover:text-green-700">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            <div class="fade-in">
                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>