<x-guest-layout>
    <div class="min-h-screen flex p-6 background-login" x-data="{ showRecovery: false, showPassword: false }" style="gap: 24px; background: linear-gradient(to bottom right, #FDBE2820, #FDBE2860) !important;"
    >
        <div class="flex-1 flex items-center justify-center bg-white min-w-0 rounded-2xl">
            <div class="flex flex-col justify-between w-full login-form h-full" style="padding: 60px;">
                <a href="{{ url('/') }}" class="flex justify-center mb-8 h-full">
                    <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" class="h-[60px] w-auto object-contain" />
                </a>
                <div class="w-full">
                    <h1 class="text-2xl font-bold text-gray-900 mb-6 text-center">Log in</h1>

                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form class="space-y-6" method="POST" action="{{ route('login') }}" x-show="!showRecovery">
                        @csrf
                        <div class="space-y-4">
                            <div class="space-y-2">
                                <x-input-label for="email" class="block text-sm font-medium text-gray-700" :value="__('Email')" />
                                <div class="relative">
                                    <x-lucide-mail style="top: 0.75rem; left: 0.75rem" class="absolute h-4 w-4 text-gray-500 pointer-events-none z-10" />
                                    <x-text-input
                                        id="email"
                                        name="email"
                                        type="email"
                                        placeholder="Enter your email"
                                        :value="old('email')"
                                        required
                                        autofocus
                                        autocomplete="email"
                                        class="pl-10 pr-4 py-2.5 w-full border border-gray-300 rounded-lg bg-gray-50/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400"
                                    />
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="mt-1" />
                            </div>

                            <div class="space-y-2">
                                <x-input-label for="password" class="block text-sm font-medium text-gray-700" :value="__('Password')" />
                                <div class="relative">
                                    <x-lucide-lock style="top: 0.75rem; left: 0.75rem" class="absolute h-4 w-4 text-gray-500 pointer-events-none z-10" />
                                    <x-text-input
                                        id="password"
                                        name="password"
                                        x-bind:type="showPassword ? 'text' : 'password'"
                                        placeholder="Enter your password"
                                        required
                                        autocomplete="current-password"
                                        class="pl-10 pr-11 py-2.5 w-full border border-gray-300 rounded-lg bg-gray-50/80 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400"
                                    />
                                    {{-- Eye icon: far right inside password field (inline SVG so it always shows) --}}
                                    <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 p-1 cursor-pointer text-gray-500 hover:text-gray-700 focus:outline-none z-20 bg-transparent border-0" @click="showPassword = !showPassword" tabindex="-1" aria-label="Toggle password visibility">
                                        <span x-show="!showPassword" x-transition>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                                        </span>
                                        <span x-show="showPassword" x-transition style="display: none;">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                        </span>
                                    </button>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-1" />
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                                <input type="checkbox" id="keep-logged" class="rounded border-gray-300 text-amber-500 focus:ring-amber-400" name="remember" />
                                <span>{{ __('Keep me Logged in') }}</span>
                            </label>
                            @if (Route::has('password.request'))
                                <button type="button" @click="showRecovery = true" class="text-sm font-medium text-gray-700 hover:text-gray-900">
                                    {{ __('Forgot password') }}
                                </button>
                            @endif
                        </div>

                        <button type="submit" class=" w-full py-2.5 px-4 rounded-lg transition focus:outline-none focus:ring-2 focus:ring-amber-400 focus:ring-offset-2" style="background: #FCC43F;">
                            {{ __('Log in') }}
                        </button>
                    </form>

                    {{-- Forgot password form --}}
                    <form class="space-y-6" method="POST" action="{{ route('password.email') }}" x-show="showRecovery" x-cloak style="display: none;">
                        @csrf
                        <div class="space-y-4">
                            <div class="space-y-2">
                                <x-input-label for="email" class="block text-sm font-medium" :value="__('Email')" />
                                <div class="relative">
                                    {{-- Email lucid icon --}}
                                    <x-lucide-mail style="top: 0.8rem; left: 1rem" class="absolute h-4 w-4 text-gray-400" />
                                    <x-text-input
                                        id="email"
                                        name="email"
                                        type="email"
                                        placeholder="Enter your email"
                                        :value="old('email')"
                                        required
                                        autocomplete="username"
                                        class="pl-10 pr-4 py-2.5 w-full border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                                    />
                                </div>
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>
                        </div>


                        <!-- Submit Button -->
                        <button type="submit" class="w-full py-2 px-4 bg-emerald-700 text-white rounded-md hover:bg-emerald-800 transition hover:cursor-pointer">
                            {{ __('Reset Password') }}
                        </button>
                        <p class="text-sm text-gray-600 text-center mt-4">
                            {{ __('Remembered your password?') }}
                            <button type="button" @click="showRecovery = false" class="font-medium text-gray-700 hover:text-gray-900">
                                {{ __('Log in') }}
                            </button>
                        </p>
                    </form>
                </div>
            </div>
        </div>

        <div class="flex-1 md:w-1/2 relative flex-shrink-0 border-l border-gray-200 bg-gray-200 rounded-2xl">
            @php
                $loginImage = file_exists(public_path('images/loginFormImage1.jpg'))
                    ? 'images/loginFormImage1.jpg'
                    : (file_exists(public_path('images/loginFormImage.png')) ? 'images/loginFormImage.png' : 'images/loginFormImage.jpg');
            @endphp
            <img
                src="{{ asset($loginImage) }}"
                alt=""
                class="absolute inset-0 w-full h-full object-cover object-center rounded-2xl"
                loading="eager"
            />
        </div>
    </div>
</x-guest-layout>
