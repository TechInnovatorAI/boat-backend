@props(['highlight' => false])

<div @class([
    'highlight' => $highlight,
    'card',
    'flex items-center justify-between',
    'border border-gray-300 rounded-lg p-4'
])>
    {{ $slot }}
    <a {{ $attributes->merge(['class' => 'btn-yt px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition duration-200 ml-auto']) }}>
        View Details
    </a>
</div>