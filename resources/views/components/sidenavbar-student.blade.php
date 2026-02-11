<x-sidenavbar-inner>
    @php
        $courseId = request()->route('course');
        $courseId = is_object($courseId) ? $courseId->id : $courseId;
    @endphp

    <x-nav-link href="{{ route('course-enroll.index') }}">
        Courses
    </x-nav-link>

    @if($courseId)
        <x-nav-link href="{{ route('student.attendance.show', $courseId) }}"
        :active="request()->is('my_course/attendance/*')"
        >
            Course Attendances
        </x-nav-link>

        <x-nav-link href="{{ route('student.lesson_materials.index', $courseId) }}"
        :active="request()->is('my_course/*/lesson-materials')"
        >
            Course Materials
        </x-nav-link>

        <x-nav-link href="{{ route('student.courses.schedules.index', $courseId) }}"
        :active="request()->is('my_course/*/schedules')"
        >
            Class Schedules
        </x-nav-link>

        <x-nav-link href="{{ route('student.practice_recordings.index', $courseId) }}"
        :active="request()->is('my_course/*/practice-recordings') || request()->is('my_course/*/practice-recordings/view-recording-report')"
        >
            Upload Recording
        </x-nav-link>

        <x-nav-link href="{{ route('courses.certificate.show', $courseId) }}"
        :active="request()->is('my_course/*/certificate')"
        >
            Certificate Download
        </x-nav-link>
    @endif
</x-sidenavbar-inner>
