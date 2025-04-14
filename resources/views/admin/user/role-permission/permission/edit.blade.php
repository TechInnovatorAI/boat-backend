<x-admin-layout>

    <!-- header row -->
    <section class="mt-5 px-6">
        <div class="">
            <a href="{{ url('permissions/'.$permission->id) }}" class="">< Back</a>
            <h2 class="">Edit Permission</h2>

        </div>
    </section>
    <section>
        <!-- Form -->
        <div class="">
            <div class=" ">
                <div class="px-6">
                    <div class=" border border-gray-200 p-2">
                        <form class="" action="{{ url('permissions/'.$permission->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="">
                                <label class="" for="">Permission name: </label>
                                <input
                                        type="text"
                                        name="name"
                                        value="{{ $permission->name }}"
                                        class="flex-grow rounded-s"/>
                                <button type="submit" class="btn">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-admin-layout>

