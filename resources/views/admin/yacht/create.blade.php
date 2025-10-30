<x-user-layout>
    <h2 class="flex items-center justify-center">Create New Yacht</h2>
    <section class="flex items-center justify-center">
        <form class="w-full max-w-xl" action="{{ route('user.yacht.store') }}" method="POST">
            @csrf

            <!-- Yacht Name-->
            <div class="flex mb-2">
                <div class="form-label">
                    <label for="name">Name:</label>
                </div>
                <div class="flex-grow">
                    <input
                            class="bg-gray-200 border border-gray-400 rounded p-2 w-full"
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter the yacht's name." required
                    >
                </div>
            </div>

            <!-- Manufacturer-->
            <div class="flex mb-2">
                <div class="form-label">
                    <label for="manufacturer_id">Manufacturer:</label>
                </div>
                <div class="flex-grow">
                    <select
                            class="bg-gray-200 border border-gray-400 rounded p-2 w-full"
                            type="integer"
                            id="manufacturer_id"
                            name="manufacturer_id"
                            value="{{ old('manufacturer_id') }}" required>

                        <option value="" disabled selected>Select Yacht Manufacturer</option>

                        @foreach($manufacturers as $manufacturer)
                            <option value={{ "$manufacturer->id" }}>{{ $manufacturer->name }}</option>
                        @endforeach

                    </select>
                </div>
            </div>


            <!-- Build Date -->
            <div class="flex mb-2">
                <div class="form-label">
                    <label for="reference">Build Date:</label>
                </div>
                <div class="flex-grow">
                    <input
                            class="bg-gray-200 border border-gray-400 rounded p-2 w-full"
                            type="date"
                            id="build_date"
                            name="build_date"
                            value="{{ old('build_date') }}"
                            placeholder="Enter the yacht's build date." required>
                </div>
            </div>

            <!-- Country of build -->
            <div class="form-row">
                <div class="form-label">
                    <label for="country_id">Country of Build:</label>
                </div>
                <div class="flex-grow">
                    <select
                            class="bg-gray-200 border border-gray-400 rounded p-2 w-full"
                            type="integer"
                            id="country_id"
                            name="country_id"
                            value="{{ old('country_id') }}" required>

                        <option value="" disabled selected>Select Country of Build</option>

                        @foreach($countries as $country)
                            <option value={{ "$country->id" }}>{{ $country->name }}</option>
                        @endforeach

                    </select>
                </div>
            </div>

            <!-- validation errors -->
            @if($errors->any())
                <ul class="px-4 py-2 bg-red-100">
                    @foreach($errors->all() as $error)
                        <li class="my-2.text-red-500">{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <button type="submit" class="btn mt-4">Create</button>

        </form>

    </section>
</x-user-layout>

