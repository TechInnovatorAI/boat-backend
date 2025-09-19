<x-public-layout>
    <x-hero2 />

    <div>
        <h2>CAT0 Yacht App</h2>
        <h3>Inshore-Nearshore-Offshore</h3>
        <p>Click the button below to find CAT0 Yachts</p>
        <a href="/yachts" class="btn">Find Yachts</a>
        <a href="/dashboard" class="btn">ADMIN SIGNIN</a>
        <a href="/regulations"><button class="btn-yt" type="button">SEE REGULATIONS</button></a>
        <a href="/regulations"><button class="btn-yt" type="button">SUBSCRIBE</button></a>
    </div>

    <div class="flex items-center space-x-3 mt-6">
        <img
                src="{{ asset('images/PURI-Logo.png') }}"
                alt="Marine Ready Logo"
                class="h-16 w-auto"
        >
        <span class="text-2xl font-bold text-gray-800">Marine Ready</span>
    </div>

</x-public-layout>
