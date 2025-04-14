<x-user-layout>
    <h2>Currently Available Regulations</h2>

    <ul>
        @foreach($regulations as $regulation)
            <li class="flex mb-3 p-2">

                <x-card class="btn-yt ml-2" href="{{ route('user.regulation.show', ['id' => $regulation->id]) }}"
                        :highlight="$regulation->title > 70">
                    <div class="flex-col">
                        <h3 class="p-2">{{ $regulation->title }}</h3>
                        <p class="p-2">Version: {{ $regulation->version }}, Issue
                            Date: {{ $regulation->issue_date }}</p>
                    </div>
                </x-card>
            </li>
        @endforeach
    </ul>

</x-user-layout>