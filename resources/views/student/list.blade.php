<x-layouts.app title="Students">

    <!-- Page Heading -->
    <h1>Students</h1>

    <!-- Create Student Button -->
    <a
        href="{{ route('students.create') }}"
        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition cursor-pointer"
    >
        Create Student
    </a>

    <!-- Search Students -->
    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <!-- Student Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <!-- Students will be loaded using Fetch API -->
        </tbody>
    </table>

    <!-- Pagination -->
    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>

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
                        <td colspan="5">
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
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            data.students.forEach(student => {

                studentTableRows += `
                    <tr>
                        <td>${escapeHtml(student.id)}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>

                        <td>
                            <a href="/students/${encodeURIComponent(student.id)}">
                                View
                            </a>

                            <a href="/students/${encodeURIComponent(student.id)}/edit">
                                Edit
                            </a>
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
