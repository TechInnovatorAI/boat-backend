<x-admin-layout>
    <h2>Currently Available Regulations</h2>

    <ul>
        @foreach($regulations as $regulation)
            <li class="mb-3 p-2">
                <x-card class="" href="{{ route('regulations.show', $regulation->id) }}"
                        :highlight="$regulation->title > 70">
                    <div>
                        <h3 class="p-2">{{ $regulation->title }}</h3>
                        <p class="p-2">Version: {{ $regulation->version }}, Issue
                            Date: {{ $regulation->issue_date }}</p>
                    </div>
                </x-card>
            </li>
        @endforeach
    </ul>

</x-admin-layout>