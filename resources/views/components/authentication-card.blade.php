@props(['image' => 'images/doctor2.png'])

<div class="min-h-screen bg-slate-50 dark:bg-slate-900 flex items-center justify-center p-4 sm:p-8 relative overflow-hidden font-sans transition-colors">
    
    <!-- Abstract Background Patterns -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none opacity-40 dark:opacity-20">
        <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full border-[1px] border-teal-200 dark:border-teal-800"></div>
        <div class="absolute -top-[10%] -left-[5%] w-[40%] h-[40%] rounded-full border-[1px] border-teal-200 dark:border-teal-800"></div>
        <i class="fa-solid fa-certificate absolute top-[10%] right-[40%] text-teal-500 text-2xl"></i>
        <i class="fa-solid fa-certificate absolute bottom-[20%] right-[10%] text-teal-500 text-xl"></i>
        <i class="fa-solid fa-circle absolute bottom-[10%] left-[45%] text-orange-200 dark:text-orange-900 text-lg"></i>
    </div>

    <!-- Main Container -->
    <div class="w-full max-w-6xl bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-2xl shadow-teal-900/5 dark:shadow-none overflow-hidden flex flex-col md:flex-row relative z-10 min-h-[700px] transition-colors">
        
        <!-- Left Side (Image & Brand) -->
        <div class="hidden md:flex md:w-1/2 relative p-6">
            <!-- Gradient Background -->
            <div class="absolute inset-0 bg-gradient-to-br from-teal-400 via-teal-500 to-teal-700 dark:from-teal-600 dark:via-teal-700 dark:to-teal-900 rounded-[2rem] m-4 overflow-hidden">
                <!-- Inner glow/decoration -->
                <div class="absolute top-0 right-0 w-96 h-96 bg-white/20 rounded-full blur-3xl transform translate-x-1/3 -translate-y-1/3"></div>
            </div>

            <!-- Content over gradient -->
            <div class="relative z-10 w-full h-full flex flex-col justify-between p-6">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="bg-white dark:bg-slate-800 p-2 rounded-xl shadow-sm transition-colors">
                        <img src="{{ asset('images/medicore_logo.png') }}" alt="MediCore" class="h-8 w-auto">
                    </div>
                    <span class="text-2xl font-extrabold text-white tracking-tight">MediCore</span>
                </div>

                <!-- Doctor Image Container -->
                <div class="relative flex-1 flex items-end justify-center mt-10">
                    <img src="{{ asset($image) }}" alt="Doctor" class="w-[90%] max-w-md object-contain drop-shadow-2xl">
                    
                    <!-- Badges -->
                    <div class="absolute left-[-10px] bottom-[25%] bg-white/95 dark:bg-slate-800/95 backdrop-blur-sm rounded-2xl px-4 py-3 flex items-center gap-3 shadow-xl shadow-black/10 dark:shadow-none transition-transform hover:-translate-y-1">
                        <i class="fa-solid fa-syringe text-gray-400 dark:text-gray-500"></i>
                        <span class="font-bold text-gray-800 dark:text-gray-200 text-sm">5.7 Million doses injected</span>
                    </div>

                    <div class="absolute right-[5%] bottom-[10%] bg-white/95 dark:bg-slate-800/95 backdrop-blur-sm rounded-2xl px-4 py-3 flex items-center gap-3 shadow-xl shadow-black/10 dark:shadow-none transition-transform hover:-translate-y-1">
                        <div class="bg-green-100 dark:bg-green-900/50 text-green-600 dark:text-green-400 rounded-md p-1">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <span class="font-bold text-gray-800 dark:text-gray-200 text-sm">98% recovery rate</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side (Form) -->
        <div class="w-full md:w-1/2 p-8 sm:p-12 lg:p-16 xl:px-24 flex flex-col justify-center bg-white dark:bg-slate-800 relative transition-colors">
            
            <!-- Dark Mode Toggle for Guest View -->
            <button @click="darkMode = !darkMode" class="absolute top-8 right-8 text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">
                <i class="fa-solid fa-moon text-xl" x-show="!darkMode"></i>
                <i class="fa-solid fa-sun text-xl" x-show="darkMode" style="display: none;"></i>
            </button>

            <!-- Mobile Logo -->
            <div class="md:hidden flex items-center gap-3 mb-10">
                <div class="bg-teal-50 dark:bg-teal-900/50 p-2 rounded-xl">
                    <img src="{{ asset('images/medicore_logo.png') }}" alt="MediCore" class="h-10 w-auto">
                </div>
                <span class="text-2xl font-extrabold text-teal-600 dark:text-teal-400">MediCore</span>
            </div>

            {{ $slot }}
        </div>
    </div>
</div>
