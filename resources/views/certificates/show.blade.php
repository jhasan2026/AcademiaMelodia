<x-layout>
    <x-slot:heading>
        Certificate
    </x-slot:heading>

    <div class="max-w-5xl mx-auto">
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ url()->previous() }}"
               class="inline-flex items-center px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-50">
                ← Back
            </a>

            <a href="{{ route('courses.certificate.download', $course) }}"
               class="inline-flex items-center px-4 py-2 rounded-lg bg-black text-white hover:opacity-90">
                Download PDF
            </a>
        </div>

        <div class="bg-white rounded-2xl border-8 border-black p-10 shadow-sm">
            <div class="text-center">
                <div class="uppercase tracking-[0.25em] font-bold text-2xl">
                    Certificate of Completion
                </div>
                <div class="mt-3 text-gray-600">
                    This is to certify that
                </div>

                <div class="mt-6 text-5xl font-extrabold">
                    {{ $studentInfo['full_name'] ?? ($student->name ?? '-') }}
                </div>

                <div class="mt-4 text-gray-600">
                    has successfully completed the course
                </div>

                <div class="mt-2 text-2xl font-bold">
                    {{ $course->title ?? $course->name }}
                </div>

                <p class="mt-6 text-gray-700 leading-relaxed">
                    The student has fulfilled all required coursework, assessments, and participation criteria.
                </p>
            </div>

            {{-- Student details --}}
            <div class="mt-10 rounded-2xl border border-gray-200 bg-gray-50 p-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">
                    Student Details
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div class="rounded-xl bg-white border p-4">
                        <div class="text-xs uppercase tracking-wider text-gray-500">Student ID</div>
                        <div class="mt-1 font-semibold text-gray-900">{{ $studentInfo['student_id'] ?? '-' }}</div>
                    </div>

                    <div class="rounded-xl bg-white border p-4">
                        <div class="text-xs uppercase tracking-wider text-gray-500">Email</div>
                        <div class="mt-1 font-semibold text-gray-900">{{ $studentInfo['email'] ?? '-' }}</div>
                    </div>

                    <div class="rounded-xl bg-white border p-4">
                        <div class="text-xs uppercase tracking-wider text-gray-500">Gender</div>
                        <div class="mt-1 font-semibold text-gray-900">{{ $studentInfo['gender'] ?? '-' }}</div>
                    </div>

                    <div class="rounded-xl bg-white border p-4">
                        <div class="text-xs uppercase tracking-wider text-gray-500">Phone</div>
                        <div class="mt-1 font-semibold text-gray-900">{{ $studentInfo['phone'] ?? '-' }}</div>
                    </div>

                    <div class="rounded-xl bg-white border p-4">
                        <div class="text-xs uppercase tracking-wider text-gray-500">Date of Birth</div>
                        <div class="mt-1 font-semibold text-gray-900">{{ $studentInfo['dob'] ?? '-' }}</div>
                    </div>

                    <div class="rounded-xl bg-white border p-4">
                        <div class="text-xs uppercase tracking-wider text-gray-500">Signature:</div>
                        <div class="mt-1 font-semibold text-gray-900">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; __________________________________________________</div>
                    </div>

                    <div class="rounded-xl bg-white border p-4 md:col-span-2">
                        <div class="text-xs uppercase tracking-wider text-gray-500">Address</div>
                        <div class="mt-1 font-semibold text-gray-900">{{ $studentInfo['address'] ?? '-' }}</div>
                    </div>
                </div>
            </div>

            {{-- Certificate meta --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10">
                <div class="p-4 rounded-xl border">
                    <div class="text-xs uppercase tracking-wider text-gray-500">
                        Date of Completion
                    </div>
                    <div class="mt-2 font-semibold">
                        {{ $completionDate }}
                    </div>
                </div>

                <div class="p-4 rounded-xl border">
                    <div class="text-xs uppercase tracking-wider text-gray-500">
                        Certificate No
                    </div>
                    <div class="mt-2 font-semibold">
                        {{ $certificateId }}
                    </div>
                </div>

                <div class="p-4 rounded-xl border">
                    <div class="text-xs uppercase tracking-wider text-gray-500">
                        Authorized By
                    </div>
                    <div class="mt-2 font-semibold">
                        {{ $authorizedBy }}
                    </div>
                </div>
            </div>

            {{-- Extra (optional) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                <div class="p-4 rounded-xl border bg-gray-50">
                    <div class="text-xs uppercase tracking-wider text-gray-500">
                        Issued At
                    </div>
                    <div class="mt-2 font-semibold">
                        {{ $certificateIssuedAt ?? now()->format('M d, Y h:i A') }}
                    </div>
                </div>

                <div class="p-4 rounded-xl border bg-gray-50">
                    <div class="text-xs uppercase tracking-wider text-gray-500">
                        Completed By (User ID)
                    </div>
                    <div class="mt-2 font-semibold">
                        {{ $completedById ?? '12' }}
                    </div>
                </div>

                <div class="p-4 rounded-xl border bg-gray-50">
                    <div class="text-xs uppercase tracking-wider text-gray-500">
                        Issuer
                    </div>
                    <div class="mt-2 font-semibold">
                        {{ $issuerName }}
                    </div>
                </div>
            </div>

            <div class="mt-8 text-center text-xs text-gray-500">
                Verification: <span class="break-all">{{ $verifyUrl }}</span>
            </div>
        </div>
    </div>
</x-layout>
