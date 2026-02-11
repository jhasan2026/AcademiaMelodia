<x-layout>
    <x-slot:heading>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">{{ $assignment->title }}</h1>
                @if($assignment->description)
                    <p class="mt-1 text-sm text-gray-600">{{ $assignment->description }}</p>
                @endif
            </div>

            <div class="text-sm text-gray-600">
                Attempts: <span class="font-semibold text-gray-900">{{ $attemptCount }}</span>
                @if(!is_null($assignment->attempt_limit))
                    / {{ $assignment->attempt_limit }}
                @endif
            </div>
        </div>
    </x-slot:heading>

    @if(session('success'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @php
        $hasActiveAttempt = $latestAttempt && is_null($latestAttempt->submitted_at);
    @endphp

    <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div class="text-sm text-gray-600">
                @if($assignment->due_at)
                    Due: <span class="font-medium text-gray-900">{{ \Illuminate\Support\Carbon::parse($assignment->due_at)->format('M d, Y • h:i A') }}</span>
                    @if($assignment->allow_late)
                        <span class="ml-2 inline-flex rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-800">Late allowed</span>
                    @endif
                @else
                    No due date
                @endif

                @if($assignment->time_limit_minutes)
                    <span class="ml-3">Time limit: <span class="font-medium text-gray-900">{{ $assignment->time_limit_minutes }}</span> min</span>
                @endif
            </div>

            @if(!$hasActiveAttempt)
                <form method="POST" action="{{ route('student.quiz.start', $assignment) }}">
                    @csrf
                    <button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                        Start Quiz
                    </button>
                </form>
            @else
                <span class="text-sm font-semibold text-emerald-700">Attempt in progress</span>
            @endif
        </div>

        <div class="p-6">
            @if($hasActiveAttempt)
                <form method="POST" action="{{ route('student.quiz.submit', $assignment) }}" class="space-y-6">
                    @csrf

                    @foreach($assignment->questions as $i => $q)
                        <div class="rounded-lg border border-gray-200 p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">
                                        Q{{ $i + 1 }}. {{ $q->prompt }}
                                    </div>
                                    <div class="mt-1 text-xs text-gray-500">{{ $q->points }} point(s)</div>
                                </div>

                                <span class="text-xs rounded-full border border-gray-200 bg-gray-50 px-2 py-0.5 text-gray-600">
                                    {{ strtoupper($q->type) }}
                                </span>
                            </div>

                            <div class="mt-4">
                                @if($q->type === 'mcq')
                                    @php
                                        $opts = is_array($q->options) ? $q->options : (is_string($q->options) ? json_decode($q->options, true) : []);
                                    @endphp

                                    <div class="space-y-2">
                                        @foreach(($opts ?? []) as $key => $label)
                                            <label class="flex items-center gap-3 rounded-lg border border-gray-200 px-4 py-3 hover:bg-gray-50 transition cursor-pointer">
                                                <input type="radio" name="answers[{{ $q->id }}]" value="{{ $key }}" class="h-4 w-4" />
                                                <span class="text-sm text-gray-800">{{ $label }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                @elseif($q->type === 'tf')
                                    <div class="flex gap-3">
                                        <label class="flex items-center gap-3 rounded-lg border border-gray-200 px-4 py-3 hover:bg-gray-50 transition cursor-pointer">
                                            <input type="radio" name="answers[{{ $q->id }}]" value="true" class="h-4 w-4" />
                                            <span class="text-sm text-gray-800">True</span>
                                        </label>

                                        <label class="flex items-center gap-3 rounded-lg border border-gray-200 px-4 py-3 hover:bg-gray-50 transition cursor-pointer">
                                            <input type="radio" name="answers[{{ $q->id }}]" value="false" class="h-4 w-4" />
                                            <span class="text-sm text-gray-800">False</span>
                                        </label>
                                    </div>

                                @else
                                    <textarea
                                        name="answers[{{ $q->id }}]"
                                        rows="3"
                                        class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400"
                                        placeholder="Write your answer..."
                                    ></textarea>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    <div class="flex justify-end">
                        <button
                            type="submit"
                            class="rounded-lg bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition"
                            onclick="return confirm('Submit your quiz now?')"
                        >
                            Submit Quiz
                        </button>
                    </div>
                </form>
            @else
                <div class="text-sm text-gray-600">
                    Click <span class="font-semibold text-gray-900">Start Quiz</span> to begin.
                </div>
            @endif
        </div>
    </div>
</x-layout>
