@props([
    'title',
    'current' => null,
    'image' => 'home-4/video-img.jpg',
])

<section class="breadcrumb-wrapper bg-cover fix" style="background-image: url('{{ asset('themes/careersense/img/'.$image) }}');">
    <div class="container">
        <div class="page-heading">
            <ul class="breadcrumb-list wow fadeInUp">
                <li><i class="fa-solid fa-house"></i><a href="{{ route('careersense.home') }}">Home</a></li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li>{{ $current ?? $title }}</li>
            </ul>
            <h1 class="breadcrumb-title split-title">{{ $title }}</h1>
            @if ($slot->isNotEmpty())
                <p class="breadcrumb-intro wow fadeInUp" data-wow-delay=".3s">{{ $slot }}</p>
            @endif
        </div>
    </div>
</section>
