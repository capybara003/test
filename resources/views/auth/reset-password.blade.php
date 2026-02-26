<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <div class="min-h-screen grid lg:grid-cols-2">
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
                    <h2 class="text-2xl font-bold">New Password</h2>
                    <p class="text-sm text-gray-500">Welcome back! Please enter your new password.</p>
                </div>

                <form class="space-y-6" method="POST" action="{{ route('password.store') }}">
                    @csrf
                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">
                    <div class="space-y-4">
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
                                <x-lucide-eye-off style="top: 0.8rem; left: 1rem" class="absolute h-4 w-4 text-gray-400" />
                                <x-text-input
                                    id="password"
                                    name="password"
                                    type="password"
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
                                <x-lucide-eye-off style="top: 0.8rem; left: 1rem" class="absolute h-4 w-4 text-gray-400" />
                                <x-text-input
                                    id="password_confirmation" 
                                    type="password"
                                    name="password_confirmation"
                                    required autocomplete="new-password"
                                    class="pl-10 pr-4 py-2 w-full border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-700"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-2 px-4 bg-emerald-700 text-white rounded-md hover:bg-emerald-800 transition hover:cursor-pointer">
                        {{ __('Reset Password') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
