<x-app-layout>
    <div class="max-w-4xl mx-auto p-6">
        @if(session('success'))
            <div class="p-3 bg-green-100 rounded mb-4">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="p-3 bg-red-100 rounded mb-4">
                <ul class="list-disc ms-5">
                    @foreach ($errors->all() as $error)
                        <li class="text-sm">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-semibold">HR • Jobs</h1>
            <a class="underline" href="/hr/interviews">Interviews</a>
        </div>

        <form method="POST" action="/hr/jobs" class="grid gap-2 mb-6">
            @csrf

            <input
                class="border p-2 rounded"
                name="title"
                placeholder="Job Title"
                value="{{ old('title') }}"
                required
            >

            <textarea
                class="border p-2 rounded"
                name="job_description"
                rows="6"
                placeholder="Job Description / JD (roles, skills, experience, salary, timing, location etc.)"
            >{{ old('job_description') }}</textarea>

            <input
                class="border p-2 rounded"
                name="company"
                placeholder="Company"
                value="{{ old('company') }}"
            >

            <input
                class="border p-2 rounded"
                name="location"
                placeholder="Location"
                value="{{ old('location') }}"
            >

            <button class="bg-black text-white px-4 py-2 rounded w-fit">
                Create Job
            </button>
        </form>

        <div class="space-y-2">
            @foreach($jobs as $job)
                <div class="border p-3 rounded">
                    <div class="font-medium">{{ $job->title }}</div>

                    <div class="text-sm text-gray-600 mt-1">
                        {{ $job->company ?? '—' }} • {{ $job->location ?? '—' }} • {{ $job->status }}
                    </div>

                    @if(!empty($job->job_description))
                        <div class="mt-3 text-sm text-gray-800 whitespace-pre-line">
                            {{ $job->job_description }}
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
