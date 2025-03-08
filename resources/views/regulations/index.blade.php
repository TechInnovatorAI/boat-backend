<x-layout-admin>
    <h2>Currently Available Regulations</h2>

    <ul>
        @foreach($regulations as $regulation)
            <li>
                <x-card href="{{ route('regulations.show', $regulation->id) }}" :highlight="$regulation->title > 70">
                    <div>
                        <h3>{{ $regulation->title }}</h3>
                        <p>Version: {{ $regulation->version }}, Issue Date: {{ $regulation->issue_date }}</p>
                    </div>
                </x-card>
            </li>
        @endforeach
    </ul>

    </x-layout-public>