<x-admin-layout>
    <h2 class="flex items-center justify-center">Create New Requirement Source</h2>
    <section class="flex items-center justify-center">
        <form class="w-full max-w-xl" action="{{ route('requirement.source.store') }}" method="POST">
            @csrf

            <!-- Requirement Source Id -->
            <input type="hidden" name="requirement_category_id" value="{{ $requirementSourceId }}">

            <!-- Regulation Title -->
            <div class="form-row">
                <div class="form-label">
                    <label for="title">Title:</label>
                </div>
                <div class="flex-grow">
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required/>
                </div>
            </div>

            <!-- Reg Reference -->
            <div class="form-row">
                <div class="form-label">
                    <label for="reference">Reference:</label>
                </div>
                <div class="flex-grow">
                    <input class="input-gray" type="text" id="reference" name="reference" value="{{ old('reference') }}"
                           placeholder="Enter the regulation's official reference." required>
                </div>
            </div>

            <!-- select a language -->
            <div class="form-row">
                <div class="form-label">
                    <label for="regulation_structure_id">Language:</label>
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
                    <label for="country_id">Country:</label>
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
                    <label for="company_id">Regulator:</label>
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
                    <label for="version">Version:</label>
                </div>
                <div class="flex-grow">
                    <input type="text" id="version" name="version" value="{{ old('version') }}" required>
                </div>
            </div>

            <!-- Issue Date -->
            <div class="form-row">
                <div class="form-label">
                    <label for="issue_date">Issue Date:</label>
                </div>
                <div class="flex-grow">
                    <input type="text" id="issue_date" name="issue_date" value="{{ old('issue_date') }}" required>
                </div>
            </div>

            <!-- Deprecate Date -->
            <div class="form-row">
                <div class="form-label">
                    <label for="deprecate_date">Deprecate Date:</label>
                </div>
                <div class="flex-grow">
                    <input type="text" id="deprecate_date" name="deprecate_date" value="{{ old('deprecate_date') }}"
                           required>
                </div>
            </div>
            <!-- Current -->
            <div class="form-row">
                <div class="form-label">
                    <label for="current">Current:</label>
                </div>
                <div class="flex-grow">
                    <input type="boolean" id="current" name="current" value="{{ old('current') }}" required>
                </div>
            </div>

            <!-- URL -->
            <div class="form-row">
                <div class="form-label">
                    <label for="url">URL: </label>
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

