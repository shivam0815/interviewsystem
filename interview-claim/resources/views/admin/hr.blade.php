<x-app-layout>
    <div class="max-w-5xl mx-auto p-6 space-y-6">

        @if(session('success'))
            <div class="p-3 bg-green-100 rounded">{{ session('success') }}</div>
        @endif

        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold">Admin • HR Approvals</h1>
        </div>

        <div class="border rounded p-4">
            <h2 class="font-semibold mb-3">Pending HR</h2>

            @if($pending->isEmpty())
                <div class="text-sm text-gray-600">No pending HR requests.</div>
            @endif

            <div class="space-y-2">
                @foreach($pending as $u)
                    <div class="border rounded p-3 flex items-center justify-between">
                        <div>
                            <div class="font-medium">{{ $u->name }}</div>
                            <div class="text-sm text-gray-600">{{ $u->email }} • {{ $u->phone }}</div>
                        </div>

                        <div class="flex gap-2">
                            <form method="POST" action="/admin/hr/{{ $u->id }}/approve">
                                @csrf
                                <button class="px-3 py-2 rounded bg-black text-white">Approve</button>
                            </form>
                            <form method="POST" action="/admin/hr/{{ $u->id }}/reject">
                                @csrf
                                <button class="px-3 py-2 rounded border">Reject</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="border rounded p-4">
            <h2 class="font-semibold mb-3">Approved HR (recent)</h2>

            @if($approved->isEmpty())
                <div class="text-sm text-gray-600">No approved HR yet.</div>
            @endif

            <div class="space-y-2">
                @foreach($approved as $u)
                    <div class="border rounded p-3">
                        <div class="font-medium">{{ $u->name }}</div>
                        <div class="text-sm text-gray-600">
                            {{ $u->email }} • {{ $u->phone }}
                            • approved at: {{ $u->hr_approved_at }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</x-app-layout>
