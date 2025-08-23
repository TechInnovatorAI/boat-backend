<x-admin-layout>

    <!-- Breadcrumb -->
    <a href="{{ route('specification.group.index') }}">Specification Groups</a>
    <span> &#62; </span>
    <a href="{{ route('specification.group.children', ['group' =>$group->id]) }}">{{ $group->name  }}</a>
    <span> &#62; </span>
    Create

    <h2 class="flex justify-left">Create New Specification Node Parent</h2>

    <section class="flex items-center justify-left">
        <form class="w-full max-w-xl" action="{{ route('specification.node.parent.store', ['group' => $group]) }}" method="POST">
        @csrf

    <!-- Requirement Source Id -->
    <input type="hidden" name="type" value="Requirement">
    <input type="hidden" name="can_select" value="0">

            <!-- node -->
            <div class="form-row">
                <div class="form-label">
                    <label for="node">Reference:</label>
                </div>
                <div class="flex-grow">
                    <input type="text" id="node" name="node" value="{{ old('node') }}" required/>
                </div>
            </div>

            <!-- can_link -->
            <div class="flex items-center mb-3">
                <label for="can_link" class="mr-2 w-36 py-2">Can Link:</label>

                <!-- hidden field ensures 0 is always sent when unchecked -->
                <input type="hidden" name="can_link" value="0">

                <label class="relative inline-flex items-center cursor-pointer">
                    <input
                            type="checkbox"
                            name="can_link"
                            id="can_link"
                            value="1"
                            class="sr-only peer"
                            {{ old('can_link', 0) ? 'checked' : '' }}
                    >
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500
                    rounded-full peer dark:bg-gray-300
                    peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                    after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5
                    after:transition-all peer-checked:after:translate-x-full">
                    </div>
                </label>
            </div>

            <!-- is_translation -->
            <div class="flex items-center mb-3">
                <label for="is_translation" class="mr-2 w-36 py-2">Is Translation:</label>

                <!-- hidden field ensures 0 is always sent when unchecked -->
                <input type="hidden" name="can_link" value="0">

                <label class="relative inline-flex items-center cursor-pointer">
                    <input
                            type="checkbox"
                            name="is_translation"
                            id="is_translation"
                            value="1"
                            class="sr-only peer"
                            {{ old('can_link', 0) ? 'checked' : '' }}
                    >
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500
                    rounded-full peer dark:bg-gray-300
                    peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                    after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5
                    after:transition-all peer-checked:after:translate-x-full">
                    </div>
                </label>
            </div>

            <!-- select type -->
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

            <!-- reqText node identifier  -->
            <div class="form-row">
                <div class="form-label">
                    <label for="node">Text Identifier:</label>
                </div>
                <div class="flex-grow">
                    <input type="text" id="identifier" name="identifier" value="{{ old('identifier') }}" required/>
                </div>
            </div>

            <!-- reqText Text  -->
            <div class="form-row">
                <div class="form-label">
                    <label for="text">Text:</label>
                </div>
                <div class="flex-grow">
                    <input type="text" id="text" name="text" value="{{ old('text') }}" required/>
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

            <button type="submit" class="btn mt-4">Create Parent Node</button>

</form>

</section>
</x-admin-layout>

