<x-admin-layout>

    <!-- header row -->
    <section class="mt-5 px-6">
        <div class="">
            <a href="{{ url('user') }}" class="">< Back</a>
            <h2 class="">Create Role</h2>

        </div>
    </section>
    <section>
        <!-- Form -->
        <div class="">
            <div class=" ">
                <div class="px-6">
                    <div class=" border border-gray-200 p-2">
                        <form class="" action="{{ route('roles.index') }}" method="POST">
                            @csrf
                            <div class="">
                                <label class="" for="">Permission name: </label>
                                <input type="text" name="name" class="flex-grow  rounded-s"/>
                                <button type="submit" class="btn">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    </x-layout-admin>

