<x-layout>

    <h1>Login</h1>

    <form action="{{ route('login') }}" method="post">
        @csrf
        <label for="email">Email</label>
        <input type="email" name="email" value="{{ old('email') }}">

        <label for="password">Password</label>
        <input type="password" name="password" id="password">

        <label for="">
            <input type="checkbox" name="remember"{{ old('remember') == 'on' ? ' checked' : '' }}>Remember me
        </label>
        <div>
            <button type="submit">Login</button>
        </div>
    </form>

</x-layout>
