<x-layouts.app title="Student Details">

    <div class="space-y-6">

        {{-- Page Heading --}}
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                Student Details
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                View the information and personal details of this student.
            </p>
        </div>

        {{-- Student Information Card --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

            <div class="mb-6 border-b border-gray-200 pb-4">
                <h2 class="text-lg font-semibold text-gray-900">
                    Personal Information
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Student ID: {{ $student->id }}
                </p>
            </div>

            {{-- Student Details Grid --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Student ID
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $student->id }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Name
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $student->name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Email
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900 break-words">
                        {{ $student->email }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Phone
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $student->phone }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Address
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $student->address }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Date of Birth
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $student->date_of_birth?->format('d M Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Age
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $student->age ?? 'Not available' }}
                    </p>
                </div>

            </div>

            {{-- Action Buttons --}}
            <div class="mt-8 flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row">

                <a
                    href="{{ route('students.index') }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                >
                    Back to Students
                </a>

                <a
                    href="{{ route('students.edit', $student) }}"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700"
                >
                    Edit Student
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
