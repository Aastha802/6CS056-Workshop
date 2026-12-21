@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center"><div><h1 class="text-2xl font-bold text-gray-900">Students</h1><p class="mt-1 text-sm text-gray-500">Manage and search your students.</p></div><a href="{{ route('students.create') }}" class="rounded-md bg-blue-600 px-5 py-2.5 text-center font-medium text-white hover:bg-blue-700">Add Student</a></div>

<div class="mb-6 rounded-xl border border-gray-200 bg-white p-4 shadow-sm"><label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">Search Students</label><input type="search" id="student-search" placeholder="Search by student name..." class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"></div>

<div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
<table class="w-full min-w-[650px] text-left text-sm [&_th]:bg-gray-100 [&_th]:px-4 [&_th]:py-3 [&_th]:font-semibold [&_th]:text-gray-700 [&_td]:border-t [&_td]:border-gray-200 [&_td]:px-4 [&_td]:py-3 [&_tbody_tr:hover]:bg-gray-50">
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
</div>

<div class="mt-5 flex flex-wrap items-center justify-center gap-4"><button id="previous-page" disabled class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-40">Previous</button><span id="page-info" class="text-sm font-medium text-gray-600">Page 1</span><button id="next-page" disabled class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-40">Next</button></div>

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
                    <a class="mr-2 font-medium text-blue-600 hover:text-blue-800" href="/students/${student.id}">View</a>
                    <a class="font-medium text-indigo-600 hover:text-indigo-800" href="/students/${student.id}/edit">Edit</a>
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
