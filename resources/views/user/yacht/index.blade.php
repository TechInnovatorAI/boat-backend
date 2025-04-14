<x-user-layout>
    <!-- page title -->
    <section id="">

        <div class="p-6">

            @if (session('status'))
                <div class="text-green-500">{{ session('status') }}</div>
            @endif

            <div class="px-2 flex justify-between mt-3 h-8">
                <h2 class="py-1">My Yachts</h2>
                <a class="btn-yt1" href="/user/yacht/create/"> show</a>
                <a class="btn-yt1" href="{{ route('user.yacht.create') }}">Create</a>
            </div>
        </div>
    </section>

    {{-- User Yacht List --}}
    <section>
        <div class="mt-5 p-2">
            <table class="" id="">
                <thead class="flex-1">
                <tr>
                    <th class="thc">Ref</th>
                    <th class="thl">Requirement</th>
                    <th class="thc">Status</th>
                    <th class="thc">Action</th>
                </tr>
                </thead>
                <tbody class="">
                @foreach($yachts as $yacht)
                    <tr>
                        <td colspan="4" class="tdl font-bold">{{ $yacht->name }}</td>
                        <td colspan="4" class="tdl font-bold">{{ $yacht->name }}</td>
                        <td colspan="4" class="tdl font-bold">{{ $yacht->name }}</td>
                        <td><a class="btn-yt1" href="{{ '/user/yacht/' . $yacht->id }}">View</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>


    <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
</x-user-layout>