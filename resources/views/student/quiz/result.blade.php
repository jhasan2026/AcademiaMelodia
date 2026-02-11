<x-layout>
    <x-slot:heading>
        <div class="flex items-end justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">{{ $attempt->assignment->title }} — Result</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Submitted: {{ optional($attempt->submitted_at)->format('M d, Y • h:i A') }}
                    @if($attempt->is_late)
                        <span class="ml-2 inline-flex rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-800">Late</span>
                    @endif
                </p>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm">
                Score: <span class="font-semibold text-gray-900">{{ $attempt->score }}</span> / {{ $attempt->max_score }}
            </div>
        </div>
    </x-slot:heading>

    <div class="space-y-4">
        @foreach($attempt->assignment->questions as $i => $q)
            @php
                $ans = $attempt->answers->firstWhere('assignment_question_id', $q->id);
            @endphp

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-sm font-semibold text-gray-900">Q{{ $i + 1 }}. {{ $q->prompt }}</div>
                        <div class="mt-1 text-xs text-gray-500">{{ $q->points }} point(s)</div>
                    </div>
                    <div class="text-xs rounded-full border border-gray-200 bg-gray-50 px-2 py-0.5 text-gray-600">
                        {{ strtoupper($q->type) }}
                    </div>
                </div>

                <div class="mt-4 text-sm text-gray-800">
                    <div class="font-medium text-gray-900">Your answer</div>

                    @if($q->type === 'mcq')
                        @php
                            $opts = is_array($q->options) ? $q->options : (is_string($q->options) ? json_decode($q->options, true) : []);
                            $pickedKey = $ans?->option_key;
                        @endphp
                        <div class="mt-1 rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                            {{ ($pickedKey !== null && isset($opts[$pickedKey])) ? $opts[$pickedKey] : '—' }}
                        </div>
                    @else
                        <div class="mt-1 rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                            {{ $ans?->answer ?? '—' }}
                        </div>
                    @endif

                    @if(!is_null($ans?->is_correct))
                        <div class="mt-3 text-xs">
                            @if($ans->is_correct)
                                <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 font-medium text-emerald-800">Correct</span>
                            @else
                                <span class="inline-flex rounded-full border border-red-200 bg-red-50 px-2 py-0.5 font-medium text-red-700">Incorrect</span>
                            @endif
                            <span class="ml-2 text-gray-600">Earned: {{ $ans->earned_points }} / {{ $q->points }}</span>
                        </div>
                    @else
                        <div class="mt-3 text-xs text-gray-600">
                            This question requires manual grading.
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</x-layout>
