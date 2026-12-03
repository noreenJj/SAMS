@props(['title' => null, 'description' => null])

<div {{ $attributes->merge(['class' => 'w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg']) }}>
    @if($title)
        <h2 class="text-xl font-bold text-gray-900">{{ $title }}</h2>
    @endif
    @if($description)
        <p class="mt-2 text-sm text-gray-600">{{ $description }}</p>
    @endif
    <div class="mt-4">
        {{ $slot }}
    </div>
</div>