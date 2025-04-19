<x-admin-layout>

    <!-- header row -->
    <section class="mt-5 px-6">

        @if (session('status'))
            <div class="text-green-500">{{ session('status') }}></div>
        @endif
        <div class="">
            <a href="{{ url('roles/'.$role->id) }}" class="">< Back</a>
            <h2 class="">Role: {{ $role->name }}</h2>
        </div>
    </section>
    <section>
        <!-- Form -->
        <div class="">
            <div class=" ">
                <div class="px-6">
                    <div class="border border-gray-200 p-2">
                        <form class="" action="{{ url('roles/'.$role->id.'/give-permissions') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                @error('permission')
                                <span>{{ $message }}</span>
                                @enderror

                                <label class="" for="">Permissions</label>
                                <div class="mb-3">
                                    @foreach($permissions as $permission)
                                        <div class="col-md-2 p-5">
                                            <label for="">
                                                <input
                                                        type="checkbox"
                                                        name="permission[]"
                                                        value="{{ $permission->name }}"
                                                        {{ in_array($permission->id, $rolePermissions) ? 'checked':'' }}
                                                />
                                                {{ $permission->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="submit" class="btn">Update</button>
                            </div>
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
            </div>
        </div>
    </section>

</x-admin-layout>

