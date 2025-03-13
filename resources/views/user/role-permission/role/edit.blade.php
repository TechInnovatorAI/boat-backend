<x-admin-layout>

    <!-- header row -->
    <section class="mt-5 px-6">
        <div class="">
            <a href="{{ url('roles/'.$role->id) }}" class="">< Back</a>
            <h2 class="">Edit Role</h2>

        </div>
    </section>
    <section>
        <!-- Form -->
        <div class="">
            <div class=" ">
                <div class="px-6">
                    <div class=" border border-gray-200 p-2">
                        <form class="" action="{{ url('roles/'.$role->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="">
                                <label class="" for="">Role name: </label>
                                <input type="text" name="name" value="{{ $role->name }}"
                                       class="flex-grow  rounded-s"/>
                                <button type="submit" class="btn">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    </x-layout-admin>

