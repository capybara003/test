<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Create a new user') }}
        </h2>

        <!-- <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p> -->
    </header>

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
                                    placeholder="Enter name"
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
                                    placeholder="Enter email"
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
                                    placeholder="Enter password"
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
                                    placeholder="Confirm password"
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
                </form>
</section>
