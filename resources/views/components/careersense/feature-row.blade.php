@props([
    'id' => null,
    'subtitle',
    'title',
    'image',
    'items' => [],
    'itemsLabel' => null,
    'reversed' => false,
    'icon' => null,
    'highlight' => null,
])

{{-- An image beside a title, description and check list, built from the theme's "choose us" section. --}}
<div @if ($id) id="{{ $id }}" @endif {{ $attributes->class(['cs-feature-row row g-5 align-items-center', 'is-reversed' => $reversed]) }}>
    <div @class(['col-xl-6 col-lg-6', 'order-lg-2' => $reversed])>
        <div class="choose-us-left-content">
            <x-careersense.section-title :subtitle="$subtitle" :title="$title" class="mb-0" />
            <div class="choose-text wow fadeInUp" data-wow-delay=".2s">
                {{ $slot }}
            </div>
            @if ($itemsLabel)
                <h3 class="cs-list-label wow fadeInUp" data-wow-delay=".3s">{{ $itemsLabel }}</h3>
            @endif
            @if (count($items))
                <x-careersense.check-list :items="$items" />
            @endif
            {{ $actions ?? '' }}
        </div>
    </div>
    <div @class(['col-xl-6 col-lg-6 wow fadeInUp', 'order-lg-1' => $reversed]) data-wow-delay=".3s">
        <div class="choose-us-right-thumb">
            <img src="{{ asset('themes/careersense/img/'.$image) }}" alt="{{ $title }}">
            @if ($highlight)
                <div class="choose-skill-content">
                    @if ($icon)
                        <div class="cs-icon-badge"><i class="{{ $icon }}"></i></div>
                    @endif
                    <h4>{{ $highlight }}</h4>
                </div>
            @endif
        </div>
    </div>
</div>
