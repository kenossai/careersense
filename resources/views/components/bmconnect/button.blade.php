@props(['href', 'highlighted' => false])

<a href="{{ $href }}" {{ $attributes->class(['btn-default', 'btn-highlighted' => $highlighted]) }}>{{ $slot }}</a>
