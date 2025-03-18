<x-admin-layout>

    <!-- header row -->
    <section class="mt-5 px-6">

        @if (session('status'))
            <div class="text-green-500">{{ session('status') }}></div>
        @endif
        <div class="">
            <a href="{{ url('users/'.$user->id) }}" class="">< Back</a>
            <h2 class="">User: {{ $user->name }}</h2>
        </div>
    </section>
    <section>
        <!-- Form -->
        <div class="">
            <div class=" ">
                <div class="px-6">
                    <div class="border border-gray-200 p-2">
                        <form class="" action="{{ url('users/'.$user->id.'/add-roles') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                @error('permission')
                                <span>{{ $message }}</span>
                                @enderror

                                <label class="" for="">Permissions</label>
                                <div class="mb-3">
                                    @foreach($roles as $role)
                                        <div class="col-md-2 p-5">
                                            <label for="">
                                                <input
                                                        type="checkbox"
                                                        name="role[]"
                                                        value="{{ $role->name }}"
                                                        {{ in_array($role->id, $userRoles) ? 'checked':'' }}
                                                />
                                                {{ $role->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="submit" class="btn">Update</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-admin-layout>

