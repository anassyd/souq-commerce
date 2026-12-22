@props(['title', 'href' => null, 'link' => 'View all'])
<div {{ $attributes->merge(['class' => 'mb-8 flex items-end justify-between gap-4']) }}>
    <h2 class="text-3xl font-extrabold text-forest sm:text-4xl">{{ $title }}</h2>
    {{ $slot }}
    @if ($href)
        <a href="{{ $href }}" class="inline-flex min-h-11 items-center gap-1 text-sm font-bold text-forest underline decoration-mustard decoration-2 underline-offset-8 hover:decoration-forest">{{ $link }}</a>
    @endif
</div>
