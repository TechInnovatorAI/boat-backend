<x-admin-layout>
    <h2>Available {{ $specificationSource->name }} Machinery & Components </h2>

    <ul>
        @foreach($specificationDomains as $domain)
            <li class="mb-3 p-2">
                <x-card class="" href="{{ route('specification.domain.show', $domain->id) }}"
                        :highlight="$domain->name > 70">
                    <div>
                        <h3 class="p-2">{{ $domain->name }}</h3>
                        <p class="p-2">Version: {{ $domain->version }}, Issue
                            Date: {{ $domain->issue_date }}</p>
                    </div>
                </x-card>
            </li>
        @endforeach
    </ul>

</x-admin-layout>