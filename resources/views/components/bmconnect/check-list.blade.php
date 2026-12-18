@props(['items', 'columns' => false])

<ul {{ $attributes->class(['bm-list', 'bm-list-columns' => $columns]) }}>
    @foreach ($items as $item)
        <li>{{ $item }}</li>
    @endforeach
</ul>
