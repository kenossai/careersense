@php
    $icons = [
        'linkedin' => ['icon' => 'fa-linkedin-in', 'label' => 'LinkedIn'],
        'facebook' => ['icon' => 'fa-facebook-f', 'label' => 'Facebook'],
        'instagram' => ['icon' => 'fa-instagram', 'label' => 'Instagram'],
        'x' => ['icon' => 'fa-x-twitter', 'label' => 'X'],
    ];

    $links = collect(config('careersense.social'))->filter();
@endphp

@if ($links->isNotEmpty())
    <div {{ $attributes }}>
        {{ $slot }}
        <div class="social-icon d-flex align-items-center">
            @foreach ($links as $network => $url)
                <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $icons[$network]['label'] }}"><i class="fab {{ $icons[$network]['icon'] }}"></i></a>
            @endforeach
        </div>
    </div>
@endif
