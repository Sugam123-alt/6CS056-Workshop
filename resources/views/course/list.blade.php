<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a
        href="{{ route('courses.create') }}"
        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition cursor-pointer"
    >
        Create Course
    </a>

    {{-- Course Search --}}
    <div class="form-group">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    {{-- Courses Table --}}
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">

            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>

                        <a href="{{ route('courses.edit', $course) }}">Edit</a>

                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse

        </tbody>
    </table>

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
                            <td colspan="7">No courses found.</td>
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
                        <td colspan="7">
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
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHTML(course.name)}</td>
                    <td>${course.duration} weeks</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHTML(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>

                    <td>
                        <a href="/courses/${course.id}">View</a>

                        <a href="/courses/${course.id}/edit">Edit</a>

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
                                class="inline-flex items-center justify-center rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 transition cursor-pointer"
                            >
                                Delete
                            </button>
                        </form>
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
