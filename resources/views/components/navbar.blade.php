<nav class="bg-gray-900 text-white px-4 py-4">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 md:flex-row">
        <a href="{{ route('courses.index') }}" class="text-2xl font-bold">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center justify-center gap-3">
            @guest
                <a href="{{ route('register') }}"
                   class="rounded-md px-4 py-2 hover:bg-gray-700">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="rounded-md px-4 py-2 hover:bg-gray-700">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-4 py-2 hover:bg-gray-700">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="rounded-md px-4 py-2 hover:bg-gray-700">
                    Students
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-md bg-red-600 px-4 py-2 hover:bg-red-700">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
