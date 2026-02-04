<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        @if(session('success'))
            <div class="p-3 bg-green-100 rounded mb-4 break-words">{{ session('success') }}</div>
        @endif

        <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-semibold">HR • Interviews</h1>
            <a class="underline" href="/hr/jobs">Jobs</a>
        </div>

        <form method="POST" action="/hr/interviews" class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-8">
            @csrf

            <select class="border p-2 rounded" name="job_post_id" required>
                <option value="">Select Job</option>
                @foreach($jobs as $j)
                    <option value="{{ $j->id }}">{{ $j->title }}</option>
                @endforeach
            </select>

            <input class="border p-2 rounded" name="candidate_name" placeholder="Candidate Name" required>
            <input class="border p-2 rounded" name="candidate_email" placeholder="Candidate Email">
            <input class="border p-2 rounded" name="candidate_phone" placeholder="Candidate Phone">

            <input class="border p-2 rounded" type="datetime-local" name="schedule_at" required>

            <select class="border p-2 rounded" name="mode" required>
                <option value="online">online</option>
                <option value="offline">offline</option>
            </select>

            <input class="border p-2 rounded md:col-span-2" name="meeting_link" placeholder="Meeting link (online)">
            <input class="border p-2 rounded md:col-span-2" name="address" placeholder="Address (offline)">

            <button class="bg-black text-white px-4 py-2 rounded md:col-span-2">
                Create Interview + Claim Link
            </button>
        </form>

        <h2 class="text-lg font-semibold mb-2">Recent Interviews</h2>
        <div class="space-y-3">
            @foreach($interviews as $i)
                <div class="border p-3 rounded">
                    <div class="font-medium">{{ $i->candidate_name }} — {{ $i->jobPost->title }}</div>
                    <div class="text-sm text-gray-600">
                        {{ $i->schedule_at }} • {{ $i->mode }} • status: {{ $i->status }}
                    </div>

                    <form class="mt-2" method="POST" action="/hr/interviews/{{ $i->id }}/done">
                        @csrf
                        <button class="underline text-sm">Mark Interview Done</button>
                    </form>

                   <form class="mt-1" method="POST" action="/hr/interviews/{{ $i->id }}/joined">
    @csrf
    <button class="underline text-sm">Mark Joined</button>
</form>
 
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
