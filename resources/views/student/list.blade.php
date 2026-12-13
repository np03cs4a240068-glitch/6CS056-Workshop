<x-layouts.app>
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="text-sm text-gray-500">View, add, edit and remove students.</p>
        </div>
        <a href="/students/create"
           class="inline-block text-center bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-700">
            Create Student
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-100 px-4 py-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-x-auto">
        <table class="w-full min-w-[600px] text-left text-sm">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-semibold">ID</th>
                    <th class="px-4 py-3 font-semibold">Name</th>
                    <th class="px-4 py-3 font-semibold">Email</th>
                    <th class="px-4 py-3 font-semibold">Phone</th>
                    <th class="px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $student->id }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $student->name }}</td>
                        <td class="px-4 py-3">{{ $student->email }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $student->phone }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3 whitespace-nowrap">
                                <a href="/students/{{ $student->id }}" class="text-blue-600 hover:underline">View</a>
                                <a href="/students/{{ $student->id }}/edit" class="text-blue-600 hover:underline">Edit</a>

                                <form action="/students/{{ $student->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline cursor-pointer">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>