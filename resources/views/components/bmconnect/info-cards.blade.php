@props(['items', 'cols' => 'col-xl-4 col-md-6'])

<div class="row justify-content-center">
    @foreach ($items as $item)
        <div class="{{ $cols }}">
            <div class="bm-card wow fadeInUp" data-wow-delay="{{ ($loop->index % 3) * 0.2 }}s">
                @isset($item['icon'])
                    <div class="bm-card-icon"><i class="fa-solid {{ $item['icon'] }}" aria-hidden="true"></i></div>
                @endisset
                <h3>{{ $item['title'] }}</h3>
                @isset($item['text'])
                    <p>{{ $item['text'] }}</p>
                @endisset
                @isset($item['list'])
                    <x-bmconnect.check-list :items="$item['list']" />
                @endisset
            </div>
        </div>
    @endforeach
</div>
