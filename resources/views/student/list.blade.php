<x-layouts.app title="Students">

    <div class="space-y-6">

        <!-- Page Heading -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Students
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Manage and view all registered students.
                </p>
            </div>

            <!-- Create Student Button -->
            <a
                href="{{ route('students.create') }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 cursor-pointer"
            >
                + Create Student
            </a>

        </div>

        <!-- Student Listing Panel -->
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

            <!-- Search Students -->
            <div class="mb-6">
                <label
                    for="student-search"
                    class="mb-2 block text-sm font-medium text-gray-700"
                >
                    Search Students
                </label>

                <input
                    type="search"
                    id="student-search"
                    placeholder="Search students..."
                    class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
                >
            </div>

            <!-- Student Table -->
            <div class="overflow-x-auto">

                <table class="w-full min-w-[700px] text-left text-sm">

                    <thead class="bg-gray-100 text-xs uppercase text-gray-600">

                        <tr>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                ID
                            </th>

                            <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                Name
                            </th>

                            <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                Email
                            </th>

                            <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                Phone
                            </th>

                            <th class="px-4 py-3 font-semibold whitespace-nowrap">
                                Actions
                            </th>
                        </tr>

                    </thead>

                    <tbody
                        id="student-table-body"
                        class="divide-y divide-gray-200 text-gray-700"
                    >
                        <!-- Students will be loaded using Fetch API -->
                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            <div
                id="student-pagination"
                class="mt-6 flex flex-col items-center justify-between gap-4 border-t border-gray-200 pt-4 sm:flex-row"
            >

                <span
                    id="student-page"
                    class="text-sm text-gray-600"
                >
                    Page 1
                </span>

                <div class="flex items-center gap-2">

                    <button
                        type="button"
                        id="student-previous"
                        disabled
                        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Previous
                    </button>

                    <button
                        type="button"
                        id="student-next"
                        disabled
                        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Next
                    </button>

                </div>

            </div>

        </div>

    </div>


    <script>

        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        const searchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');

        // Escape HTML to safely display student information
        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        // Load students using Fetch API
        async function loadStudents(page = 1) {

            // Abort previous request
            if (studentController) {
                studentController.abort();
            }

            // Create new AbortController
            studentController = new AbortController();

            const search = searchInput.value;

            // Build URL parameters
            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `{{ route('students.data') }}?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                // Check response status
                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                // Convert response to JSON
                const data = await response.json();

                // Render students
                studentTableBody.innerHTML = renderStudents(data);

                // Update pagination state
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                // Update pagination controls
                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Handle cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-red-600">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Render student records
        function renderStudents(data) {

            let studentTableRows = '';

            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;
            }

            data.students.forEach(student => {

                studentTableRows += `
                    <tr class="transition hover:bg-gray-50">

                        <td class="px-4 py-4 whitespace-nowrap">
                            ${escapeHtml(student.id)}
                        </td>

                        <td class="px-4 py-4 font-medium text-gray-900 whitespace-nowrap">
                            ${escapeHtml(student.name)}
                        </td>

                        <td class="px-4 py-4 whitespace-nowrap">
                            ${escapeHtml(student.email)}
                        </td>

                        <td class="px-4 py-4 whitespace-nowrap">
                            ${escapeHtml(student.phone)}
                        </td>

                        <td class="px-4 py-4 whitespace-nowrap">

                            <div class="flex items-center gap-3">

                                <a
                                    href="/students/${encodeURIComponent(student.id)}"
                                    class="font-medium text-blue-600 hover:text-blue-800"
                                >
                                    View
                                </a>

                                <a
                                    href="/students/${encodeURIComponent(student.id)}/edit"
                                    class="font-medium text-green-600 hover:text-green-800"
                                >
                                    Edit
                                </a>

                            </div>

                        </td>

                    </tr>
                `;
            });

            return studentTableRows;
        }

        // Update pagination controls
        function updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        ) {

            previousButton.disabled = currentStudentPage === 1;

            nextButton.disabled =
                currentStudentPage === lastStudentPage;

            document.querySelector('#student-page').textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        // Load first page when page opens
        document.addEventListener('DOMContentLoaded', function() {
            loadStudents(1);
        });

        // Next button
        nextButton.addEventListener('click', function() {

            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }

        });

        // Previous button
        previousButton.addEventListener('click', function() {

            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }

        });

        // Debounced student search
        searchInput.addEventListener('input', function() {

            // Cancel previous timeout
            clearTimeout(studentSearchTimeout);

            // Start new timeout
            studentSearchTimeout = setTimeout(function() {

                // Search always starts from page 1
                loadStudents(1);

            }, 300);

        });

    </script>

</x-layouts.app>
