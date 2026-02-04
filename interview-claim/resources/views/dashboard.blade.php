<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard
            </h2>

            <span class="text-sm text-gray-500">
                Logged in as <span class="font-medium text-gray-700">{{ auth()->user()->role }}</span>
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome Card -->
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800">
                    Welcome, {{ auth()->user()->name }}
                </h3>
                <p class="text-sm text-gray-600 mt-1">
                    You’re successfully logged in to the Interview Management System.
                </p>
            </div>

            <!-- Quick Access -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                @can('candidate')
                    <a href="{{ route('candidate.dashboard') }}"
                       class="block bg-white rounded-lg border hover:shadow transition p-5">
                        <h4 class="font-semibold text-gray-800">Candidate Panel</h4>
                        <p class="text-sm text-gray-600 mt-1">
                            View interviews, wallet balance, and payout requests.
                        </p>
                    </a>
                @endcan

                @can('hr')
                    <a href="/hr/interviews"
                       class="block bg-white rounded-lg border hover:shadow transition p-5">
                        <h4 class="font-semibold text-gray-800">HR Panel</h4>
                        <p class="text-sm text-gray-600 mt-1">
                            Schedule interviews and manage candidates.
                        </p>
                    </a>
                @endcan

                @can('admin')
                    <a href="/admin"
                       class="block bg-white rounded-lg border hover:shadow transition p-5">
                        <h4 class="font-semibold text-gray-800">Admin Panel</h4>
                        <p class="text-sm text-gray-600 mt-1">
                            Approve HRs and manage platform operations.
                        </p>
                    </a>
                @endcan

            </div>

        </div>
    </div>
</x-app-layout>
