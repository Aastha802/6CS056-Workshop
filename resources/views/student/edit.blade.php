@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="mx-auto w-full max-w-2xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <h1 class="mb-6 text-2xl font-bold text-gray-900">
            Edit Student
        </h1>

        @include('partials.errors')

        <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-gray-700">Name</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name', $student->name) }}"
                       class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email', $student->email) }}"
                       class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div>
                <label for="phone" class="mb-2 block text-sm font-medium text-gray-700">Phone</label>
                <input type="text" id="phone" name="phone"
                       value="{{ old('phone', $student->phone) }}"
                       class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div>
                <label for="address" class="mb-2 block text-sm font-medium text-gray-700">Address</label>
                <textarea id="address" name="address" rows="4"
                          class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">{{ old('address', $student->address) }}</textarea>
            </div>

            <div>
                <label for="date_of_birth" class="mb-2 block text-sm font-medium text-gray-700">Date of Birth</label>
                <input type="date" id="date_of_birth" name="date_of_birth"
                       value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
                       class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                <button type="submit"
                        class="rounded-md bg-blue-600 px-5 py-2.5 text-center font-medium text-white hover:bg-blue-700">
                    Update Student
                </button>

                <a href="{{ route('students.index') }}"
                   class="rounded-md border border-gray-300 px-5 py-2.5 text-center font-medium text-gray-700 hover:bg-gray-100">
                    Back to Students
                </a>
            </div>
        </form>
    </div>
@endsection
