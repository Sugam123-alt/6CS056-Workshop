<x-layouts.app title="Login">

    <div class="flex min-h-[60vh] items-center justify-center px-4 py-8">

        {{-- Login Card --}}
        <div class="w-full max-w-md rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            {{-- Heading --}}
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                    Welcome Back
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Login to your Training Institute account.
                </p>
            </div>

            {{-- Login Form --}}
            <form action="/login" method="POST" class="space-y-5">

                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-gray-700">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter your email"
                    >

                    @error('email')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-gray-700">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter your password"
                    >

                    @error('password')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Login Button --}}
                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer"
                >
                    Login
                </button>

            </form>

            {{-- Register Link --}}
            <div class="mt-6 border-t border-gray-200 pt-5 text-center">
                <p class="text-sm text-gray-600">
                    Don't have an account?

                    <a
                        href="/register"
                        class="font-medium text-blue-600 hover:text-blue-800"
                    >
                        Create an account
                    </a>
                </p>
            </div>

        </div>

    </div>

</x-layouts.app>
