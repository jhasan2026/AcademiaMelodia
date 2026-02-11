<x-layout>
    <x-slot:heading>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
                    Practice Recordings Review
                </h1>
                <p class="mt-1 text-sm text-slate-600">Review submissions and provide ratings and feedback.</p>
            </div>
        </div>
    </x-slot:heading>

    <x-sidenavbar-container>
        <x-sidenavbar :course="$course" />
        <div class="ml-12 flex justify-center mb-96">
            <div class="mt-8 space-y-4">
        @foreach($items as $r)
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0 flex-1">
                        <div class="text-base font-semibold text-slate-900">
                            {{ $r->student->name ?? 'Student' }}
                            <span class="font-normal text-slate-400">—</span>
                            <span class="font-semibold text-slate-900">{{ $r->title ?? 'Practice Recording' }}</span>
                        </div>

                        <div class="mt-1 text-sm text-slate-600">
                            Submitted: {{ optional($r->submitted_at)->format('M d, Y h:i A') ?? '—' }}
                            @if($r->lesson)
                                <span class="mx-2 text-slate-300">•</span>
                                Lesson: <span class="font-medium text-slate-700">{{ $r->lesson->title }}</span>
                            @endif
                        </div>

                        <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <audio controls class="w-full"
                                   src="{{ Storage::disk('public')->url($r->audio_path) }}"></audio>
                            <p class="mt-2 text-xs text-slate-500">
                                Use the player controls to review the submission.
                            </p>
                        </div>

                        @if($r->notes)
                            <div class="mt-4 rounded-xl border border-slate-200 bg-white p-4">
                                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Notes</div>
                                <div class="mt-2 text-sm leading-relaxed text-slate-700">
                                    {{ $r->notes }}
                                </div>
                            </div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('instructor.practice_recordings.rate', [$course, $r]) }}"
                          class="w-full sm:w-[360px] rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        @csrf

                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-sm font-semibold text-slate-900">Rate & Feedback</div>
                                <p class="mt-1 text-xs text-slate-600">Submit an evaluation for this recording.</p>
                            </div>
                        </div>

                        <div class="mt-5 space-y-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-700">Rating (1–10)</label>
                                <input type="number" min="1" max="10" name="rating"
                                       value="{{ old('rating', $r->rating) }}"
                                       class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5
                                              text-slate-900 shadow-sm focus:border-indigo-600
                                              focus:ring-2 focus:ring-indigo-600/20" />
                                <p class="mt-2 text-xs text-slate-500">10 indicates excellent performance.</p>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700">Feedback</label>
                                <textarea name="feedback" rows="4"
                                          class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5
                                                 text-slate-900 shadow-sm focus:border-indigo-600
                                                 focus:ring-2 focus:ring-indigo-600/20">{{ old('feedback', $r->feedback) }}</textarea>
                                <p class="mt-2 text-xs text-slate-500">Provide clear, actionable comments.</p>
                            </div>

                            <button
                                class="w-full inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5
                                       text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition
                                       focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach

        <div class="pt-6">
            {{ $items->links() }}
        </div>
    </div>
        </div>
    </x-sidenavbar-container>
</x-layout>
