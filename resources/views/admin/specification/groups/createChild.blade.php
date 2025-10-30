<x-admin-layout>
    <h2 class="flex items-center justify-center">Create New Specification Source</h2>
    <section class="flex items-center justify-center">
        <form class="w-full max-w-xl" action="{{ route('specification.group.child.save', ['group' => $groupId]) }}" method="POST">
            @csrf

            <!-- Hidden -->
            <input type="hidden" name="parent_id" value="{{ $groupId }}">
            <input type="hidden" name="type" value="{{ $groupType }}">
            <input type="hidden" name="can_select" value="1">

            <!-- Name -->
            <div class="form-row">
                <div class="form-label">
                    <label for="title">Name:</label>
                </div>
                <div class="flex-grow">
                    <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required/>
                </div>
            </div>

            <!-- Description -->
            <div class="form-row">
                <div class="form-label">
                    <label for="reference">Description:</label>
                </div>
                <div class="flex-grow">
                    <input
                            class="input-gray"
                            type="text"
                            id="description"
                            name="description"
                            value="{{ old('description') }}"
                            placeholder="Enter the regulation's official name."
                            required>
                </div>
            </div>

            <!-- select a language -->
            <div class="form-row">
                <div class="form-label">
                    <label for="regulation_structure_id">Language Attribute (not used):</label>
                </div>
                <div class="flex-grow">
                    <select
                            type="integer"
                            id="language_id"
                            name="language_id"
                            value="{{ old('language_id') }}"
                            >
                        <option>Select a language</option>

                        @foreach($languages as $language)
                            <option value={{ "$language->id" }}>{{ $language->name }} ( {{ $language->short_name }})
                            </option>
                        @endforeach

                    </select>
                </div>
            </div>

            <!-- select a country -->
            <div class="form-row">
                <div class="form-label">
                    <label for="country_id">Country Attribute (Not used):</label>
                </div>
                <div class="flex-grow">
                    <select type="integer" id="country_id" name="country_id" value="{{ old('country_id') }}" >
                        <option>Select a Country</option>
                        @foreach($countries as $country)
                            <option value={{ "$country->id" }}>{{ $country->name }} ( {{ $country->alpha_2 }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Regulator -->
            <div class="form-row">
                <div class="form-label">
                    <label for="company_id">Regulator Attribute (not used):</label>
                </div>
                <div class="flex-grow">
                    <select type="integer" id="company_id" name="company_id" value="{{ old('company_id') }}" >
                        <option>Select a Company</option>
                        @foreach($companies as $company)
                            <option value={{ "$company->id" }}>{{ $company->name }}</option>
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

            <button type="submit" class="btn mt-4">Create Regulation</button>

        </form>

    </section>
</x-admin-layout>

