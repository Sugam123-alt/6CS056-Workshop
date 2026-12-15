<x-layouts.app title="Courses">

    <div class="space-y-6">

        {{-- Page Heading --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                    Courses
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    View, search, and manage available courses.
                </p>
            </div>

            <a
                href="{{ route('courses.create') }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                Create Course
            </a>
        </div>

        {{-- Courses Card --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            {{-- Course Search --}}
            <div class="border-b border-gray-200 p-4 sm:p-6">
                <label
                    for="course-search"
                    class="mb-2 block text-sm font-medium text-gray-700"
                >
                    Search Courses
                </label>

                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500 sm:max-w-md"
                >
            </div>

            {{-- Courses Table --}}
            <div class="overflow-x-auto">
                <table class="min-w-[800px] w-full divide-y divide-gray-200 text-sm">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                                ID
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                                Name
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                                Duration
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                                Fee
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                                Difficulty
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                                Active
                            </th>

                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody
                        id="course-results"
                        class="divide-y divide-gray-200 bg-white"
                    >

                        @forelse($courses as $course)
                            <tr class="transition hover:bg-gray-50">

                                <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                                    {{ $course->id }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 font-medium text-gray-900">
                                    {{ $course->name }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                                    {{ $course->duration }} weeks
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                                    {{ number_format($course->fee, 2) }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                                    {{ $course->difficulty }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    @if($course->is_active)
                                        <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">
                                            Yes
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                            No
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <a
                                            href="{{ route('courses.show', $course) }}"
                                            class="text-sm font-medium text-blue-600 hover:text-blue-800"
                                        >
                                            View
                                        </a>

                                        <a
                                            href="{{ route('courses.edit', $course) }}"
                                            class="text-sm font-medium text-indigo-600 hover:text-indigo-800"
                                        >
                                            Edit
                                        </a>

                                        <x-delete-form :action="route('courses.destroy', $course)" />
                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td
                                    colspan="7"
                                    class="px-6 py-10 text-center text-sm text-gray-500"
                                >
                                    No courses found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>

    </div>

    {{-- JavaScript --}}
    <script>

        const searchInput = document.querySelector('#course-search');

        const courseResults = document.querySelector('#course-results');

        let searchTimeout;

        let courseController = null;

        // Search courses using Fetch API
        async function searchCourses(search) {

            // Abort previous request
            if (courseController) {
                courseController.abort();
            }

            // Create a new AbortController
            courseController = new AbortController();

            // Build URL with search parameter
            const params = new URLSearchParams({
                search: search
            });

            const url = `{{ route('courses.search') }}?${params.toString()}`;

            try {

                // Send Fetch request
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: courseController.signal
                });

                // Check response status
                if (!response.ok) {
                    throw new Error('Failed to load courses.');
                }

                // Convert response into JSON
                const courses = await response.json();

                // Clear existing table rows
                courseResults.innerHTML = '';

                // Display message if no courses found
                if (courses.length === 0) {

                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;

                    return;
                }

                // Display matching courses
                courses.forEach(course => {
                    courseResults.innerHTML += buildTableRow(course);
                });

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-sm text-red-600">
                            Error loading courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Build HTML table row
        function buildTableRow(course) {

            const csrfToken = @json(csrf_token());

            return `
                <tr class="transition hover:bg-gray-50">

                    <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                        ${course.id}
                    </td>

                    <td class="whitespace-nowrap px-6 py-4 font-medium text-gray-900">
                        ${escapeHTML(course.name)}
                    </td>

                    <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                        ${course.duration} weeks
                    </td>

                    <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                        ${Number(course.fee).toFixed(2)}
                    </td>

                    <td class="whitespace-nowrap px-6 py-4 text-gray-600">
                        ${escapeHTML(course.difficulty)}
                    </td>

                    <td class="whitespace-nowrap px-6 py-4">
                        ${
                            course.is_active
                                ? '<span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">Yes</span>'
                                : '<span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">No</span>'
                        }
                    </td>

                    <td class="whitespace-nowrap px-6 py-4">
                        <div class="flex items-center gap-2">

                            <a
                                href="/courses/${course.id}"
                                class="text-sm font-medium text-blue-600 hover:text-blue-800"
                            >
                                View
                            </a>

                            <a
                                href="/courses/${course.id}/edit"
                                class="text-sm font-medium text-indigo-600 hover:text-indigo-800"
                            >
                                Edit
                            </a>

                            <form
                                action="/courses/${course.id}"
                                method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this record?')"
                            >
                                <input
                                    type="hidden"
                                    name="_token"
                                    value="${csrfToken}"
                                >

                                <input
                                    type="hidden"
                                    name="_method"
                                    value="DELETE"
                                >

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-red-700"
                                >
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>
            `;
        }

        // Escape HTML to prevent HTML injection
        function escapeHTML(value) {

            const element = document.createElement('div');

            element.textContent = value ?? '';

            return element.innerHTML;
        }

        // Debouncing
        searchInput.addEventListener('input', function() {

            // Clear previous timeout
            clearTimeout(searchTimeout);

            // Wait 300 milliseconds before searching
            searchTimeout = setTimeout(() => {

                searchCourses(this.value);

            }, 300);

        });

    </script>

</x-layouts.app>
