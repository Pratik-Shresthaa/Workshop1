
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-3xl mx-auto py-10 px-6">

    <div class="bg-white p-8 rounded-xl shadow">

        <h1 class="text-2xl font-bold mb-6">
            Add New Student
        </h1>

        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-2 font-medium">Full Name</label>
                <input type="text" name="name"
                    value="{{ old('name') }}"
                    class="w-full border rounded-lg p-3"
                    required>
                @error('name')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-medium">Email</label>
                <input type="email" name="email"
                    value="{{ old('email') }}"
                    class="w-full border rounded-lg p-3"
                    required>
                @error('email')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-medium">Phone</label>
                <input type="text" name="phone"
                    value="{{ old('phone') }}"
                    class="w-full border rounded-lg p-3"
                    required>
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-medium">Address</label>
                <textarea name="address"
                    class="w-full border rounded-lg p-3">{{ old('address') }}</textarea>
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-medium">Date of Birth</label>
                <input type="date" name="date_of_birth"
                    value="{{ old('date_of_birth') }}"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-3 rounded-lg hover:bg-blue-700">
                    Save Student
                </button>

                <a href="{{ route('students.index') }}"
                    class="bg-gray-200 px-5 py-3 rounded-lg hover:bg-gray-300">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>
