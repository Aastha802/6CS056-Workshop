@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center"><div><h1 class="text-2xl font-bold text-gray-900">Courses</h1><p class="mt-1 text-sm text-gray-500">Manage and search your courses.</p></div><a href="{{ route('courses.create') }}" class="rounded-md bg-blue-600 px-5 py-2.5 text-center font-medium text-white hover:bg-blue-700">Add Course</a></div>

<div class="mb-6 rounded-xl border border-gray-200 bg-white p-4 shadow-sm"><label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">Search Courses</label><input type="search" id="course-search" placeholder="Search by course name..." class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"></div>

<div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
<table class="w-full min-w-[700px] text-left text-sm [&_th]:bg-gray-100 [&_th]:px-4 [&_th]:py-3 [&_th]:font-semibold [&_th]:text-gray-700 [&_td]:border-t [&_td]:border-gray-200 [&_td]:px-4 [&_td]:py-3 [&_tbody_tr:hover]:bg-gray-50">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody id="course-results">
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->duration }}</td>
                <td>{{ $course->fee }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                <td>
                    <a class="mr-2 font-medium text-blue-600 hover:text-blue-800" href="{{ route('courses.show', $course) }}">View</a>
                    <a class="mr-2 font-medium text-indigo-600 hover:text-indigo-800" href="{{ route('courses.edit', $course) }}">Edit</a>
                    <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded bg-red-600 px-3 py-1 text-white hover:bg-red-700">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7">No courses found.</td></tr>
        @endforelse
    </tbody>
</table>
</div>

<script>
const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');

let searchTimeout;
let controller = null;

async function searchCourses(search) {
    if (controller) controller.abort();
    controller = new AbortController();

    const params = new URLSearchParams({search: search});

    try {
        const response = await fetch(
            `{{ route('courses.search') }}?${params}`,
            {
                headers: {'Accept': 'application/json'},
                signal: controller.signal
            }
        );

        if (!response.ok) throw new Error('Server error');

        const courses = await response.json();
        courseResults.innerHTML = '';

        if (courses.length === 0) {
            courseResults.innerHTML = '<tr><td colspan="7">No courses found.</td></tr>';
            return;
        }

        courses.forEach(course => {
            const row = document.createElement('tr');

            const values = [
                course.id,
                course.name,
                course.duration,
                Number(course.fee).toFixed(2),
                course.difficulty,
                course.is_active ? 'Active' : 'Inactive'
            ];

            values.forEach(value => {
                const cell = document.createElement('td');
                cell.textContent = value ?? '';
                row.appendChild(cell);
            });

            const actions = document.createElement('td');
            actions.innerHTML = `
                <a class="mr-2 font-medium text-blue-600 hover:text-blue-800" href="/courses/${course.id}">View</a>
                <a class="font-medium text-indigo-600 hover:text-indigo-800" href="/courses/${course.id}/edit">Edit</a>
            `;
            row.appendChild(actions);
            courseResults.appendChild(row);
        });

    } catch (error) {
        if (error.name === 'AbortError') return;
        console.error(error);
        courseResults.innerHTML =
            '<tr><td colspan="7">Something went wrong. Please try again.</td></tr>';
    }
}

searchInput.addEventListener('input', function () {
    clearTimeout(searchTimeout);
    const search = this.value;
    searchTimeout = setTimeout(() => searchCourses(search), 300);
});
</script>
@endsection
