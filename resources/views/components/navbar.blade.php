<nav class="bg-gray-900 text-white px-4 py-4 sm:px-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <!-- Application Brand -->
        <a href="{{ url('/') }}"
           class="text-xl font-bold hover:text-gray-300 transition">
            Training Institute
        </a>

        <!-- Navigation Links -->
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-4">

            @guest
                <a href="{{ route('register') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700 transition">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700 transition">
                    Login
                </a>
            @endguest

            @auth
                <!-- Students Link -->
                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md transition
                   {{ request()->routeIs('students.*')
                       ? 'bg-blue-600 text-white'
                       : 'hover:bg-gray-700 text-gray-200' }}">
                    Students
                </a>

                <!-- Courses Link -->
                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md transition
                   {{ request()->routeIs('courses.*')
                       ? 'bg-blue-600 text-white'
                       : 'hover:bg-gray-700 text-gray-200' }}">
                    Courses
                </a>

                <!-- Logout Form -->
                <form action="{{ route('logout') }}" method="POST"
                      class="inline">
                    @csrf

                    <button type="submit"
                            class="px-3 py-2 rounded-md bg-red-600
                            hover:bg-red-700 text-white transition cursor-pointer">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
