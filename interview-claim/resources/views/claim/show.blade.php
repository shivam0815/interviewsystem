<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-xl font-semibold mb-3">Interview Claim</h1>

        <div class="border rounded p-4">
            <div class="font-medium">
                {{ $claim->interview->candidate_name ?? 'Candidate' }}
            </div>

            @php
                $interview = $claim->interview;
                $isClaimed = !empty($interview->candidate_user_id);
                $isMine = auth()->check() && $interview->candidate_user_id === auth()->id();

                // ✅ Use token passed from controller (preferred)
                $token = $token ?? request()->route('token');

                $sch = $interview->schedule_at ?? $interview->scheduled_at ?? null;
                $schText = $sch ? \Illuminate\Support\Carbon::parse($sch)->format('d M Y, h:i A') : '—';
            @endphp

            <div class="text-sm text-gray-600 mt-1">
                Job: {{ $interview->jobPost->title ?? '—' }} <br>
                Schedule: {{ $schText }} <br>
                Mode: {{ $interview->mode ?? '—' }} <br>
                Status: <span class="font-medium">{{ $interview->status ?? '—' }}</span>
            </div>

            @if(session('success'))
                <div class="p-2 bg-green-100 rounded mt-3">{{ session('success') }}</div>
            @endif

            <div class="mt-4 flex flex-wrap gap-2">

                @guest
                    <a class="underline" href="{{ route('claim.gate', ['token' => $token]) }}">
                        Login / Register to continue
                    </a>
                @endguest

                @auth
                    @if(!$isClaimed)
                        <form method="POST" action="{{ route('claim.attach', ['token' => $token]) }}">
                            @csrf
                            <button class="bg-black text-white px-3 py-2 rounded">
                                Claim / Attach my account
                            </button>
                        </form>
                    @elseif($isMine)
                        <div class="px-3 py-2 rounded bg-green-50 text-green-700 border border-green-200">
                            This interview is attached to your account.
                        </div>
                    @else
                        <div class="px-3 py-2 rounded bg-red-50 text-red-700 border border-red-200">
                            This interview is already claimed by another candidate.
                        </div>
                    @endif

                    @if($isMine)
                        <form method="POST" action="{{ route('interview.present', ['id' => $interview->id]) }}">
                            @csrf
                            <button class="border px-3 py-2 rounded">
                                I am present
                            </button>
                        </form>
                    @endif

                    @can('candidate')
                        <a href="{{ route('candidate.dashboard') }}" class="underline text-sm text-gray-700">
                            Go to Candidate Dashboard
                        </a>
                    @endcan
                @endauth

            </div>
        </div>
    </div>
</x-app-layout>
