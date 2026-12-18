@props([
    'href',
])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'theme-btn']) }}>
    <span class="btn-arrow-left"><i class="fa-solid fa-arrow-right"></i></span>
    <span class="btn-title">{{ $slot }}</span>
    <span class="btn-arrow-right"><i class="fa-solid fa-arrow-right"></i></span>
</a>
