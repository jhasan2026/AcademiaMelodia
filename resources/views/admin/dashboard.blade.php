<x-layout>
    <x-slot:heading>
        Admin Dashboard
    </x-slot:heading>

    @php
        // ---------- Prepare chart datasets safely (avoid fn() inside @json) ----------
        $enrollmentLabels = $stats['enrollment_trend']->pluck('ym')->values();
        $enrollmentData   = $stats['enrollment_trend']->pluck('total')->values();

        $instrumentLabels = $stats['popular_instruments']->pluck('instrument_name')->values();
        $instrumentData   = $stats['popular_instruments']->pluck('total')->values();

        $courseLabels = $stats['popular_courses']->pluck('name')->values();
        $courseData   = $stats['popular_courses']->pluck('total')->values();

        $attendanceLabels = $stats['attendance_by_course']->pluck('name')->values();
        $attendanceData   = $stats['attendance_by_course']->pluck('attendance_rate')->values();

        // Bubble dataset: x = avg_course_rating, y = assigned_courses, r = enrolled_students
        $instructorBubble = [];
        foreach ($stats['instructor_stats'] as $i) {
            $x = $i->avg_course_rating ? (float) $i->avg_course_rating : 0.0;
            $y = (int) ($i->assigned_courses ?? 0);
            $students = (int) ($i->enrolled_students ?? 0);

            // radius scaling (clamp for good visuals)
            $r = $students <= 0 ? 6 : min(26, max(8, (int) ceil($students / 2)));

            $instructorBubble[] = [
                'label' => $i->instructor_name,
                'data' => [[
                    'x' => $x,
                    'y' => $y,
                    'r' => $r,
                    'students' => $students,
                    'courseRating' => $x,
                ]],
            ];
        }

        // Completion rate for progress bar
        $approved = max(1, (int) $stats['completion']['approved_enrolls']);
        $completed = (int) $stats['completion']['completed_enrolls'];
        $completionRate = round(($completed / $approved) * 100, 2);
    @endphp

    {{-- Header actions --}}
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 mb-6">
        <div>
            <p class="text-sm text-gray-500">
                Range:
                <span class="font-semibold text-gray-800">{{ $stats['range']['from'] }}</span>
                →
                <span class="font-semibold text-gray-800">{{ $stats['range']['to'] }}</span>
                <span class="ml-2 inline-flex items-center rounded-full border px-2 py-0.5 text-xs text-gray-600">
                    TZ: {{ $stats['range']['timezone'] }}
                </span>
            </p>
        </div>

        <form method="GET" class="flex flex-wrap items-end gap-2">
            <div>
                <label class="block text-xs text-gray-500 mb-1">From</label>
                <input type="date" name="from" value="{{ request('from', $stats['range']['from']) }}"
                       class="w-44 rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">To</label>
                <input type="date" name="to" value="{{ request('to', $stats['range']['to']) }}"
                       class="w-44 rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <button class="rounded-xl bg-gray-900 text-white px-4 py-2 hover:bg-gray-800">
                Apply
            </button>
        </form>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-gray-500">Students</p>
            <div class="flex items-end justify-between mt-2">
                <p class="text-3xl font-bold">{{ $stats['kpis']['students_total'] }}</p>
                <div class="w-11 h-11 rounded-xl bg-indigo-50 flex items-center justify-center">
                    <span class="text-indigo-600 font-bold">S</span>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-gray-500">Instructors</p>
            <div class="flex items-end justify-between mt-2">
                <p class="text-3xl font-bold">{{ $stats['kpis']['instructors_total'] }}</p>
                <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center">
                    <span class="text-emerald-600 font-bold">I</span>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-gray-500">Courses</p>
            <div class="flex items-end justify-between mt-2">
                <p class="text-3xl font-bold">{{ $stats['kpis']['courses_total'] }}</p>
                <div class="w-11 h-11 rounded-xl bg-sky-50 flex items-center justify-center">
                    <span class="text-sky-600 font-bold">C</span>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <p class="text-sm text-gray-500">Attendance Rate</p>
            <div class="flex items-end justify-between mt-2">
                <p class="text-3xl font-bold">{{ $stats['overall_attendance_rate'] }}%</p>
                <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center">
                    <span class="text-amber-600 font-bold">%</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Completion strip --}}
    <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 w-full">
                <div>
                    <p class="text-xs text-gray-500">Pending Accounts</p>
                    <p class="text-xl font-bold">{{ $stats['kpis']['pending_accounts'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Pending Enrollments</p>
                    <p class="text-xl font-bold">{{ $stats['kpis']['pending_enrollments'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Certificates Issued</p>
                    <p class="text-xl font-bold">{{ $stats['completion']['certificates_issued'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Avg Quiz %</p>
                    <p class="text-xl font-bold">
                        {{ $stats['completion']['avg_quiz_percent'] !== null ? $stats['completion']['avg_quiz_percent'].'%' : 'N/A' }}
                    </p>
                </div>
            </div>

            <div class="w-full md:w-72">
                <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
                    <span>Completion Rate</span>
                    <span class="font-semibold text-gray-800">{{ $completionRate }}%</span>
                </div>
                <div class="w-full h-3 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-3 bg-indigo-600" style="width: {{ $completionRate }}%"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts grid --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-8">
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm xl:col-span-2">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold">Enrollment Trend</h3>
                <span class="text-xs text-gray-500">Approved enrollments</span>
            </div>
            <div class="h-[320px]">
                <canvas id="chartEnrollment"></canvas>
            </div>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold">Instrument Popularity</h3>
                <span class="text-xs text-gray-500">By enrollments</span>
            </div>
            <div class="h-[320px]">
                <canvas id="chartInstrument"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 mb-8">
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold">Top Courses</h3>
                <span class="text-xs text-gray-500">Top 10</span>
            </div>
            <div class="h-[340px]">
                <canvas id="chartTopCourses"></canvas>
            </div>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold">Attendance by Course</h3>
                <span class="text-xs text-gray-500">Rate %</span>
            </div>
            <div class="h-[340px]">
                <canvas id="chartAttendance"></canvas>
            </div>
        </div>
    </div>

    <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm mb-10">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold">Instructor Workload vs Rating</h3>
            <span class="text-xs text-gray-500">Bubble size = students</span>
        </div>
        <div class="h-[420px]">
            <canvas id="chartInstructor"></canvas>
        </div>
    </div>

    {{-- Instructor table (nice extra) --}}
    <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold">Top Instructors</h3>
            <span class="text-xs text-gray-500">Top 20 by enrolled students</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left text-gray-500 border-b">
                <tr>
                    <th class="py-2 pr-4">Instructor</th>
                    <th class="py-2 pr-4 text-right">Courses</th>
                    <th class="py-2 pr-4 text-right">Students</th>
                    <th class="py-2 pr-4 text-right">Course Rating</th>
                    <th class="py-2 pr-2 text-right">Recording Rating</th>
                </tr>
                </thead>
                <tbody class="divide-y">
                @forelse($stats['instructor_stats'] as $r)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 pr-4 font-medium text-gray-900">{{ $r->instructor_name }}</td>
                        <td class="py-3 pr-4 text-right">{{ $r->assigned_courses }}</td>
                        <td class="py-3 pr-4 text-right font-semibold">{{ $r->enrolled_students }}</td>
                        <td class="py-3 pr-4 text-right">{{ $r->avg_course_rating ? number_format($r->avg_course_rating, 2) : 'N/A' }}</td>
                        <td class="py-3 pr-2 text-right">{{ $r->avg_recording_rating ? number_format($r->avg_recording_rating, 2) : 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-gray-500">No instructor data found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <script>
        // ---------- Helpers ----------
        const fmt = new Intl.NumberFormat();
        const percent = (v) => `${Number(v).toFixed(2)}%`;

        // ---------- Enrollment Trend (Line + gradient) ----------
        (function () {
            const canvas = document.getElementById('chartEnrollment');
            const ctx = canvas.getContext('2d');

            const gradient = ctx.createLinearGradient(0, 0, 0, 320);
            gradient.addColorStop(0, 'rgba(99,102,241,.35)');
            gradient.addColorStop(1, 'rgba(99,102,241,0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($enrollmentLabels),
                    datasets: [{
                        label: 'Approved Enrollments',
                        data: @json($enrollmentData),
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        backgroundColor: gradient,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: true },
                        tooltip: {
                            callbacks: {
                                label: (c) => ` ${fmt.format(c.parsed.y)} enrollments`
                            }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        })();

        // ---------- Instrument Popularity (Doughnut) ----------
        new Chart(document.getElementById('chartInstrument'), {
            type: 'doughnut',
            data: {
                labels: @json($instrumentLabels),
                datasets: [{
                    data: @json($instrumentData),
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label: (c) => ` ${c.label}: ${fmt.format(c.parsed)}`
                        }
                    }
                }
            }
        });

        // ---------- Top Courses (Horizontal Bar) ----------
        new Chart(document.getElementById('chartTopCourses'), {
            type: 'bar',
            data: {
                labels: @json($courseLabels),
                datasets: [{
                    label: 'Enrollments',
                    data: @json($courseData),
                    borderWidth: 1,
                    borderRadius: 10
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (c) => ` ${fmt.format(c.parsed.x)} enrollments`
                        }
                    }
                },
                scales: {
                    x: { beginAtZero: true }
                }
            }
        });

        // ---------- Attendance by Course (Bar %) ----------
        new Chart(document.getElementById('chartAttendance'), {
            type: 'bar',
            data: {
                labels: @json($attendanceLabels),
                datasets: [{
                    label: 'Attendance %',
                    data: @json($attendanceData),
                    borderWidth: 1,
                    borderRadius: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: (c) => ` ${percent(c.parsed.y)}`
                        }
                    }
                },
                scales: {
                    y: { beginAtZero: true, max: 100 }
                }
            }
        });

        // ---------- Instructor Bubble ----------
        new Chart(document.getElementById('chartInstructor'), {
            type: 'bubble',
            data: {
                datasets: @json($instructorBubble)
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: (c) => {
                                const d = c.raw;
                                return `${c.dataset.label} • rating: ${d.courseRating.toFixed(2)} • courses: ${d.y} • students: ${d.students}`;
                            }
                        }
                    },
                    legend: { display: false }
                },
                scales: {
                    x: {
                        title: { display: true, text: 'Avg Course Rating' },
                        min: 0, max: 5
                    },
                    y: {
                        title: { display: true, text: 'Assigned Courses' },
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</x-layout>
