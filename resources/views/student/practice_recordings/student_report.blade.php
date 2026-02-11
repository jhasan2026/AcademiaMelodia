{{-- resources/views/my_course/view-recording-report.blade.php --}}
<x-layout>
    <x-slot:heading>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
                    My Practice Recordings
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    Listen to your submitted recordings and view your instructor’s rating & feedback.
                </p>
            </div>
        </div>
    </x-slot:heading>

    <x-sidenavbar-container>
        <x-sidenavbar-student :course="$course" />

        <div class="ml-36 flex justify-center mb-96">
            <div class="w-full max-w-5xl mt-8 space-y-4">

                @forelse($items as $r)
                    <div id="recording-{{ $r->id }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="text-base font-semibold text-slate-900">
                                    {{ $r->title ?? 'Practice Recording' }}
                                    @if($r->lesson)
                                        <span class="font-normal text-slate-400">—</span>
                                        <span class="text-slate-700 font-medium">{{ $r->lesson->title }}</span>
                                    @endif
                                </div>

                                <div class="mt-1 text-sm text-slate-600">
                                    Submitted: {{ optional($r->submitted_at)->format('M d, Y h:i A') ?? '—' }}
                                </div>

                                <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                                    <audio controls class="w-full"
                                           src="{{ Storage::disk('public')->url($r->audio_path) }}"></audio>
                                    <p class="mt-2 text-xs text-slate-500">
                                        Use the player controls to listen to your recording.
                                    </p>
                                </div>

                                @if($r->notes)
                                    <div class="mt-4 rounded-xl border border-slate-200 bg-white p-4">
                                        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">My Notes</div>
                                        <div class="mt-2 text-sm leading-relaxed text-slate-700">
                                            {{ $r->notes }}
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- Instructor Evaluation --}}
                            <div class="w-full sm:w-[360px] rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="text-sm font-semibold text-slate-900">Instructor Evaluation</div>
                                        <p class="mt-1 text-xs text-slate-600">Rating and feedback for this recording.</p>
                                    </div>

                                    @if(!is_null($r->rating))
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Rated
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                            Pending
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-5 space-y-4">
                                    <div>
                                        <div class="text-xs font-medium text-slate-700">Mark (1–10)</div>

                                        @if(!is_null($r->rating))
                                            <div class="mt-2 flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                                <div class="text-sm text-slate-600">Your score</div>
                                                <div class="text-2xl font-semibold text-slate-900">
                                                    {{ $r->rating }}<span class="text-sm font-semibold text-slate-400">/10</span>
                                                </div>
                                            </div>
                                            <p class="mt-2 text-xs text-slate-500">Reviewed by your instructor.</p>
                                        @else
                                            <div class="mt-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                                <div class="text-sm font-semibold text-slate-700">Not graded yet</div>
                                                <div class="mt-1 text-xs text-slate-500">
                                                    Your instructor hasn’t submitted a rating for this recording yet.
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <div>
                                        <div class="text-xs font-medium text-slate-700">Feedback</div>

                                        @if(!empty($r->feedback))
                                            <div class="mt-2 rounded-xl border border-slate-200 bg-white p-4">
                                                <div class="text-sm leading-relaxed text-slate-700 whitespace-pre-line">
                                                    {{ $r->feedback }}
                                                </div>
                                            </div>
                                        @else
                                            <div class="mt-2 rounded-xl border border-slate-200 bg-white p-4">
                                                <div class="text-sm text-slate-600">
                                                    No feedback provided yet.
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    @if(!is_null($r->rated_at ?? null))
                                        <div class="text-xs text-slate-500">
                                            Reviewed: {{ optional($r->rated_at)->format('M d, Y h:i A') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm">
                        <div class="text-lg font-semibold text-slate-900">No recordings found</div>
                        <p class="mt-2 text-sm text-slate-600">
                            You haven’t submitted any practice recordings for this course yet.
                        </p>
                    </div>
                @endforelse

                <div class="pt-6">
                    {{ $items->links() }}
                </div>
            </div>
        </div>
    </x-sidenavbar-container>
</x-layout>
