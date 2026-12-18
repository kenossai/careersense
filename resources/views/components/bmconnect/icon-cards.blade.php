@props(['items', 'cols' => 'col-xl-4 col-md-6'])

<div class="row how-work-item-list bm-compact justify-content-center">
    @foreach ($items as $item)
        <div class="{{ $cols }}">
            <div class="how-work-item wow fadeInUp" data-wow-delay="{{ ($loop->index % 3) * 0.2 }}s">
                <div class="how-work-item-header">
                    <div class="icon-box">
                        <i class="fa-solid {{ $item['icon'] }}" aria-hidden="true"></i>
                    </div>
                    <div class="how-work-item-content">
                        <h3>{{ $item['title'] }}</h3>
                        <p>{{ $item['text'] }}</p>
                    </div>
                </div>
                <div class="how-work-item-number">
                    <h2>{{ sprintf('%02d', $loop->iteration) }}</h2>
                </div>
            </div>
        </div>
    @endforeach
</div>
