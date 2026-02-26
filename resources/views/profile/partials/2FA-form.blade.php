<section class="space-y-6">
 <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('2FA Configuration') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('You can enable 2FA security for your account.') }}
        </p>
    </header>
    <div class="max-w-xl mx-auto">
        @if (!Auth::user()->two_factor_enabled)
            <form method="POST" action="{{ route('2fa.enable') }}">
                @csrf

                <x-secondary-button id="send-2fa-code" class="mb-4">
                    {{ __('Send 2FA Code') }}
                </x-secondary-button>


                <input type="text" name="code" placeholder="Enter the 2FA code from your email" required maxlength="6"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-emerald-700">
                <x-primary-button class="mt-4">
                    {{ __('Enable 2FA') }}
                </x-primary-button>
            </form>
        @else
            <div class="text-green-600">
                <div class="my-4">
                    <p class="font-semibold">{{ __('2FA is enabled for your account.') }}</p>
                    <p>{{ __('You can disable it at any time.') }}</p>
                </div>

                <form method="POST" action="{{ route('2fa.disable') }}" class="mt-4">
                    @csrf
                    <x-primary-button>{{ __('Disable 2FA') }}</x-primary-button>
                </form>
            </div>
        @endif
       
    </div>
</section>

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