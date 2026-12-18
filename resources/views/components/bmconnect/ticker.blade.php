@props(['items'])

<div class="our-scrolling-ticker">
    <div class="scrolling-ticker-box">
        @foreach ([0, 1] as $copy)
            <div class="scrolling-content" @if ($copy) aria-hidden="true" @endif>
                @foreach ([1, 2] as $repeat)
                    @foreach ($items as $item)
                        <span><img src="{{ asset('themes/bmconnect/images/icon-asterisk.svg') }}" alt="">{{ $item }}</span>
                    @endforeach
                @endforeach
            </div>
        @endforeach
    </div>
</div>
