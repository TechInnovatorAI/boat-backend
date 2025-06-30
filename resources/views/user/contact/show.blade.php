<x-user-layout>
    <div class="py-6 px-8 max-w-8xl mx-auto bg-white ">

        <!-- Breadcrumb -->
        <nav class="text-gray-500 mb-4 space-x-1">
            <a href="/user/dashboard" class="hover:underline">Home</a>
            <span>&gt;</span>
            <a href="/user/contact" class="hover:underline">Contacts</a>
            <span>&gt;</span>
            <span class="text-gray-700">{{ $contact->display_name }}</span>
        </nav>

        <!-- Session & Validation -->
        <x-auth-session-status class="mb-4" :status="session('status')"/>
        <x-auth-validation-errors class="mb-4" :errors="$errors"/>

        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <h2>Yacht: {{ $contact->name }}</h2>
            <div class="space-x-2">
                <a href="{{ url('user/contact/' . $contact->id .'/edit/') }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">Edit</a>
                <a href="{{ url('user/contact/' . $contact->id .'/edit/') }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded hover:bg-red-600">Delete</a>
            </div>
        </div>


        <hr class="mb-6">

        <tr class="hover:bg-gray-50">

            <!-- ID -->
            <div class="flex">
                <span class="w-48 font-medium">{{ __('ID') }}</span>
                <span>{{ $contact->id ?? '' }}</span>
            </div>

            <!-- email -->
            <div class="flex">
                <span class="w-48 font-medium">{{ __('Email') }}</span>
                @foreach ($contact->contactable->emails as $email)
                    <span>{{ $email->email }}</span><br>
                @endforeach
            </div>

            <!-- Type -->
            <div class="flex">
                <span class="w-48 font-medium">Contact Type:</span>
                <td class="px-6 py-4 text-gray-600">
                    {{ $contact->contactable->contact_type ?? class_basename($contact->contactable_type) }}
                </td>
            </div>
            <!-- Display name -->
            <div class="flex">
                <span class="w-48 font-medium">Display name:</span>
                <td class="px-6 py-4 font-medium text-gray-800 text-left">
                    {{ $contact->contactable->display_name ?? '-' }}
                </td>
            </div>

            <!-- Description -->
            <div class="flex">
                <span class="w-48 font-medium">Description:</span>
                <td class="px-6 py-4 text-gray-700 text-left">
                    @if ($contact->contactable instanceof \App\Models\User)
                        {{ $contact->contactable->email }}
                    @elseif ($contact->contactable instanceof \App\Models\CatalogCompany)
                        {{ $contact->contactable->description }}
                    @endif
                </td>
            </div>

        </tr>
    </div>


</x-user-layout>
