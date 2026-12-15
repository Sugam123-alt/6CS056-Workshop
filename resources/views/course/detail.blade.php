<x-layouts.app title="Course Details">

    <div class="space-y-6">

        {{-- Page Heading --}}
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                Course Details
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                View the information and details of this course.
            </p>
        </div>

        {{-- Course Information Card --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

            <div class="mb-6 border-b border-gray-200 pb-4">
                <h2 class="text-lg font-semibold text-gray-900">
                    Course Information
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Course ID: {{ $course->id }}
                </p>
            </div>

            {{-- Course Details Grid --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <p class="text-sm font-medium text-gray-500">Course ID</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->id }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Course Name</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->name }}
                    </p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-sm font-medium text-gray-500">Description</p>
                    <p class="mt-1 text-base text-gray-900">
                        {{ $course->description }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Duration</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->duration }} weeks
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Fee</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ number_format($course->fee, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Difficulty</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->difficulty }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Active Status</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->is_active ? 'Yes' : 'No' }}
                    </p>
                </div>

            </div>

            {{-- Action Buttons --}}
            <div class="mt-8 flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row">

                <a
                    href="{{ route('courses.index') }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                >
                    Back to Courses
                </a>

                <a
                    href="{{ route('courses.edit', $course) }}"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700"
                >
                    Edit Course
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
