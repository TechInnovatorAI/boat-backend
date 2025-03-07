<x-layout-admin>

    <form action="{{ route('clause.store', $regulation->id) }}" method="POST">
        <h2>Create New Clause</h2>
        <p>for Regulation: {{ $regulation->title }}</p>
        @csrf

        <!-- Regulation_id -->
        <div>
            <label for="regulation_id">Regulation Id: </label>
            <input
                    type="text"
                    id="regulation_id"
                    name="regulation_id"
                    value="{{ $regulation->id }}"
                    readonly
            ></input>
        </div>

        <!-- select a regulation_structure_id -->
        <label for="regulation_structure_id">Regulation Structure:</label>
        <select
                type="integer"
                id="regulation_structure_id"
                name="regulation_structure_id"
                value="{{ old('regulation_structure_id') }}"
                required
        >
            <option>Select a section</option>

            @foreach($regulation->regulationStructures as $structure)
                <option value={{ "$structure->id" }}>{{ $structure->level_name }}</option>

            @endforeach

        </select>

        <!-- Clause Reference -->
        <label for="clause_ref">Clause Reference:</label>
        <input
                type="text"
                id="clause_ref"
                name="clause_ref"
                value="{{ old('clause_ref') }}"
                required
        >

        <!-- Clause Text -->
        <label for="clause_text">Clause Text: </label>
        <textarea
                rows="5"
                id="clause_text"
                name="clause_text"

                required
        >{{ old('clause_text') }}</textarea>

        <!-- validation errors -->

        @if($errors->any())
            <ul class="px-4 py-2 bg-red-100">
                @foreach($errors->all() as $error)
                    <li class="my-2.text-red-500">{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <button type="submit" class="btn mt-4">Create Clause</button>

    </form>

    </x-layout-public>

