<x-layout>
    <x-slot:heading>
        Assignment Submissions
    </x-slot:heading>

    <div class="mx-auto max-w-6xl px-4 py-8">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Submissions</h1>
                <p class="mt-1 text-sm text-gray-600">
                    {{ $assignment->title }} • {{ strtoupper($assignment->type) }}
                </p>
            </div>

            <a href="{{ route('assignments.edit', $assignment) }}"
               class="rounded-xl border px-4 py-2 text-sm hover:bg-gray-50">
                Back to edit
            </a>
        </div>

        <div class="mt-6">@include('components.flash')</div>

        <div class="mt-6 overflow-hidden rounded-2xl border bg-white shadow-sm">
            <div class="grid grid-cols-12 border-b bg-gray-50 px-4 py-3 text-xs font-semibold text-gray-600">
                <div class="col-span-4">Student</div>
                <div class="col-span-3">Submitted</div>
                <div class="col-span-2">Score</div>
                <div class="col-span-3">Actions</div>
            </div>

            <div class="divide-y">
                @forelse($assignment->attempts as $s)
                    @php
                        // Make answers safe no matter how it's stored
                        $answers = $s->answers;

                        if (is_string($answers)) {
                            $decoded = json_decode($answers, true);
                            $answers = is_array($decoded) ? $decoded : [];
                        }

                        if (!is_array($answers)) {
                            $answers = [];
                        }

                        // Make submitted_at printable even if casts are missing
                        $submittedAtText = '—';
                        if (!empty($s->submitted_at)) {
                            try {
                                $submittedAtText = method_exists($s->submitted_at, 'format')
                                    ? $s->submitted_at->format('M d, Y h:i A')
                                    : (string) $s->submitted_at;
                            } catch (\Throwable $e) {
                                $submittedAtText = (string) $s->submitted_at;
                            }
                        }
                    @endphp

                    <div class="grid grid-cols-12 items-start gap-3 px-4 py-4">
                        <div class="col-span-4">
                            <div class="text-sm font-semibold">
                                {{ $s->user->first_name ?? 'Student' }}{{ isset($s->user->last_name) ? ' ' . $s->user->last_name : '' }}
                            </div>
                            <div class="text-xs text-gray-500">ID: {{ $s->user->student->id ?? $s->student_id ?? '—' }}</div>
                        </div>

                        <div class="col-span-3 text-sm text-gray-700">
                            {{ $submittedAtText }}
                        </div>

                        <div class="col-span-2">
                            <span class="rounded-full bg-gray-100 px-2 py-1 text-xs text-gray-700">
                                {{ is_null($s->score) ? '—' : $s->score }}
                            </span>
                        </div>

                        <div class="col-span-3 text-sm text-gray-600">
                            {{-- Optional actions area (empty for now) --}}
                        </div>

                        <div class="col-span-12 mt-3 rounded-2xl border p-4">
                            @if($assignment->type === 'audio' && $s->audio_path)
                                <div class="text-sm font-semibold">Recording</div>
                                <div class="mt-1 text-sm text-gray-700">{{ $s->audio_original_name }}</div>
                                <audio controls class="mt-3 w-full"
                                       src="{{ Storage::disk('public')->url($s->audio_path) }}"></audio>
                            @endif

                            @if($assignment->type === 'quiz')
                                <div class="text-sm font-semibold">Quiz Attempt</div>

                                <div class="mt-3 space-y-3 text-sm">
                                    @foreach($assignment->questions as $q)
                                        @php
                                            // Handle both int and string keys
                                            $answerValue = $answers[$q->id] ?? ($answers[(string) $q->id] ?? null);

                                            // Options stored as JSON array in DB (AssignmentQuestion::$casts = ['options'=>'array'])
                                            $opts = $q->options;
                                            if (is_string($opts)) {
                                                $decodedOpts = json_decode($opts, true);
                                                $opts = is_array($decodedOpts) ? $decodedOpts : [];
                                            }
                                            if (!is_array($opts)) $opts = [];

                                            $correct = $q->correct_answer ?? null;

                                            $isCorrect = false;
                                            if (!is_null($correct) && $correct !== '' && !is_null($answerValue) && $answerValue !== '') {
                                                $isCorrect = trim(mb_strtolower((string)$answerValue)) === trim(mb_strtolower((string)$correct));
                                            }
                                        @endphp

                                        <div class="rounded-xl bg-gray-50 p-4">
                                            <div class="flex items-start justify-between gap-3">
                                                <div class="font-medium text-gray-900">
                                                    {{ $q->prompt }}
                                                    <span class="ml-2 text-xs text-gray-500">({{ strtoupper($q->type) }}, {{ (int)($q->points ?? 1) }} pts)</span>
                                                </div>

                                                @if($q->correct_answer)
                                                    <div class="text-xs">
                                                        @if($answerValue === null || $answerValue === '')
                                                            <span class="rounded-full bg-gray-200 px-2 py-1 text-gray-700">No Answer</span>
                                                        @else
                                                            @if($isCorrect)
                                                                <span class="rounded-full bg-emerald-100 px-2 py-1 text-emerald-700">Correct ✅</span>
                                                            @else
                                                                <span class="rounded-full bg-red-100 px-2 py-1 text-red-700">Wrong ❌</span>
                                                            @endif
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>

                                            {{-- MCQ options --}}
                                            @if($q->type === 'mcq')
                                                <div class="mt-3 grid gap-2">
                                                    @forelse($opts as $i => $opt)
                                                        @php
                                                            $label = chr(65 + (int)$i); // A, B, C...
                                                            $isSelected = (string)$opt === (string)($answerValue ?? '');
                                                            $isOptionCorrect = $correct !== null && $correct !== '' && trim((string)$opt) === trim((string)$correct);
                                                        @endphp

                                                        <div class="flex items-start gap-2 rounded-lg border px-3 py-2
                                                            {{ $isSelected ? 'bg-indigo-50 border-indigo-200' : 'bg-white border-gray-200' }}">
                                                            <div class="mt-0.5 w-6 text-xs font-semibold text-gray-600">{{ $label }}.</div>

                                                            <div class="flex-1 text-gray-800">
                                                                {{ $opt }}
                                                                @if($isOptionCorrect)
                                                                    <span class="ml-2 text-xs text-emerald-700">(Correct)</span>
                                                                @endif
                                                                @if($isSelected)
                                                                    <span class="ml-2 text-xs text-indigo-700">(Selected)</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @empty
                                                        <div class="text-xs text-gray-500">No options saved for this MCQ.</div>
                                                    @endforelse
                                                </div>

                                                <div class="mt-3 text-gray-700">
                                                    Student Answer:
                                                    <span class="font-semibold">{{ $answerValue ?? '—' }}</span>
                                                    @if($correct)
                                                        <span class="text-xs text-gray-500"> • Correct: {{ $correct }}</span>
                                                    @endif
                                                </div>
                                            @else
                                                {{-- TF / Short --}}
                                                <div class="mt-3 text-gray-700">
                                                    Student Answer:
                                                    <span class="font-semibold">{{ $answerValue ?? '—' }}</span>
                                                    @if($correct)
                                                        <span class="text-xs text-gray-500"> • Correct: {{ $correct }}</span>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <form method="POST"
                                  action="{{ route('assignments.grade', [$assignment, $s]) }}"
                                  class="mt-4 grid gap-3 md:grid-cols-6">
                                @csrf

                                <div class="md:col-span-1">
                                    <label class="text-xs font-semibold text-gray-600">Score</label>
                                    <input type="number" name="score" min="0" max="{{ $assignment->max_score }}"
                                           value="{{ old('score', $s->score) }}"
                                           class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" />
                                </div>

                                <div class="md:col-span-4">
                                    <label class="text-xs font-semibold text-gray-600">Feedback</label>
                                    <input type="text" name="feedback" value="{{ old('feedback', $s->feedback) }}"
                                           class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                           placeholder="Write quick feedback..." />
                                </div>

                                <div class="md:col-span-1 flex items-end">
                                    <button class="w-full rounded-xl bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-black">
                                        Save
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-sm text-gray-600">No submissions yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-layout>
