@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<h1>Courses</h1>

<a href="{{ route('courses.create') }}">Create Course</a>

<br><br>

<label for="course-search">Search Courses</label>
<input type="search" id="course-search" placeholder="Search by course name...">

<table border="1" cellpadding="10">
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
                    <a href="{{ route('courses.show', $course) }}">View</a>
                    <a href="{{ route('courses.edit', $course) }}">Edit</a>
                    <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7">No courses found.</td></tr>
        @endforelse
    </tbody>
</table>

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
                <a href="/courses/${course.id}">View</a>
                <a href="/courses/${course.id}/edit">Edit</a>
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
