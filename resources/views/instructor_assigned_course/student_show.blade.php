<script src="https://cdn.tailwindcss.com"></script>

<x-layout>
    <x-slot:heading>
        Student Details - {{ $course->name }}
    </x-slot:heading>

    <x-sidenavbar-container>
        <x-sidenavbar :course="$course" />

        <div class="container mx-auto py-10">
            <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

                <div class="px-6 py-4 border-b bg-gray-50 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">Student Profile</h2>

                    <a href="{{ route('instructor.courses.students', $course->id) }}"
                       class="text-sm font-semibold text-gray-700 hover:underline">
                        ← Back to Students
                    </a>
                </div>

                <div class="p-6 space-y-8">
                    {{-- PROFILE HEADER --}}
                    <div class="flex items-center gap-4">
                        <img
                            class="w-16 h-16 rounded-full object-cover ring-2 ring-gray-100"
                            src="{{ $student->profile_pic ? asset($student->profile_pic) : asset('images/default.jpg') }}"
                            alt="Avatar"
                        >

                        <div>
                            <p class="text-xl font-semibold text-gray-900">
                                {{ $student->user->first_name }} {{ $student->user->last_name }}
                            </p>
                            <p class="text-sm text-gray-600">{{ $student->user->email }}</p>
                            <p class="text-xs text-gray-500">Student ID #{{ $student->id }}</p>
                        </div>
                    </div>

                    {{-- BASIC INFO CARDS --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="rounded-xl border p-4">
                            <p class="text-xs text-gray-500">Gender</p>
                            <p class="font-semibold text-gray-900">{{ ucfirst($student->gender) }}</p>
                        </div>

                        <div class="rounded-xl border p-4">
                            <p class="text-xs text-gray-500">Date of Birth</p>
                            <p class="font-semibold text-gray-900">
                                {{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y') : '—' }}
                            </p>
                            @if($student->date_of_birth)
                                <p class="text-xs text-gray-500 mt-1">
                                    Age: {{ \Carbon\Carbon::parse($student->date_of_birth)->age }}
                                </p>
                            @endif
                        </div>

                        <div class="rounded-xl border p-4">
                            <p class="text-xs text-gray-500">Enrolled In This Course</p>
                            <p class="font-semibold text-gray-900">
                                {{ $enrollment?->created_at ? $enrollment->created_at->format('d M Y') : '—' }}
                            </p>
                        </div>

                        <div class="rounded-xl border p-4">
                            <p class="text-xs text-gray-500">Account Created</p>
                            <p class="font-semibold text-gray-900">
                                {{ $student->created_at->format('d M Y') }}
                            </p>
                        </div>
                    </div>

                    {{-- MODULE 1: COURSES THIS STUDENT IS ENROLLED IN --}}
                    <div class="border rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 bg-gray-50 border-b flex items-center justify-between">
                            <h3 class="font-semibold text-gray-800">Courses This Student Is Enrolled In</h3>
                            <span class="text-sm text-gray-500">Total: {{ $studentCourses->count() }}</span>
                        </div>

                        <div class="p-6">
                            @if($studentCourses->isEmpty())
                                <p class="text-sm text-gray-500">No enrolled courses found.</p>
                            @else
                                <div class="space-y-3">
                                    @foreach($studentCourses as $c)
                                        <div class="flex items-center justify-between border rounded-xl p-4">
                                            <div>
                                                <p class="font-semibold text-gray-900">{{ $c->name }}</p>
                                                <p class="text-xs text-gray-500">
                                                    Students enrolled: {{ $c->enrollments_count }}
                                                </p>
                                            </div>

                                            <a href="{{ route('instructor.courses.students', $c->id) }}"
                                               class="text-xs font-semibold px-4 py-2 rounded-lg bg-gray-900 text-white">
                                                View Students
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- MODULE 2: ATTENDANCE REPORT --}}
                    <div class="border rounded-2xl overflow-hidden">
                        <div class="px-6 py-4 bg-gray-50 border-b">
                            <h3 class="font-semibold text-gray-800">Attendance Report</h3>
                            <p class="text-xs text-gray-500 mt-1">Course: {{ $course->name }}</p>
                        </div>

                        <div class="p-6 space-y-6">

                            {{-- SUMMARY --}}
                            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                                <div class="rounded-xl border p-4">
                                    <p class="text-xs text-gray-500">Present</p>
                                    <p class="text-xl font-bold">{{ $summary['present'] }}</p>
                                </div>
                                <div class="rounded-xl border p-4">
                                    <p class="text-xs text-gray-500">Late</p>
                                    <p class="text-xl font-bold">{{ $summary['late'] }}</p>
                                </div>
                                <div class="rounded-xl border p-4">
                                    <p class="text-xs text-gray-500">Excused</p>
                                    <p class="text-xl font-bold">{{ $summary['excused'] }}</p>
                                </div>
                                <div class="rounded-xl border p-4">
                                    <p class="text-xs text-gray-500">Absent</p>
                                    <p class="text-xl font-bold">{{ $summary['absent'] }}</p>
                                </div>
                                <div class="rounded-xl border p-4">
                                    <p class="text-xs text-gray-500">Percent</p>
                                    <p class="text-xl font-bold">{{ $summary['percent'] }}%</p>
                                </div>
                            </div>

                            {{-- RECORDS --}}
                            <div class="overflow-x-auto border rounded-xl">
                                <table class="min-w-full text-sm">
                                    <thead class="bg-gray-100 text-gray-700">
                                    <tr>
                                        <th class="px-4 py-3 text-left font-semibold">Date</th>
                                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                                        <th class="px-4 py-3 text-left font-semibold">Check-in</th>
                                        <th class="px-4 py-3 text-left font-semibold">Remark</th>
                                    </tr>
                                    </thead>

                                    <tbody class="divide-y divide-gray-100">
                                    @forelse($records as $r)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-gray-700">
                                                {{ $r->session?->attendance_date?->format('d M Y') ?? '—' }}
                                            </td>

                                            <td class="px-4 py-3">
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                    @if($r->status === 'present') bg-green-100 text-green-700
                                                    @elseif($r->status === 'absent') bg-red-100 text-red-700
                                                    @elseif($r->status === 'late') bg-yellow-100 text-yellow-700
                                                    @else bg-blue-100 text-blue-700
                                                    @endif">
                                                    {{ ucfirst($r->status) }}
                                                </span>
                                            </td>

                                            <td class="px-4 py-3 text-gray-700">
                                                {{ $r->check_in_time ? $r->check_in_time->format('H:i:s') : '—' }}
                                            </td>

                                            <td class="px-4 py-3 text-gray-600">
                                                {{ $r->remark ?? '—' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-10 text-center text-sm text-gray-500">
                                                No attendance records found for this student in this course.
                                            </td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div>
                                {{ $records->links() }}
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </x-sidenavbar-container>
</x-layout>
