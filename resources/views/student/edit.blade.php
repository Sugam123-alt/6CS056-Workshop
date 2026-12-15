<x-layouts.app title="Edit Student">

    <div class="mx-auto max-w-3xl rounded-lg bg-white p-6 shadow-sm sm:p-8">

        <h1 class="mb-6 text-2xl font-semibold text-gray-900">
            Edit Student
        </h1>

        <form
            action="{{ route('students.update', $student) }}"
            method="POST"
            class="space-y-4"
        >

            @csrf
            @method('PUT')

            <x-students.form :student="$student" />

            <div class="flex items-center gap-3 pt-2">

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition cursor-pointer"
                >
                    Update Student
                </button>

                <a
                    href="{{ route('students.show', $student) }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 transition"
                >
                    Cancel
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>
