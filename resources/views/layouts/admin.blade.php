<!DOCTYPE html>
<html lang="en" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management Dashboard</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        teal: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                        }
                    }
                }
            }
        }
    </script>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: transparent; 
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1; 
            border-radius: 4px;
        }
        .dark ::-webkit-scrollbar-thumb {
            background: #475569; 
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
<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200 font-sans antialiased overflow-hidden h-screen flex transition-colors duration-200">

    <!-- Sidebar -->
    <aside class="w-64 bg-white dark:bg-gray-800 shadow-[4px_0_24px_rgba(0,0,0,0.02)] dark:shadow-[4px_0_24px_rgba(0,0,0,0.2)] flex-shrink-0 z-20 hidden md:flex flex-col h-full transition-all duration-300 border-r border-gray-50 dark:border-gray-700">
        <div class="h-20 flex items-center border-b border-gray-50 dark:border-gray-700 px-6">
            <a href="/" class="flex items-center gap-3">
                <div class="bg-teal-50 dark:bg-teal-900/50 p-2 rounded-xl">
                    <img src="{{ asset('images/medicore_logo.png') }}" alt="MediCore Logo" class="h-8 w-auto object-contain">
                </div>
                <span class="text-xl font-extrabold text-gray-800 dark:text-white tracking-tight">MediCore</span>
            </a>
        </div>

        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1.5 custom-scrollbar">
            <p class="px-4 text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-3">Main Menu</p>
            
            <a href="/" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('/') ? 'bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400 font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-800 dark:hover:text-gray-200 font-medium' }}">
                <i class="fa-solid fa-chart-pie w-5 text-center text-lg"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('patients.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('patients*') ? 'bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400 font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-800 dark:hover:text-gray-200 font-medium' }}">
                <i class="fa-solid fa-users w-5 text-center text-lg"></i>
                <span>Patients</span>
            </a>

            <a href="{{ route('drug_categories.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('drug_categories*') ? 'bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400 font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-800 dark:hover:text-gray-200 font-medium' }}">
                <i class="fa-solid fa-layer-group w-5 text-center text-lg"></i>
                <span>Categories</span>
            </a>

            <a href="{{ route('drugs.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('drugs*') ? 'bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400 font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-800 dark:hover:text-gray-200 font-medium' }}">
                <i class="fa-solid fa-pills w-5 text-center text-lg"></i>
                <span>Pharmacy</span>
            </a>

            <div class="pt-4 pb-2">
                <p class="px-4 text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-3">Management</p>
                
                @if(Auth::user()->isAdmin())
                <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('users*') ? 'bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400 font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-800 dark:hover:text-gray-200 font-medium' }}">
                    <i class="fa-solid fa-users-gear w-5 text-center text-lg"></i>
                    <span>System Users</span>
                </a>
                @endif

                <a href="{{ route('appointments.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('appointments*') ? 'bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400 font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-800 dark:hover:text-gray-200 font-medium' }}">
                    <i class="fa-solid fa-calendar-check w-5 text-center text-lg"></i>
                    <span>Appointments</span>
                </a>

                <a href="{{ route('billing.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('billing*') ? 'bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400 font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-800 dark:hover:text-gray-200 font-medium' }}">
                    <i class="fa-solid fa-file-invoice-dollar w-5 text-center text-lg"></i>
                    <span>Billing</span>
                </a>
                
                <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('settings*') ? 'bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400 font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-800 dark:hover:text-gray-200 font-medium' }}">
                    <i class="fa-solid fa-gear w-5 text-center text-lg"></i>
                    <span>Settings</span>
                </a>
            </div>
        </nav>

        <div class="p-5">
            <div class="bg-gradient-to-br from-teal-500 to-teal-600 dark:from-teal-600 dark:to-teal-800 rounded-2xl p-5 text-white shadow-lg shadow-teal-200/50 dark:shadow-none relative overflow-hidden">
                <div class="relative z-10">
                    <h4 class="font-bold text-sm mb-1">Database Manager</h4>
                    <p class="text-xs text-teal-100 mb-4 leading-tight opacity-90">For any assistance, please reach us out</p>
                    <button class="bg-white dark:bg-gray-800 text-teal-600 dark:text-teal-400 text-xs font-bold py-2.5 px-4 rounded-xl shadow-sm w-full hover:bg-teal-50 dark:hover:bg-gray-700 transition-colors">Contact Us</button>
                </div>
                <i class="fa-solid fa-database absolute -bottom-4 -right-4 text-6xl text-white opacity-10"></i>
            </div>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-gray-50/50 dark:bg-gray-900 transition-colors duration-200">
        
        <!-- Header -->
        <header class="h-20 bg-white/80 dark:bg-gray-800/80 backdrop-blur-md border-b border-gray-100 dark:border-gray-700 flex items-center justify-between px-6 z-10 transition-colors duration-200">
            <!-- Mobile Menu Button -->
            <button class="md:hidden text-gray-500 dark:text-gray-400 hover:text-gray-800 dark:hover:text-white">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>

            <!-- Search -->
            <div class="hidden sm:flex items-center bg-gray-100 dark:bg-gray-700 rounded-full px-4 py-2 w-96 focus-within:ring-2 focus-within:ring-teal-100 dark:focus-within:ring-teal-900/50 transition-all">
                <i class="fa-solid fa-search text-gray-400 dark:text-gray-400 mr-3"></i>
                <input type="text" placeholder="Search patients, drugs..." class="bg-transparent border-none outline-none text-sm w-full placeholder-gray-400 dark:text-gray-200">
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-5">
                
                <!-- Dark Mode Toggle -->
                <button @click="darkMode = !darkMode" class="relative text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">
                    <i class="fa-solid fa-moon text-xl" x-show="!darkMode"></i>
                    <i class="fa-solid fa-sun text-xl" x-show="darkMode" style="display: none;"></i>
                </button>

                <button class="relative text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">
                    <i class="fa-solid fa-bell text-xl"></i>
                    <span class="absolute top-0 right-0 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white dark:border-gray-800"></span>
                </button>
                
                <div class="flex items-center gap-3 pl-4 border-l border-gray-200 dark:border-gray-700 relative" x-data="{ open: false }">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-gray-800 dark:text-white">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->email ?? 'admin@medicore.com' }}</p>
                    </div>
                    <button @click="open = !open" class="flex items-center focus:outline-none">
                        <img src="{{ Auth::user() && Auth::user()->profile_photo_url ? Auth::user()->profile_photo_url : asset('images/sseru.jpg') }}" alt="Profile" class="w-10 h-10 rounded-full object-cover shadow-sm border-2 border-white dark:border-gray-700 bg-teal-50 dark:bg-gray-700">
                    </button>
                    <!-- Dropdown menu -->
                    <div x-show="open" x-transition @click.away="open = false" class="absolute right-0 top-full mt-2 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-xl dark:shadow-2xl py-2 z-50 border border-gray-100 dark:border-gray-700" style="display: none;">
                        <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50"><i class="fa-solid fa-user mr-2 text-gray-400 dark:text-gray-500"></i> Profile</a>
                        @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                            <a href="{{ route('api-tokens.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50"><i class="fa-solid fa-key mr-2 text-gray-400 dark:text-gray-500"></i> API Tokens</a>
                        @endif
                        <div class="border-t border-gray-100 dark:border-gray-700 my-1"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20"><i class="fa-solid fa-right-from-bracket mr-2 text-red-400 dark:text-red-500"></i> Log Out</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto p-6 relative">
            
            <!-- Toast Notification Container -->
            <div class="fixed top-6 right-6 z-50 flex flex-col gap-3 pointer-events-none">
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-x-8"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-x-0"
                         x-transition:leave-end="opacity-0 translate-x-8"
                         class="pointer-events-auto bg-white dark:bg-gray-800 border-l-4 border-teal-500 shadow-xl rounded-xl p-4 pr-10 flex items-start gap-3 relative min-w-[300px]">
                        <div class="bg-teal-100 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400 rounded-full w-8 h-8 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 dark:text-white text-sm">Success</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-0.5">{{ session('success') }}</p>
                        </div>
                        <button @click="show = false" class="absolute top-4 right-4 text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-x-8"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-x-0"
                         x-transition:leave-end="opacity-0 translate-x-8"
                         class="pointer-events-auto bg-white dark:bg-gray-800 border-l-4 border-red-500 shadow-xl rounded-xl p-4 pr-10 flex items-start gap-3 relative min-w-[300px]">
                        <div class="bg-red-100 dark:bg-red-900/50 text-red-600 dark:text-red-400 rounded-full w-8 h-8 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 dark:text-white text-sm">Access Denied</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-0.5">{{ session('error') }}</p>
                        </div>
                        <button @click="show = false" class="absolute top-4 right-4 text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif
            </div>

            <div class="fade-in">
                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>