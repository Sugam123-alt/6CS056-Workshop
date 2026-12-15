<x-layouts.app title="Student Details">
    <h1>Student Details</h1>

    <p><strong>ID:</strong> {{ $student->id }}</p>
    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone:</strong> {{ $student->phone }}</p>
    <p><strong>Address:</strong> {{ $student->address }}</p>
    <p><strong>Date of Birth:</strong> {{ $student->date_of_birth?->format('d M Y') }}</p>
    <p><strong>Age:</strong> {{ $student->age ?? 'Not available' }}</p>

    <a
        href="{{ route('students.edit', $student) }}"
        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition cursor-pointer"
    >
        Edit Student
    </a>

    <a href="{{ route('students.index') }}">Back to Students</a>
</x-layouts.app>
