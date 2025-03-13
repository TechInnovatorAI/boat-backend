<x-public-layout>
    <div class="">
        <div class="grid place-items-center">
            <h2 class="inline-block">SignIn</h2>

            <form
                    action="{{ route('authUser.login') }}"
                    method="POST"
                    class="grid gap-2 w-full max-w-xs mt-5"
            >
                @csrf

                <label for="email" class="block text-center">Email</label>
                <input
                        type="email"
                        class="py-2 p-3"
                        name="email"
                        required
                        value={{ old('email') }}
                >
                <label for="password:" class="block text-center">Password</label>
                <input
                        type="password"
                        class="py-2 px-3"
                        name="password"
                        required
                >

                <button type="submit" class="btn mt-6">Log in</button>
                <!-- validation errors -->
                @if($errors->any())
                    <ul class="px-4 py-2 bg-red-100">
                        @foreach($errors->all() as $error)
                            <li class="my-2.text-red-500">{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </form>
        </div>
    </div>

</x-public-layout>
