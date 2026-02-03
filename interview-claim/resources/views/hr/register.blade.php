<x-guest-layout>

    {{-- ✅ Validation Errors --}}
    @if ($errors->any())
        <div class="mb-4 rounded-md bg-red-100 p-4 text-red-800">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ✅ Success Message --}}
    @if (session('success'))
        <div class="mb-4 rounded-md bg-green-100 p-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ url('/hr/register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" value="Name" />
            <x-text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
            />
        </div>

        <div>
            <x-input-label for="phone" value="Phone" />
            <x-text-input
                id="phone"
                class="block mt-1 w-full"
                type="text"
                name="phone"
                value="{{ old('phone') }}"
                required
            />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
            />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
            />
            <p class="mt-1 text-xs text-gray-500">
                Password must be strong (example: <b>Aman@12345</b>)
            </p>
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Confirm Password" />
            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
            />
        </div>

        <x-primary-button class="w-full justify-center">
            Create HR Account
        </x-primary-button>

        <p class="text-sm text-gray-600 text-center">
            HR account needs admin approval to create interviews.
        </p>
    </form>

</x-guest-layout>
