<x-layout>
    <x-slot:heading>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <div
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-700 shadow-sm">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Course Dashboard
                </div>

                <h1 class="mt-3 truncate text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                    {{ $course->title ?? $course->name }}
                </h1>

                <p class="mt-1 text-sm text-slate-600">
                    All materials and assignments for this course.
                </p>
            </div>

            <a
                href=""
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 font-semibold text-slate-900 shadow-sm transition-all hover:bg-slate-50 hover:shadow"
            >
                <span aria-hidden="true">←</span>
                Back to My Courses
            </a>
        </div>
    </x-slot:heading>

    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm">
        {{-- Overview --}}
        <div class="border-b border-slate-200 px-6 py-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-900">Overview</div>
                    <div class="mt-1 text-sm text-slate-600">
                        Keep track of lesson resources and graded work in one place.
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    <div
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                        <span class="text-slate-500" aria-hidden="true">📚</span>
                        <span class="font-semibold">{{ $materials->count() }}</span>
                        <span class="text-slate-500">Materials</span>
                    </div>

                    <div
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                        <span class="text-slate-500" aria-hidden="true">✅</span>
                        <span class="font-semibold">{{ $assignments->count() }}</span>
                        <span class="text-slate-500">Assignments</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-6 p-6 lg:grid-cols-2">
            {{-- Materials --}}
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <header class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div class="min-w-0">
                        <div class="text-base font-semibold text-slate-900">Lesson Materials</div>
                        <div class="mt-1 text-sm text-slate-600">{{ $materials->count() }} item(s)</div>
                    </div>

                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-700">
                        📚
                    </div>
                </header>

                <div class="p-5">
                    <div class="space-y-3">
                        @forelse ($materials as $m)
                            <article
                                class="rounded-2xl border border-slate-200 bg-white p-4 transition hover:bg-slate-50">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="truncate text-sm font-semibold text-slate-900">
                                            {{ $m->title ?? $m->name ?? 'Material' }}
                                        </div>

                                        <div class="mt-1 text-xs text-slate-500">
                                            Uploaded: {{ optional($m->created_at)->format('M d, Y') }}
                                        </div>
                                    </div>

                                    <a
                                        href="{{ \Illuminate\Support\Facades\Storage::url($m->file_path) }}"
                                        target="_blank"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50 hover:shadow"
                                    >
                                        View
                                        <span aria-hidden="true">↗</span>
                                    </a>
                                </div>
                            </article>
                        @empty
                            <div
                                class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-600">
                                No materials yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>

            {{-- Assignments --}}
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <header class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div class="min-w-0">
                        <div class="text-base font-semibold text-slate-900">Assignments</div>
                        <div class="mt-1 text-sm text-slate-600">{{ $assignments->count() }} item(s)</div>
                    </div>

                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-700">
                        ✅
                    </div>
                </header>

                <div class="p-5">
                    <div class="space-y-3">
                        @forelse ($assignments as $a)
                            @php
                                $isQuiz = $a->type === 'quiz';
                                $submitted = (bool) ($a->my_submission ?? null);
                            @endphp

                            <article
                                class="rounded-2xl border border-slate-200 bg-white p-4 transition hover:bg-slate-50">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <div class="truncate text-sm font-semibold text-slate-900">
                                                {{ $a->title }}
                                            </div>

                                            <span
                                                class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700">
                                                {{ strtoupper($a->type) }}
                                            </span>

                                            @if ($submitted)
                                                <span
                                                    class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                                    Submitted
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1 text-xs text-slate-600">
                                                    Not submitted
                                                </span>
                                            @endif
                                        </div>

                                        <div class="mt-2 text-xs text-slate-600">
                                            @if ($a->lesson)
                                                Material:
                                                <span class="font-medium text-slate-800">
                                                    {{ $a->lesson->title ?? 'Lesson Material' }}
                                                </span>
                                                <span class="text-slate-300" aria-hidden="true">•</span>
                                            @endif

                                            Max score:
                                            <span class="font-medium text-slate-800">
                                                {{ $a->max_score ?? 0 }}
                                            </span>

                                            @if ($a->due_at)
                                                <span class="text-slate-300" aria-hidden="true">•</span>
                                                Due:
                                                <span class="font-medium text-slate-800">
                                                    {{ $a->due_at->format('M d, Y h:i A') }}
                                                </span>
                                            @endif
                                        </div>

                                        @if ($isQuiz)
                                            <div class="mt-2 text-xs text-slate-600">
                                                Questions:
                                                <span class="font-medium text-slate-800">
                                                    {{ $a->questions?->count() ?? 0 }}
                                                </span>

                                                @if ($a->time_limit_minutes)
                                                    <span class="text-slate-300" aria-hidden="true">•</span>
                                                    Time:
                                                    <span class="font-medium text-slate-800">
                                                        {{ $a->time_limit_minutes }} min
                                                    </span>
                                                @endif

                                                @if ($a->attempt_limit)
                                                    <span class="text-slate-300" aria-hidden="true">•</span>
                                                    Attempts:
                                                    <span class="font-medium text-slate-800">
                                                        {{ $a->attempt_limit }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    <a
                                        href="{{ route('student.assignments.show', $a) }}"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50 hover:shadow"
                                    >
                                        Open
                                        <span aria-hidden="true">↗</span>
                                    </a>
                                </div>
                            </article>
                        @empty
                            <div
                                class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-600">
                                No assignments yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-layout>
