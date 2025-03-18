<x-admin-layout>

    <!-- header row -->
    <section class="mt-5 px-6">
        <div class="">
            <a href="{{ url('teams') }}" class="">< Back</a>
            <h2 class="">Create Team</h2>
        </div>
        <!-- Form -->
        <div class="">
            <div class=" ">
                <div class="">
                    <div class="border border-gray-200 p-2">
                        <form class="" action="{{ route('teams.index') }}" method="POST">
                            @csrf
                            <div class="flex-row">
                                <label class="" for="name">Team name: </label>
                                <input
                                        type="text"
                                        name="name"
                                        class="rounded-s"
                                />
                            </div>
                            <div class="flex-row mt-5">
                                <label class="" for="description">Description: </label>
                                <input
                                        type="text"
                                        name="description"
                                        class="rounded"
                                />
                            </div>
                            <button type="submit" class="btn">Save</button>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    </x-layout-admin>

