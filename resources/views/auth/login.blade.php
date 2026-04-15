<x-guest-layout>
    <x-authentication-card>
        <x-validation-errors class="mb-4" />

        @session('status')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ $value }}
            </div>
        @endsession

        <div class="mb-8">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-800 dark:text-white tracking-tight mb-2">Welcome Back! 👋</h1>
            <p class="text-slate-500 dark:text-slate-400 font-medium">Please enter your details to access the dashboard.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <div>
                <x-label for="email" value="{{ __('Email Address') }}" class="text-slate-700 dark:text-slate-300 font-bold mb-1" />
                <x-input id="email" class="block w-full bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 focus:border-teal-500 focus:ring-teal-500 dark:text-white rounded-xl px-4 py-3 transition-colors" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="admin@medicore.com" />
            </div>

            <div>
                <div class="flex justify-between items-center mb-1">
                    <x-label for="password" value="{{ __('Password') }}" class="text-slate-700 dark:text-slate-300 font-bold" />
                    @if (Route::has('password.request'))
                        <a class="text-sm font-semibold text-teal-600 dark:text-teal-400 hover:text-teal-700 dark:hover:text-teal-300 transition-colors" href="{{ route('password.request') }}">
                            {{ __('Forgot password?') }}
                        </a>
                    @endif
                </div>
                <x-input id="password" class="block w-full bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 focus:border-teal-500 focus:ring-teal-500 dark:text-white rounded-xl px-4 py-3 transition-colors" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            </div>

            <div class="block">
                <label for="remember_me" class="flex items-center cursor-pointer group">
                    <x-checkbox id="remember_me" name="remember" class="text-teal-600 border-slate-300 dark:border-slate-600 dark:bg-slate-800 rounded-md focus:ring-teal-500 group-hover:border-teal-500 transition-colors" />
                    <span class="ms-2 text-sm font-medium text-slate-600 dark:text-slate-400 group-hover:text-slate-800 dark:group-hover:text-slate-200 transition-colors">{{ __('Remember me') }}</span>
                </label>
            </div>

            <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-teal-600/30 transition-all hover:-translate-y-0.5">
                {{ __('Log in') }}
            </button>
            
            <p class="text-center text-sm text-slate-600 dark:text-slate-400 font-medium mt-6">
                Don't have an account? 
                <a href="{{ route('register') }}" class="text-teal-600 dark:text-teal-400 font-bold hover:text-teal-700 dark:hover:text-teal-300 transition-colors">Register here</a>
            </p>
        </form>
    </x-authentication-card>
</x-guest-layout>
