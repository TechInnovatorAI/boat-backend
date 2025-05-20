<x-admin-layout>
    <div class="py-10 px-6 max-w-6xl mx-auto bg-white ">

        <!-- Page Title + Actions -->
        <section class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6">
            <div>
                <h2>Yacht Model Catalog</h2>
                @if (session('status'))
                    <div class="text-sm text-green-600 bg-green-100 rounded px-4 py-2 inline-block">
                        {{ session('status') }}
                    </div>
                @endif
            </div>

            <div class="space-x-3 mt-4 sm:mt-0">
                <a href="/yacht/create"
                   class="inline-block px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                    Show
                </a>
                <a href="{{ route('admin.yacht.create') }}"
                   class="inline-block px-5 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition">
                    Create New
                </a>
            </div>
        </section>

        <!-- Yacht List -->
        <section>
            <div class="overflow-x-auto rounded-lg shadow-sm border border-gray-200">
                <table>
                    <thead>
                    <tr>
                        <th class="thl">Type</th>
                        <th class="thl">Short Name</th>
                        <th class="thl">Make</th>
                        <th class="thc">Model</th>
                        <th class="thl">Builder</th>
                        <th class="thc">Actions</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($yachtModels as $yachtModel)
                        <tr>
                            <td class="tdl">{{ $yachtModel->type ?? '-' }}</td>
                            <td class="tdl">{{ $yachtModel->shortName ?? '-' }}</td>
                            <td class="tdl">{{ $yachtModel->make ?? '-' }}</td>
                            <td class="tdc">{{ $yachtModel->model ?? '-' }}</td>
                            <td class="tdl">{{ $yachtModel->company }}</td>

                            <td class="px-6 py-4">
                                <a href="{{ route('admin.yacht.show', $yachtModel->id) }}"
                                   class="text-blue-600 hover:text-blue-800 font-semibold transition">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                                You don't have any yachts yet.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
    </div>
</x-admin-layout>
