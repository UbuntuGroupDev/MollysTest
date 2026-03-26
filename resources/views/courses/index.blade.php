<x-app-layout>
    <div class="max-w-7xl mx-auto p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">
            Courses
        </h1>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex flex-col gap-4 mb-4 md:flex-row md:items-center md:justify-between">
            <a href="{{ route('courses.create') }}"
                class="inline-flex w-fit bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                + Add New Course
            </a>

            <form method="GET" action="{{ route('courses.index') }}" class="flex flex-col gap-2 sm:flex-row">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by course, code, class, or student"
                    class="w-full sm:w-80 rounded border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none"
                >
                <div class="flex gap-2">
                    <button type="submit" class="rounded bg-yellow-400 px-4 py-2 text-white hover:bg-yellow-400">
                        Search
                    </button>
                    <a href="{{ route('courses.index') }}" class="rounded bg-red-500 px-4 py-2 text-white hover:bg-red-600">
                        Clear
                    </a>
                </div>
            </form>
        </div>

        <!-- TABLE -->
        <div class="overflow-x-auto mt-4">
            <table class="min-w-full border border-gray-200 rounded-lg">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left">Student</th>
                        <th class="px-4 py-2 text-left">Class</th>
                        <th class="px-4 py-2 text-left">Course Name</th>
                        <th class="px-4 py-2 text-left">Code</th>
                        <th class="px-4 py-2 text-left">Description</th>
                        <th class="px-4 py-2 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courses as $course)
                        <tr class="border-t hover:bg-gray-100">
                            <td class="px-4 py-2">
                               {{ $course->classe->student->name }} {{ $course->classe->student->surname }}
                            </td>
                            <td class="px-4 py-2">
                                {{ $course->classe->title }}
                            </td>
                            <td class="px-4 py-2">
                                {{ $course->name }}
                            </td>
                            <td class="px-4 py-2">
                                {{ $course->code }}
                            </td>
                            <td class="px-4 py-2">
                                {{ $course->description }}
                            </td>
                            <td class="px-4 py-2 text-center space-x-2">
                                <a href="{{ route('courses.edit', $course->id) }}"
                                    class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                                    Edit
                                </a>

                                <form action="{{ route('courses.destroy', $course->id) }}"
                                    method="POST"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr class="border-t">
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
