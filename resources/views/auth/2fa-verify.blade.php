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
                    <h2 class="text-2xl font-bold">Verify 2FA Code</h2>
                    <p class="text-sm text-gray-500">Seems like you have 2FA enabled. Please enter your verification code.</p>
                </div>

                <form class="space-y-6" method="POST" action="{{ route('2fa.verify') }}">
                    @csrf
                    <div class="space-y-4">
                        <!-- Code Field -->
                        <div class="space-y-2">
                            <x-input-label for="code" class="block text-sm font-medium" :value="__('2FA Code')" />
                            <div class="relative">
                                {{-- Code lucid icon --}}
                                <x-lucide-lock style="top: 0.8rem; left: 1rem" class="absolute h-4 w-4 text-gray-400" />
                                <x-text-input
                                    id="code"
                                    name="code"
                                    type="text"
                                    placeholder="Enter your verification code"
                                    :value="old('code')"
                                    required autofocus autocomplete="code"
                                    class="pl-10 pr-4 py-2 w-full border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-700"
                                />
                            </div>
                            <x-input-error :messages="$errors->get('code')" class="mt-2" />
                        </div>
                    </div>
                    <!-- Send Email Button -->
                    <x-secondary-button id="send-2fa-code">
                        {{ __('Send Email') }}
                    </x-secondary-button>
                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-2 px-4 bg-emerald-700 text-white rounded-md hover:bg-emerald-800 transition hover:cursor-pointer">
                        {{ __('Verify code') }}
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf

                    <button type="submit"
                        class="w-full py-2 px-4 rounded-md bg-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-100 border border-gray-300 transition hover:cursor-pointer">
                        {{ __('Log out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    @push('scripts')
        <script>
            document.getElementById('send-2fa-code').addEventListener('click', function() {
                this.disabled = true; // Disable the button to prevent multiple clicks
                this.textContent = '{{ __('Sending...') }}'; // Change button text

                // Send an AJAX request to the server to send the 2FA code
                fetch('{{ route('2fa.sendCode') }}', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                    },
                })
                .then(response => {
                    if (response.ok) {
                        // Handle successful response
                        alert('{{ __('2FA code sent successfully! Check your email.') }}');
                    } else {
                        // Handle error response
                        alert('{{ __('Failed to send 2FA code. Please try again.') }}');
                    }
                })
                .finally(() => {
                    this.disabled = false; // Re-enable the button
                    this.textContent = '{{ __('Send 2FA Code') }}'; // Reset button text
                });
            });
        </script>
    @endpush

</x-guest-layout>
