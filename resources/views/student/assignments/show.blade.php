<x-layout>
    <x-slot:heading>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-700 shadow-sm">
                    <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                    Student Assignment
                </div>

                <h1 class="mt-3 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900 truncate">
                    {{ $assignment->title }}
                </h1>

                <p class="mt-1 text-sm text-slate-600">
                    {{ $assignment->description ?? 'Complete this assignment and submit your work.' }}
                </p>
            </div>

            <a href="{{ url()->previous() }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3
                      border border-slate-200 bg-white text-slate-900 font-semibold shadow-sm
                      hover:bg-slate-50 hover:shadow transition-all">
                <span aria-hidden="true">←</span>
                Back
            </a>
        </div>
    </x-slot:heading>

    @php
        $isQuiz = $assignment->type === 'quiz';
        $hasActiveAttempt = $latestAttempt && is_null($latestAttempt->submitted_at);
        $isSubmitted = $latestAttempt && !is_null($latestAttempt->submitted_at);
    @endphp

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Main --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700">
                            {{ strtoupper($assignment->type) }}
                        </span>

                        @if($assignment->due_at)
                            <span class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1 text-xs text-slate-600">
                                Due: <span class="ml-1 font-semibold text-slate-800">{{ $assignment->due_at->format('M d, Y h:i A') }}</span>
                            </span>
                        @endif

                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1 text-xs text-slate-600">
                            Max score: <span class="ml-1 font-semibold text-slate-800">{{ $assignment->max_score ?? 0 }}</span>
                        </span>
                    </div>

                    @if($assignment->lesson)
                        <div class="mt-3 text-sm text-slate-600">
                            Material:
                            <span class="font-semibold text-slate-900">{{ $assignment->lesson->title ?? 'Lesson Material' }}</span>
                        </div>
                    @endif
                </div>

                <div class="p-6">
                    @if($isQuiz)
                        <div class="grid gap-4 sm:grid-cols-3">
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="text-xs text-slate-600">Questions</div>
                                <div class="mt-1 text-lg font-semibold text-slate-900">{{ $assignment->questions->count() }}</div>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="text-xs text-slate-600">Time limit</div>
                                <div class="mt-1 text-lg font-semibold text-slate-900">
                                    {{ $assignment->time_limit_minutes ? $assignment->time_limit_minutes.' min' : '—' }}
                                </div>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="text-xs text-slate-600">Attempts</div>
                                <div class="mt-1 text-lg font-semibold text-slate-900">
                                    {{ is_null($assignment->attempt_limit) ? 'Unlimited' : $attemptCount.' / '.$assignment->attempt_limit }}
                                </div>
                            </div>
                        </div>

                        @if($latestAttempt)
                            <div class="mt-6 rounded-xl border border-slate-200 bg-white p-4">
                                <div class="text-sm font-semibold text-slate-900">Your status</div>
                                <div class="mt-2 text-sm text-slate-600">
                                    Started: <span class="font-medium text-slate-800">{{ optional($latestAttempt->started_at)->format('M d, Y h:i A') ?? '—' }}</span>
                                    <span class="text-slate-300" aria-hidden="true">•</span>
                                    @if($isSubmitted)
                                        <span class="font-semibold text-emerald-700">Submitted</span>
                                    @else
                                        <span class="font-semibold text-amber-700">In progress</span>
                                    @endif
                                </div>

                                @if($isSubmitted)
                                    <div class="mt-3">
                                        <a href="{{ route('student.quiz.result', $latestAttempt) }}"
                                           class="inline-flex items-center justify-center rounded-xl px-4 py-2
                                                  border border-slate-200 bg-white text-slate-900 font-semibold shadow-sm
                                                  hover:bg-slate-50 hover:shadow transition">
                                            View Result
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endif
                    @else
                        <div class="text-sm text-slate-600">
                            Audio submission UI can be shown here (you already have assignment_submissions table).
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <div class="text-sm font-semibold text-slate-900">Actions</div>
                </div>

                <div class="p-6 space-y-3">
                    @if($isQuiz)
                        @if($hasActiveAttempt)
                            <a href="{{ route('student.quiz.show', $assignment) }}"
                               class="w-full inline-flex items-center justify-center rounded-xl px-4 py-3
                                      bg-indigo-600 text-white font-semibold shadow-sm
                                      hover:bg-indigo-700 transition">
                                Continue Quiz
                            </a>
                        @else
                            <form method="POST" action="{{ route('student.quiz.start', $assignment) }}">
                                @csrf
                                <button class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-white font-semibold shadow-sm hover:bg-indigo-700 transition">
                                    Start Quiz
                                </button>
                            </form>

                            <a href="{{ route('student.quiz.show', $assignment) }}"
                               class="w-full inline-flex items-center justify-center rounded-xl px-4 py-3
                                      border border-slate-200 bg-white text-slate-900 font-semibold shadow-sm
                                      hover:bg-slate-50 hover:shadow transition">
                                Open Quiz
                            </a>
                        @endif
                    @else
                        <a href="{{ route('assignments.show', $assignment) }}"
                           class="w-full inline-flex items-center justify-center rounded-xl px-4 py-3
                                  border border-slate-200 bg-white text-slate-900 font-semibold shadow-sm
                                  hover:bg-slate-50 hover:shadow transition">
                            Open Submission Page
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layout>
