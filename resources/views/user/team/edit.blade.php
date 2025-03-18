<x-admin-layout>

    <!-- header row -->
    <section class="mt-5 px-6">
        <div class="">
            <a href="{{ url('teams/'.$team->id) }}" class="">< Back</a>
            <h2 class="">Edit Team</h2>

        </div>
    </section>
    <section>
        <!-- Form -->
        <div class="">
            <div class=" ">
                <div class="px-6">
                    <div class=" border border-gray-200 p-2">
                        <form class="" action="{{ url('teams/'.$team->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="">
                                <label class="" for="name">Team name: </label>
                                <input
                                        type="text"
                                        name="name"
                                        value="{{ $team->name }}"
                                        class="flex-grow rounded-s"/>
                            </div>
                            <div class="">
                                <label class="" for="description">Team description: </label>
                                <input
                                        type="text"
                                        name="description"
                                        value="{{ $team->description }}"
                                        class="flex-grow rounded-s"/>
                            </div>

                            <button type="submit" class="btn">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    </x-layout-admin>

