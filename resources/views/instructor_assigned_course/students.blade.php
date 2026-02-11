<x-layout>
    <x-slot:heading>
        Students Enrolled in {{ $course->name }}
    </x-slot:heading>

    <x-sidenavbar-container>
        <x-sidenavbar :course="$course" />

        <div class="container mx-auto py-10">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

                <!-- Header -->
                <div class="px-6 py-4 border-b bg-gray-50 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">
                        Enrolled Students
                    </h2>
                    <span class="text-sm text-gray-500">
                        Total: {{ $enrollments->total() }}
                    </span>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-gray-700 sticky top-0 z-10">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold">#</th>
                            <th class="px-6 py-3 text-left font-semibold">Student</th>
                            <th class="px-6 py-3 text-left font-semibold">Email</th>
                            <th class="px-6 py-3 text-left font-semibold">Gender</th>
                            <th class="px-6 py-3 text-left font-semibold">Enrolled</th>
                            <th class="px-6 py-3 text-left font-semibold">Status</th>
                            <th class="px-6 py-3 text-left font-semibold">Action</th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                        @forelse($enrollments as $index => $enroll)
                            @php
                                $isCompleted = !is_null($enroll->completed_at ?? null);
                                $modalId = 'complete-modal-'.$enroll->id;
                            @endphp

                            <tr class="hover:bg-gray-50 transition">
                                <!-- Index -->
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $enrollments->firstItem() + $index }}
                                </td>

                                <!-- Student -->
                                <td class="px-6 py-4 flex items-center gap-3">
                                    <img
                                        class="w-10 h-10 rounded-full object-cover ring-2 ring-gray-100"
                                        src="{{ $enroll->student->profile_pic ? asset($enroll->student->profile_pic) : asset('images/default.jpg') }}"
                                        alt="Avatar"
                                    >

                                    <div>
                                        <p class="font-medium text-gray-900">
                                            {{ $enroll->student->user->first_name }}
                                            {{ $enroll->student->user->last_name }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Student ID #{{ $enroll->student->id }}
                                        </p>
                                    </div>
                                </td>

                                <!-- Email -->
                                <td class="px-6 py-4 text-gray-700">
                                    {{ $enroll->student->user->email }}
                                </td>

                                <!-- Gender Badge -->
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium
                                        {{ $enroll->student->gender === 'male'
                                            ? 'bg-blue-100 text-blue-700'
                                            : 'bg-pink-100 text-pink-700' }}">
                                        {{ ucfirst($enroll->student->gender) }}
                                    </span>
                                </td>

                                <!-- Date -->
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $enroll->created_at->format('d M Y') }}
                                </td>

                                <!-- Status -->
                                <td class="px-6 py-4">
                                    @if($isCompleted)
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                            ✅ Completed
                                        </span>
                                        <div class="mt-1 text-[11px] text-gray-500">
                                            {{ optional($enroll->completed_at)->format('d M Y') }}
                                        </div>
                                    @else
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                            ⏳ In Progress
                                        </span>
                                    @endif
                                </td>

                                <!-- Action -->
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('instructor.courses.students.show', [$course->id, $enroll->student->id]) }}"
                                           class="px-4 py-2 rounded-lg bg-gray-900 text-white text-xs">
                                            View
                                        </a>

                                        @if(!$isCompleted)
                                            {{-- Step 1: open confirm modal --}}
                                            <button type="button"
                                                    class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs hover:bg-emerald-700"
                                                    onclick="document.getElementById('{{ $modalId }}').classList.remove('hidden')">
                                                Complete
                                            </button>
                                        @else
                                            {{-- Optional: allow instructor to download student certificate? (student downloads by default) --}}
                                            <span class="px-4 py-2 rounded-lg bg-emerald-50 text-emerald-700 text-xs border border-emerald-200">
                                                Completed
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Step 2 Modal: confirm completion --}}
                                    @if(!$isCompleted)
                                        <div id="{{ $modalId }}"
                                             class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center px-4">
                                            <div class="w-full max-w-md rounded-2xl bg-white shadow-xl border border-gray-200 overflow-hidden">
                                                <div class="px-5 py-4 border-b bg-gray-50">
                                                    <h3 class="text-sm font-semibold text-gray-900">
                                                        Confirm course completion
                                                    </h3>
                                                    <p class="mt-1 text-xs text-gray-600">
                                                        Mark this student as completed for <span class="font-semibold">{{ $course->name }}</span>?
                                                    </p>
                                                </div>

                                                <div class="px-5 py-4 text-sm text-gray-700">
                                                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-3">
                                                        <div class="font-semibold">
                                                            {{ $enroll->student->user->first_name }} {{ $enroll->student->user->last_name }}
                                                        </div>
                                                        <div class="text-xs text-gray-600">
                                                            Student ID #{{ $enroll->student->id }}
                                                        </div>
                                                    </div>

                                                    <div class="mt-3 text-xs text-gray-500">
                                                        This will enable certificate download for the student.
                                                    </div>
                                                </div>

                                                <div class="px-5 py-4 border-t bg-white flex items-center justify-end gap-2">
                                                    <button type="button"
                                                            class="px-4 py-2 rounded-lg border border-gray-200 bg-white text-gray-700 text-xs hover:bg-gray-50"
                                                            onclick="document.getElementById('{{ $modalId }}').classList.add('hidden')">
                                                        Cancel
                                                    </button>

                                                    {{-- Step 2: submit --}}
                                                    <form method="POST"
                                                          action="{{ route('courses.enroll.complete', ['course' => $course->id, 'enroll' => $enroll->id]) }}">
                                                        @csrf
                                                        <button type="submit"
                                                                class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs hover:bg-emerald-700">
                                                            Yes, Complete
                                                        </button>
                                                    </form>



                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="text-gray-400 text-sm">
                                        No students enrolled yet 📭
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t bg-gray-50">
                    {{ $enrollments->links() }}
                </div>
            </div>
        </div>
    </x-sidenavbar-container>
</x-layout>
