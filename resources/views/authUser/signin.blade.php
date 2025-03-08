<x-layout-public>
    <form action="{{ route('authUser.login') }}" method="POST">
        @csrf

        <h2>Sign In to Your Personal Account</h2>

        <label for="email">Email:</label>
        <input
                type="email"
                name="email"
                required
                value= {{ old('email') }}
        >

        <label for="password">Enter password:</label>
        <input
                type="password"
                name="password"
                required
        >

        <button type="submit" class="btn">Log in</button>

        <!-- validation errors -->
        @if($errors->any())
            <ul class="px-4 py-2 bg-red-100">
                @foreach($errors->all() as $error)
                    <li class="my-2.text-red-500">{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    </form>
</x-layout-public>
