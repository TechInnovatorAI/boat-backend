<x-user-layout>
    <div class="py-10 px-6 max-w-6xl mx-auto bg-white rounded-2xl shadow-xl">

        <!-- Page Title + Actions -->
        <section class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-2">My Contacts</h2>
                @if (session('status'))
                    <div class="text-sm text-green-600 bg-green-100 rounded px-4 py-2 inline-block">
                        {{ session('status') }}
                    </div>
                @endif
            </div>
            <div class="space-x-3 mt-4 sm:mt-0">
                <a href="/user/yacht/create"
                   class="inline-block px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                    Show
                </a>
                <a href="{{ route('user.yacht.create') }}"
                   class="inline-block px-5 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition">
                    Create New
                </a>
            </div>
        </section>

        <!-- Yacht List -->
        <section>
            <div class="overflow-x-auto rounded-lg shadow-sm border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200 text-left">
                    <!-- Table Header -->
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 font-semibold text-gray-600 text-left">Name</th>
                        <th class="px-6 py-3 font-semibold text-gray-600 text-left">Model</th>
                        <th class="px-6 py-3 font-semibold text-gray-600 ">Category</th>
                        <th class="px-6 py-3 font-semibold text-gray-600">Actions</th>
                    </tr>
                    </thead>

                    <!-- Table Body -->
                    <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($contacts as $contact)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-800 text-left">
                                {{ $contact->contactable->display_name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-gray-700 text-left">
                                {{ class_basename($contact->contactable_type) }}
                            </td>
                            <td class="px-6 py-4 text-gray-700">
                                {{ $contact->label ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('user.contact.show', $contact->id) }}"
                                   class="text-blue-600 hover:text-blue-800 font-semibold transition">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                                You don't have any contacts yet.
                            </td>
                        </tr>
                    @endforelse


                    </tbody>
                </table>
            </div>
        </section>

        <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
    </div>
</x-user-layout>
