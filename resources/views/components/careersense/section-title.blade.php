@props([
    'subtitle',
    'title',
    'centered' => false,
    'light' => false,
])

<div {{ $attributes->class(['section-title', 'text-center' => $centered]) }}>
    <span @class(['sub-title tz-sub-tilte tz-sub-anim tx-subTitle', 'justify-content-center' => $centered])>
        <img src="{{ asset('themes/careersense/img/sub-title-1.svg') }}" alt="">{{ $subtitle }}
    </span>
    <h2 @class(['split-title', 'text-white' => $light])>{{ $title }}</h2>
    @if ($slot->isNotEmpty())
        <p @class(['mt-3 wow fadeInUp', 'text-white' => $light]) data-wow-delay=".2s">{{ $slot }}</p>
    @endif
</div>
