<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
            required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Passsword')" />

                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me -->
                <div class="mt-4 flex items-center">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox"
                        class="h-4 w-4 rounded border-c-line bg-c-surface-raised accent-c-primary focus:ring-c-primary"
                        name="remember">
                        <span class="ms-2 text-sm text-c-muted">{{ __('Remember me') }}</span>
                    </label>
                    <button type="button"
                        class="ms-1 inline-flex h-6 w-6 items-center justify-center rounded-full text-c-muted hover:text-c-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-c-primary"
                        aria-label="About Remember me" aria-haspopup="dialog"
                        x-data="" x-on:click="$dispatch('open-modal', 'remember-me-info')">
                        <x-icons.information class="h-4 w-4" />
                    </button>
                </div>

                <div class="flex items-center justify-end mt-4">
                    @if (Route::has('password.request'))
                    <a class="rounded-sm text-sm text-c-muted underline underline-offset-4 hover:text-c-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-c-primary"
                    href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
                @endif

                <!-- Login Links for dev only. github.com/spatie/laravel-login-link -->
                <x-primary-button class="ms-3">
                    {{ __('Log in') }}
                </x-primary-button>

            </div>
        </form>

        <x-modal name="remember-me-info" maxWidth="sm" focusable>
            <div class="p-6" role="dialog" aria-modal="true" aria-labelledby="remember-me-title">
                <h2 id="remember-me-title" class="text-lg font-semibold text-c-text">
                    {{ __('Remember me') }}
                </h2>
                <p class="mt-2 text-sm leading-6 text-c-muted">
                    {{ __('Stay signed in on this device between visits, so you do not have to log in again each time. Only use this on a device you trust.') }}
                </p>
                <div class="mt-6 flex justify-end">
                    <x-secondary-button type="button" x-on:click="$dispatch('close')">
                        {{ __('Close') }}
                    </x-secondary-button>
                </div>
            </div>
        </x-modal>
    </x-guest-layout>
