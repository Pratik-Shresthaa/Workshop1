

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-7xl mx-auto px-6 py-10">

        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Student Management
                </h1>
                <p class="text-gray-500 mt-2">
                    Manage your training institute students.
                </p>
            </div>

            <a href="{{ route('students.create') }}"
               class="bg-blue-600 text-white px-5 py-3 rounded-lg hover:bg-blue-700 transition">
                + Add Student
            </a>
        </div>

        <!-- Student Table -->
        <div class="bg-white rounded-xl shadow overflow-hidden">

            <div class="p-6 border-b">
                <h2 class="text-xl font-semibold text-gray-800">
                    All Students
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="p-4">ID</th>
                            <th class="p-4">Name</th>
                            <th class="p-4">Email</th>
                            <th class="p-4">Phone</th>
                            <th class="p-4">Courses</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">

                        @forelse($students as $student)
                            <tr class="hover:bg-gray-50">

                                <td class="p-4">
                                    {{ $student->id }}
                                </td>

                                <td class="p-4 font-medium text-gray-800">
                                    {{ $student->name }}
                                </td>

                                <td class="p-4 text-gray-600">
                                    {{ $student->email }}
                                </td>

                                <td class="p-4 text-gray-600">
                                    {{ $student->phone }}
                                </td>

                                <td class="p-4">
                                    @forelse($student->courses as $course)
                                        <span class="inline-block bg-blue-100 text-blue-700 px-2 py-1 rounded text-sm mr-1 mb-1">
                                            {{ $course->course_name }}
                                        </span>
                                    @empty
                                        <span class="text-gray-400">
                                            No courses
                                        </span>
                                    @endforelse
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-gray-500">
                                    No students found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

            <!-- Pagination -->
            <div class="p-5">
                {{ $students->links() }}
            </div>

        </div>

        <div class="mt-6 text-sm text-gray-500">
            Total students: {{ $students->total() }}
        </div>

    </div>

</body>
</html>
