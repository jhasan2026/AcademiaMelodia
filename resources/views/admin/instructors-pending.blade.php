<script src="https://cdn.tailwindcss.com"></script>

<x-layout>
    <x-slot:heading>Pending Instructors</x-slot:heading>

    <div class="max-w-4xl mx-auto p-6">
        <div class="bg-white rounded-2xl shadow ring-1 ring-black/5 p-6">
            <div class="flex justify-around">
                <div>
                    <h2 class="text-xl font-semibold mb-4">Requests</h2>

                    @forelse($pending as $u)
                        <div class="border rounded-xl p-4 mb-4">
                            <div class="font-semibold text-gray-900">{{ $u->first_name }} {{ $u->last_name }}</div>
                            <div class="text-sm text-gray-600">{{ $u->email }}</div>

                            <div class="mt-3 flex gap-2">
                                <a href="{{ route('admin.instructors.show', $u->id) }}"
                                   class="px-4 py-2 rounded-lg bg-blue-600 text-white">
                                    View Details
                                </a>

                                <form method="POST" action="{{ route('admin.instructors.approve', $u->id) }}">
                                    @csrf
                                    <button class="px-4 py-2 rounded-lg bg-green-600 text-white">
                                        Approve
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.instructors.reject', $u->id) }}">
                                    @csrf
                                    <button class="px-4 py-2 rounded-lg bg-red-600 text-white">
                                        Reject
                                    </button>
                                </form>
                            </div>

                        </div>
                    @empty
                        <p class="text-gray-600">No pending instructors.</p>
                    @endforelse
                </div>
                <div>
                    <a href="{{ route("admin.instructors.approved") }}"
                            class="inline-flex items-center justify-center rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        Remove Instructor
                    </a>
                </div>

            </div>


        </div>
    </div>


</x-layout>
