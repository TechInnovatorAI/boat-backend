<x-user-layout>
    <!-- page title -->
    <section id="">

        <div class="p-6">

            @if (session('status'))
                <div class="text-green-500">{{ session('status') }}</div>
            @endif

            <div class="px-2 flex justify-between mt-3 h-8">
                <h2 class="py-1">My Requirements</h2>
                <a class="btn-yt1" href="{{ route('users.create') }}">Create</a>
                <a class="btn-yt1" href="{{ route('user.regulation.index') }}">Select Regulation</a>

            </div>
        </div>
    </section>

    {{-- Nested --}}
    <section>
        <div class="mt-5 p-2">
            <table class="" id="">
                <thead class="flex-1">
                <tr>
                    <th class="thc">Ref</th>
                    <th class="thl">Requirement</th>
                    <th class="thc">Status</th>
                </tr>
                </thead>
                <tbody class="">
                @foreach($clauses->groupBy('regulation_id') as $regulationClauses)
                    @foreach($regulationClauses->unique('regulation_id') as $clause)
                        <tr>
                            <td colspan="4" class="tdl font-bold">{{ $clause->regulation->title }}</td>
                        </tr>
                    @endforeach
                    @foreach($regulationClauses as $clause)
                        <tr>
                            <td class="tdl">{{ $clause->clause_ref }}</td>
                            <td class="tdl">{{ $clause->clauseText->text ?? 'No text' }}</td>
                            <td class="tdc">{{ $clause->requirements->first()->status->name ?? 'na' }}</td>

                        </tr>
                    @endforeach
                @endforeach
                </tbody>
            </table>
        </div>
    </section>


    <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
</x-user-layout>