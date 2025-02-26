<x-layout-public>
 <h2>Currently Available Regulations</h2>

<ul>
    @foreach($regulations as $regulation)
        <li>
            <x-card href="/regulations/{{ $regulation['id'] }}" :highlight="$regulation['Clauses'] > 70">
                <h3>{{ $regulation['name'] }}</h3>
            </x-card>
        </li>
    @endforeach

</ul>
</x-layout-public>