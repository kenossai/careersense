@props([
    'image',
    'title',
    'label' => null,
    'sub' => null,
    'list' => [],
    'columns' => false,
    'reverse' => false,
    'cta' => null,
    'alt' => '',
])

<div {{ $attributes->class(['row', 'align-items-center', 'bm-row', 'flex-row-reverse' => $reverse]) }}>
    <div class="col-xl-6 mb-4 mb-xl-0">
        <div class="bm-row-image wow fadeInUp">
            <img src="{{ asset('themes/bmconnect/images/bmconnect/photos/'.$image) }}" alt="{{ $alt }}" loading="lazy">
        </div>
    </div>
    <div class="col-xl-6">
        <div class="about-us-content">
            @if ($label)
                <span class="bm-row-label wow fadeInUp">{{ $label }}</span>
            @endif
            <x-bmconnect.section-title :sub="$sub" :title="$title">{{ $slot }}</x-bmconnect.section-title>
            @if ($list)
                <div class="wow fadeInUp" data-wow-delay="0.4s">
                    <x-bmconnect.check-list :items="$list" :columns="$columns" />
                </div>
            @endif
            @if ($cta)
                <div class="wow fadeInUp" data-wow-delay="0.6s">
                    <x-bmconnect.button :href="$cta[1]">{{ $cta[0] }}</x-bmconnect.button>
                </div>
            @endif
        </div>
    </div>
</div>
