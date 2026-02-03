<x-app-layout>
    <div class="max-w-5xl mx-auto p-6 space-y-6">

        @if(session('success'))
            <div class="p-3 bg-green-100 rounded">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="p-3 bg-red-100 rounded">
                <ul class="list-disc ms-5">
                    @foreach ($errors->all() as $error)
                        <li class="text-sm">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="border rounded p-4">
            <div class="text-sm text-gray-600">Wallet Balance</div>
            <div class="text-2xl font-semibold">₹ {{ $balance }}</div>

            <form class="mt-4 grid gap-2 sm:grid-cols-3" method="POST" action="{{ route('candidate.payout') }}">
                @csrf
                <input class="border p-2 rounded" name="amount" placeholder="Redeem amount (₹)" type="number" min="1" required>
                <input class="border p-2 rounded sm:col-span-2" name="upi_id" placeholder="UPI ID (optional) e.g. name@upi">
                <button class="bg-black text-white px-4 py-2 rounded w-fit">Request Payout</button>
            </form>
        </div>

        <div class="border rounded p-4">
            <h2 class="text-lg font-semibold mb-3">My Selected Interviews / Jobs</h2>

            @if($interviews->isEmpty())
                <div class="text-gray-600 text-sm">No interviews assigned yet.</div>
            @endif

            <div class="space-y-3">
                @foreach($interviews as $i)
                    <div class="border rounded p-3">
                        <div class="font-medium">{{ $i->jobPost?->title ?? 'Job' }}</div>
                        <div class="text-sm text-gray-600 mt-1">
                            Company: {{ $i->jobPost?->company ?? '—' }} • Location: {{ $i->jobPost?->location ?? '—' }}
                        </div>

                        @if(!empty($i->jobPost?->job_description))
                            <div class="mt-2 text-sm whitespace-pre-line text-gray-800">
                                {{ $i->jobPost->job_description }}
                            </div>
                        @endif

                        <div class="text-sm text-gray-700 mt-2">
                            Schedule: {{ $i->schedule_at }} • Mode: {{ $i->mode }} • Status: <b>{{ $i->status }}</b>
                        </div>

                        @if($i->status === 'done')
                            <div class="mt-2 text-sm text-green-700">Interview completed. Bonus will reflect in wallet.</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="border rounded p-4">
            <h2 class="text-lg font-semibold mb-3">Wallet Transactions</h2>

            @if($txns->isEmpty())
                <div class="text-gray-600 text-sm">No transactions yet.</div>
            @endif

            <div class="space-y-2">
                @foreach($txns as $t)
                    <div class="flex items-center justify-between border rounded p-2">
                        <div class="text-sm">
                            <div class="font-medium">{{ $t->reason }}</div>
                            <div class="text-gray-600">{{ $t->created_at }}</div>
                            <div class="text-gray-600">status: {{ $t->status }}</div>
                        </div>
                        <div class="font-semibold">
                            {{ $t->amount >= 0 ? '+₹ '.$t->amount : '-₹ '.abs($t->amount) }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</x-app-layout>
