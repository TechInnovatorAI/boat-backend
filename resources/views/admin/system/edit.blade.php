<x-user-layout>
    <section class="my-4 mx-4">
        <!-- Breadcrumb -->
        <div class="py-1">
            <a href="/user/dashboard">Home</a>
            <a href="/user/yacht">&#62; My Yachts</a>
            <a href="'{{'/user/yacht/' . $yacht->id}}">&#62; {{ $yacht->name }} </a>&#62; Edit</a>

        </div>

        <!-- Page Heading -->
        <div>
            <h2 class="grow">Edit Details for Yacht {{ $yacht->name }}</h2>
        </div>
        {{-- Edit Yacht Form --}}
        <div class="my-4 ">
            <form method="POST" action="{{ route('user.yacht.update', $yacht->id) }}">
                @csrf  <!-- CSRF protection -->
                @method('PUT')

                {{-- Edit Name --}}
                <div class="flex mb-2">
                    <div class="w-36 flex items-center mr-2">
                        <label class="">Title &#58;</label>
                    </div>
                    <input
                            class="bg-gray-200 border border-gray-400 rounded p-2 w-full"
                            type="text"
                            name="name"
                            value="{{ $yacht->name }}"
                            class="flex rounded-s"
                    >
                </div>


                {{-- Button --}}
                <button type="submit" class="btn btn-primary mt-4">Save</button>
            </form>
        </div>
    </section>
</x-user-layout>