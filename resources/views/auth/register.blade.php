<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <div class="min-h-screen grid lg:grid-cols-2" x-data="{ showPasswordConfirm: false, showPassword: false }">
        <!-- Left side - Image -->
        <div class="hidden lg:block relative">
            <img
            src={{ asset('images/loginFormImage.png') }}
            alt="Login background"
            class="absolute inset-0 w-full h-full object-cover"
            loading="eager"
            />
        </div>

        <!-- Right side - Login Form -->
        <div class="flex items-center justify-center p-8">
            <div class="w-full max-w-md border-0 shadow-none bg-white rounded-xl p-6">
                <div class="space-y-2 text-left mb-6">
                    <h2 class="text-2xl font-bold">Register</h2>
                    <p class="text-sm text-gray-500">Create a new account to get started.</p>
                </div>

                <form class="space-y-6" method="POST" action="{{ route('register') }}">
                    @csrf
 
                    <div class="space-y-2">
                        <!-- Name -->
                        <div class="space-y-2">
                            <x-input-label for="name" class="block text-sm font-medium" :value="__('Name')" />
                            <div class="relative">
                                {{-- Name lucid icon --}}
                                <x-lucide-user-round style="top: 0.8rem; left: 1rem" class="absolute h-4 w-4 text-gray-400" />
                                <x-text-input
                                    :value="old('name')"
                                    id="name"
                                    name="name"
                                    type="name"
                                    placeholder="Enter your name"
                                    required autofocus autocomplete="name"
                                    class="pl-10 pr-4 py-2 w-full border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-700"
                                />
                            </div>
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <!-- Email Field -->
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
                                    required autofocus autocomplete="username"
                                    class="pl-10 pr-4 py-2 w-full border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-700"
                                />
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password Field -->
                        <div class="space-y-2">
                            <x-input-label for="password" class="block text-sm font-medium" :value="__('Password')" />
                            <div class="relative">
                                {{-- Password lucid icon --}}
                                <x-lucide-eye-off x-show="!showPassword" x-on:click="showPassword = !showPassword" style="top: 0.8rem; left: 1rem" class="absolute h-4 w-4 text-gray-400 cursor-pointer hover:text-emerald-800" />
                                <x-lucide-eye x-show="showPassword" x-on:click="showPassword = !showPassword" style="top: 0.8rem; left: 1rem" class="absolute h-4 w-4 text-gray-400 cursor-pointer hover:text-emerald-800" />
                                <x-text-input
                                    id="password"
                                    name="password"
                                    x-bind:type="showPassword ? 'text' : 'password'"
                                    placeholder="Enter your password"
                                    required autocomplete="current-password"
                                    class="pl-10 pr-4 py-2 w-full border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-700"
                                />
                            </div>
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="space-y-2">
                            <x-input-label for="password_confirmation" class="block text-sm font-medium" :value="__('Confirm Password')" />
                            <div class="relative">
                                {{-- Password lucid icon --}}
                                <x-lucide-eye-off x-show="!showPasswordConfirm" x-on:click="showPasswordConfirm = !showPasswordConfirm" style="top: 0.8rem; left: 1rem" class="absolute h-4 w-4 text-gray-400 cursor-pointer hover:text-emerald-800" />
                                <x-lucide-eye x-show="showPasswordConfirm" x-on:click="showPasswordConfirm = !showPasswordConfirm" style="top: 0.8rem; left: 1rem" class="absolute h-4 w-4 text-gray-400 cursor-pointer hover:text-emerald-800" />

                                <x-text-input
                                    id="password_confirmation" 
                                    x-bind:type="showPasswordConfirm ? 'text' : 'password'"
                                    placeholder="Confirm your password"
                                    name="password_confirmation"
                                    required autocomplete="new-password"
                                    class="pl-10 pr-4 py-2 w-full border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-700"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-2 px-4 bg-emerald-700 text-white rounded-md hover:bg-emerald-800 transition hover:cursor-pointer">
                        {{ __('Register') }}
                    </button>

                    <div class="text-center mt-4">
                        <p class="text-sm text-gray-500">
                            {{ __('Already have an account?') }}
                            <a href="{{ route('login') }}" class="text-emerald-700 hover:text-emerald-800 font-bold cursor-pointer">
                                {{ __('Log in') }}
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
