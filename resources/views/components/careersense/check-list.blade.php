@props([
    'items',
    'columns' => 2,
])

{{-- Theme "list-items" check list, split evenly into columns. Must sit inside a theme parent that styles .list-items. --}}
<div {{ $attributes->merge(['class' => 'list-items']) }}>
    @foreach (collect($items)->split($columns) as $column)
        <ul class="wow fadeInUp" data-wow-delay=".{{ 3 + $loop->index * 2 }}s">
            @foreach ($column as $item)
                <li>
                    <img src="{{ asset('themes/careersense/img/home-1/icon/check-icon.svg') }}" alt="">
                    {{ $item }}
                </li>
            @endforeach
        </ul>
    @endforeach
</div>
