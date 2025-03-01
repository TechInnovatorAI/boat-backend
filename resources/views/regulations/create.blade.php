<x-layout-public>
    <form action="{{ route('regulation.store') }}" method="POST">
        @csrf

        <h2>Create New Regulation</h2>

        <!-- Regulation Title -->
        <div class="container">
            <label for="title">Regulation Title:</label>
            <span><input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        required
                /></span>
        </div>
        <!-- Reg Reference -->
        <label for="reference">Reference:</label>
        <input
                type="text"
                id="reference"
                name="reference"
                value="{{ old('reference') }}"
                required
        >

        <!-- Regulator -->
        <label for="regulator">Regulatory Body:</label>
        <input
                type="text"
                id="regulator"
                name="regulator"
                value="{{ old('regulator') }}"
                required
        >

        <!-- Country -->
        <label for="country">Country:</label>
        <input
                type="text"
                id="country"
                name="country"
                value="{{ old('country') }}"
                required
        >

        <!-- Version -->
        <label for="version">Version:</label>
        <input
                type="text"
                id="version"
                name="version"
                value="{{ old('version') }}"
                required
        >

        <!-- Issue Date -->
        <label for="issue_date">Issue Date:</label>
        <input
                type="text"
                id="issue_date"
                name="issue_date"
                value="{{ old('issue_date') }}"
                required
        >

        <!-- Deprecate Date -->
        <label for="deprecate_date">Issue Date:</label>
        <input
                type="text"
                id="deprecate_date"
                name="deprecate_date"
                value="{{ old('deprecate_date') }}"
                required
        >

        <!-- Current -->
        <label for="current">Current:</label>
        <input
                type="boolean"
                id="current"
                name="current"
                value="{{ old('current') }}"
                required
        >

        <!-- URL -->
        <label for="url">URL: </label>
        <input
                type="text"
                id="url"
                name="url"
                value="{{ old('url') }}"
                required
        >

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

</x-layout-public>

