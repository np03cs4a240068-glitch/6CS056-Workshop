<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students...">
    </div>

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
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" class="btn" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn">Next</button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentBody = document.querySelector('#student-table-body');

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `<tr><td colspan="5">No students found.</td></tr>`;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            let rows = '';

            data.students.forEach(student => {
                rows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                            <form action="/students/${student.id}" method="POST" class="inlineform"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            });

            return rows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value;

            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            const params = new URLSearchParams({ search: search, page: page });

            try {
                const response = await fetch(`/students/data?${params}`, {
                    signal: studentController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const data = await response.json();

                studentBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                studentBody.innerHTML =
                    `<tr><td colspan="5">Failed to load students. Please try again.</td></tr>`;
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>
