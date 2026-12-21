@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <div class="mx-auto w-full max-w-2xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <h1 class="mb-6 text-2xl font-bold text-gray-900">
            Create Course
        </h1>

        @include('partials.errors')

        <form action="{{ route('courses.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-gray-700">
                    Course Name
                </label>
                <input type="text" id="name" name="name"
                       value="{{ old('name') }}"
                       class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-medium text-gray-700">
                    Description
                </label>
                <textarea id="description" name="description" rows="4"
                          class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="duration" class="mb-2 block text-sm font-medium text-gray-700">
                    Duration (Days)
                </label>
                <input type="number" id="duration" name="duration" min="1"
                       value="{{ old('duration') }}"
                       class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div>
                <label for="fee" class="mb-2 block text-sm font-medium text-gray-700">
                    Fee
                </label>
                <input type="number" id="fee" name="fee" min="0" step="0.01"
                       value="{{ old('fee') }}"
                       class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div>
                <label for="difficulty" class="mb-2 block text-sm font-medium text-gray-700">
                    Difficulty
                </label>
                <select id="difficulty" name="difficulty"
                        class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
                    <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1"
                       {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <label for="is_active" class="text-sm font-medium text-gray-700">
                    Active
                </label>
            </div>

            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                <button type="submit"
                        class="rounded-md bg-blue-600 px-5 py-2.5 text-center font-medium text-white hover:bg-blue-700">
                    Create Course
                </button>

                <a href="{{ route('courses.index') }}"
                   class="rounded-md border border-gray-300 px-5 py-2.5 text-center font-medium text-gray-700 hover:bg-gray-100">
                    Back to Courses
                </a>
            </div>
        </form>
    </div>
@endsection
