<x-guest-layout>
    <div class="min-h-[calc(100vh-6rem)] flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-md">
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-2xl p-6 sm:p-8">
                <div class="mb-6">
                    <h1 class="text-xl font-semibold text-gray-900">Log in</h1>
                    <p class="mt-1 text-sm text-gray-500">Welcome back. Please enter your details.</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input
                            id="email"
                            class="block mt-1 w-full"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between">
                            <x-input-label for="password" :value="__('Password')" />
                            @if (Route::has('password.request'))
                                <a
                                    class="text-sm underline text-gray-600 hover:text-gray-900"
                                    href="{{ route('password.request') }}"
                                >
                                    {{ __('Forgot?') }}
                                </a>
                            @endif
                        </div>

                        <x-text-input
                            id="password"
                            class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                        />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="inline-flex items-center gap-2">
                            <input
                                id="remember_me"
                                type="checkbox"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                name="remember"
                            >
                            <span class="text-sm text-gray-600">
                                {{ __('Remember me') }}
                            </span>
                        </label>

                        @if (Route::has('register'))
                            <a
                                class="text-sm underline text-gray-600 hover:text-gray-900"
                                href="{{ route('register') }}"
                            >
                                {{ __('Create account') }}
                            </a>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="pt-2">
                        <x-primary-button class="w-full justify-center">
                            {{ __('Log in') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

            <p class="mt-6 text-center text-xs text-gray-400">
                By continuing, you agree to our Terms & Privacy Policy.
            </p>
        </div>
    </div>
</x-guest-layout>
