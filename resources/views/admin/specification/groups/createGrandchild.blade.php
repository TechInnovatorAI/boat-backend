<x-admin-layout>
    <h2 class="flex items-center justify-center">Create Specification Grandchild</h2>
    <section class="flex items-center justify-center">
        <form class="w-full max-w-xl" action="{{ route('specification.group.grandchild.save', ['group' => $group, 'group2' => $group2]) }}" method="POST">
            @csrf

            <!-- Requirement Source Id -->
            <input type="hidden" name="parent_id" value="{{ $group2->id }}">
            <input type="hidden" name="type" value="{{ $groupType }}">
            <input type="hidden" name="can_select" value="1">

            <!-- Regulation Title -->
            <div class="form-row">
                <div class="form-label">
                    <label for="title">Name:</label>
                </div>
                <div class="flex-grow">
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required/>
                </div>
            </div>

            <!-- Reg Reference -->
            <div class="form-row">
                <div class="form-label">
                    <label for="reference">Description:</label>
                </div>
                <div class="flex-grow">
                    <input class="input-gray" type="text" id="description" name="description" value="{{ old('description') }}"
                           placeholder="Enter the regulation's official name." required>
                </div>
            </div>

            <!-- select a language -->
            <div class="form-row">
                <div class="form-label">
                    <label for="regulation_structure_id">Language Attribute (not used):</label>
                </div>
                <div class="flex-grow">
                    <select type="integer" id="language_id" name="language_id"
                            value="{{ old('language_id') }}" required>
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
                    <select type="integer" id="country_id" name="country_id" value="{{ old('country_id') }}" required>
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
                    <select type="integer" id="company_id" name="company_id" value="{{ old('company_id') }}" required>
                        <option>Select a Company</option>
                        @foreach($companies as $company)
                            <option value={{ "$company->id" }}>{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Version -->
            <div class="form-row">
                <div class="form-label">
                    <label for="version">Version Attribute (not used):</label>
                </div>
                <div class="flex-grow">
                    <input type="text" id="version" name="version" value="{{ old('version') }}" required>
                </div>
            </div>

            <!-- Issue Date -->
            <div class="form-row">
                <div class="form-label">
                    <label for="issue_date">Issue Date (not used):</label>
                </div>
                <div class="flex-grow">
                    <input type="text" id="issue_date" name="issue_date" value="{{ old('issue_date') }}" required>
                </div>
            </div>

            <!-- Deprecate Date -->
            <div class="form-row">
                <div class="form-label">
                    <label for="deprecate_date">Deprecate Date Attribute (Not used):</label>
                </div>
                <div class="flex-grow">
                    <input type="text" id="deprecate_date" name="deprecate_date" value="{{ old('deprecate_date') }}"
                           required>
                </div>
            </div>
            <!-- Current -->
            <div class="form-row">
                <div class="form-label">
                    <label for="current">Current Attribute (not used):</label>
                </div>
                <div class="flex-grow">
                    <input type="boolean" id="current" name="current" value="{{ old('current') }}" required>
                </div>
            </div>

            <!-- URL -->
            <div class="form-row">
                <div class="form-label">
                    <label for="url">URL Attribute (not used): </label>
                </div>
                <div class="flex-grow">
                    <input type="text" id="url" name="url" value="{{ old('url') }}" required>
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

