@extends('layouts.app')

@section('title', 'Students')

@section('content')
<h1>Students</h1>

<a href="{{ route('students.create') }}">Create Student</a>

<br><br>

<label for="student-search">Search Students</label>
<input type="search" id="student-search" placeholder="Search by student name...">

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id="student-results">
        <tr>
            <td colspan="5">Loading students...</td>
        </tr>
    </tbody>
</table>

<br>

<button id="previous-page" disabled>Previous</button>
<span id="page-info">Page 1</span>
<button id="next-page" disabled>Next</button>

<script>
const searchInput = document.querySelector('#student-search');
const studentResults = document.querySelector('#student-results');
const previousButton = document.querySelector('#previous-page');
const nextButton = document.querySelector('#next-page');
const pageInfo = document.querySelector('#page-info');

let currentPage = 1;
let lastPage = 1;
let searchTimeout;
let controller = null;

async function loadStudents(page = 1) {
    if (controller) controller.abort();
    controller = new AbortController();

    const params = new URLSearchParams({
        search: searchInput.value,
        page: page
    });

    try {
        const response = await fetch(
            `{{ route('students.data') }}?${params}`,
            {
                headers: {'Accept': 'application/json'},
                signal: controller.signal
            }
        );

        if (!response.ok) throw new Error('Server error');

        const data = await response.json();

        currentPage = data.current_page;
        lastPage = data.last_page;

        studentResults.innerHTML = '';

        if (data.students.length === 0) {
            studentResults.innerHTML =
                '<tr><td colspan="5">No students found.</td></tr>';
        } else {
            data.students.forEach(student => {
                const row = document.createElement('tr');

                [student.id, student.name, student.email, student.phone]
                    .forEach(value => {
                        const cell = document.createElement('td');
                        cell.textContent = value ?? '';
                        row.appendChild(cell);
                    });

                const actions = document.createElement('td');
                actions.innerHTML = `
                    <a href="/students/${student.id}">View</a>
                    <a href="/students/${student.id}/edit">Edit</a>
                `;

                row.appendChild(actions);
                studentResults.appendChild(row);
            });
        }

        pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;
        previousButton.disabled = currentPage <= 1;
        nextButton.disabled = currentPage >= lastPage;

    } catch (error) {
        if (error.name === 'AbortError') return;

        console.error(error);
        studentResults.innerHTML =
            '<tr><td colspan="5">Something went wrong. Please try again.</td></tr>';
    }
}

searchInput.addEventListener('input', function () {
    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        loadStudents(1);
    }, 300);
});

previousButton.addEventListener('click', function () {
    if (currentPage > 1) loadStudents(currentPage - 1);
});

nextButton.addEventListener('click', function () {
    if (currentPage < lastPage) loadStudents(currentPage + 1);
});

document.addEventListener('DOMContentLoaded', function () {
    loadStudents(1);
});
</script>
@endsection
