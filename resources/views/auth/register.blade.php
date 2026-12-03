
<x-layouts.app title="Register">
    <h1>Register</h1>

    <form action="/register" method="POST">
        @csrf

        <div>
            <label>Name</label>
            <input type="text" name="name"
                   value="{{ old('name') }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email"
                   value="{{ old('email') }}" required>
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Confirm Password</label>
            <input type="password"
                   name="password_confirmation" required>
        </div>

        <button type="submit">Register</button>
    </form>

    <a href="/login">Already have an account?</a>
</x-layouts.app>
