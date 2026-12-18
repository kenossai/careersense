@props(['sub' => null, 'title', 'center' => false, 'tag' => 'h2'])

<div {{ $attributes->class(['section-title', 'section-title-center' => $center]) }}>
    @if ($sub)
        <span class="section-sub-title wow fadeInUp">{{ $sub }}</span>
    @endif
    <{{ $tag }} class="text-anime-style-3" data-cursor="-opaque">{{ $title }}</{{ $tag }}>
    @if (! $slot->isEmpty())
        <p class="wow fadeInUp" data-wow-delay="0.2s">{{ $slot }}</p>
    @endif
</div>
