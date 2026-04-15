<x-guest-layout>
    <x-authentication-card image="images/doctor3.png">
        <x-validation-errors class="mb-4" />

        <div class="mb-8">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-800 dark:text-white tracking-tight mb-2">Create an Account ✨</h1>
            <p class="text-slate-500 dark:text-slate-400 font-medium">Join MediCore to manage your health and records.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <x-label for="name" value="{{ __('Full Name') }}" class="text-slate-700 dark:text-slate-300 font-bold mb-1" />
                <x-input id="name" class="block w-full bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 focus:border-teal-500 focus:ring-teal-500 dark:text-white rounded-xl px-4 py-3 transition-colors" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Dr. John Doe" />
            </div>

            <div>
                <x-label for="email" value="{{ __('Email Address') }}" class="text-slate-700 dark:text-slate-300 font-bold mb-1" />
                <x-input id="email" class="block w-full bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 focus:border-teal-500 focus:ring-teal-500 dark:text-white rounded-xl px-4 py-3 transition-colors" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="john@example.com" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <x-label for="password" value="{{ __('Password') }}" class="text-slate-700 dark:text-slate-300 font-bold mb-1" />
                    <x-input id="password" class="block w-full bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 focus:border-teal-500 focus:ring-teal-500 dark:text-white rounded-xl px-4 py-3 transition-colors" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
                </div>

                <div>
                    <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" class="text-slate-700 dark:text-slate-300 font-bold mb-1" />
                    <x-input id="password_confirmation" class="block w-full bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 focus:border-teal-500 focus:ring-teal-500 dark:text-white rounded-xl px-4 py-3 transition-colors" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
                </div>
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="pt-2">
                    <x-label for="terms">
                        <div class="flex items-center cursor-pointer group">
                            <x-checkbox name="terms" id="terms" required class="text-teal-600 border-slate-300 dark:border-slate-600 dark:bg-slate-800 rounded-md focus:ring-teal-500 group-hover:border-teal-500 transition-colors" />

                            <div class="ms-2 text-sm text-slate-600 dark:text-slate-400 group-hover:text-slate-800 dark:group-hover:text-slate-200 transition-colors">
                                {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                        'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="font-bold text-teal-600 dark:text-teal-400 hover:text-teal-700 dark:hover:text-teal-300 underline">'.__('Terms of Service').'</a>',
                                        'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="font-bold text-teal-600 dark:text-teal-400 hover:text-teal-700 dark:hover:text-teal-300 underline">'.__('Privacy Policy').'</a>',
                                ]) !!}
                            </div>
                        </div>
                    </x-label>
                </div>
            @endif

            <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-teal-600/30 transition-all hover:-translate-y-0.5 mt-2">
                {{ __('Create Account') }}
            </button>
            
            <p class="text-center text-sm text-slate-600 dark:text-slate-400 font-medium mt-6">
                Already registered? 
                <a href="{{ route('login') }}" class="text-teal-600 dark:text-teal-400 font-bold hover:text-teal-700 dark:hover:text-teal-300 transition-colors">Log in here</a>
            </p>
        </form>
    </x-authentication-card>
</x-guest-layout>
