<x-app-layout>
    <div class="max-w-7xl mx-auto p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Students</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex flex-col gap-4 mb-4 md:flex-row md:items-center md:justify-between">
            <a href="{{ route('students.create') }}"
                class="inline-flex w-fit bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                + Add New Student
            </a>

            <form method="GET" action="{{ route('students.index') }}" class="flex flex-col gap-2 sm:flex-row">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by student name, surname, ID, phone, or address"
                    class="w-full sm:w-80 rounded border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none"
                >
                <div class="flex gap-2">
                    <button type="submit" class="rounded bg-yellow-400 px-4 py-2 text-white hover:bg-yellow-400">
                        Search
                    </button>
                    <a href="{{ route('students.index') }}" class="rounded bg-red-500 px-4 py-2 text-white hover:bg-red-600">
                        Clear
                    </a>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto mt-4">
            <table class="min-w-full border border-gray-200 rounded-lg">
                <!-- HEADER -->
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left">Title</th>
                        <th class="px-4 py-2 text-left">Name</th>
                        <th class="px-4 py-2 text-left">Surname</th>
                        <th class="px-4 py-2 text-left">Cellphone</th>
                        <th class="px-4 py-2 text-left">ID Number</th>
                        <th class="px-4 py-2 text-left">Address</th>
                        <th class="px-4 py-2 text-center">Actions</th>
                    </tr>
                </thead>
                <!-- BODY -->
                <tbody>
                    @forelse($students as $student)
                        <tr class="border-t hover:bg-gray-100">
                            <td class="px-4 py-2">{{ $student->title }}</td>
                            <td class="px-4 py-2">{{ $student->name }}</td>
                            <td class="px-4 py-2">{{ $student->surname }}</td>
                            <td class="px-4 py-2">{{ $student->cellphone }}</td>
                            <td class="px-4 py-2">{{ $student->idnumber }}</td>
                            <td class="px-4 py-2">{{ $student->address }}</td>

                            <td class="px-4 py-2 text-center space-x-2">
                                <a href="{{ route('students.edit', $student->id) }}"
                                    class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                                    Edit
                                </a>

                                <form action="{{ route('students.destroy', $student->id) }}"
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
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                No students found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
