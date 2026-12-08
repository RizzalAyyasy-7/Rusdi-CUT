@props(['href' => '#', 'variant' => 'ink', 'icon' => 'arrow-up-right', 'type' => null])
@php
    $v = ['ink' => 'bg-ink text-snow hover:bg-flame', 'flame' => 'bg-flame text-snow hover:bg-ink', 'light' => 'bg-snow text-ink hover:bg-ink hover:text-snow'][$variant];
    $dot = $variant === 'flame' ? 'bg-ink' : 'bg-flame';
    $tag = $type ? 'button' : 'a';
@endphp
<{{ $tag }} @if ($type) type="{{ $type }}" @else href="{{ $href }}" @endif {{ $attributes->merge(['class' => "group inline-flex items-center gap-3 rounded-full $v pl-5 pr-1.5 py-1.5 text-sm font-bold uppercase tracking-wide transition-colors"]) }}>
    <span>{{ $slot }}</span>
    <span class="grid h-8 w-8 place-items-center rounded-full {{ $dot }} text-snow transition-transform group-hover:rotate-45"><i data-lucide="{{ $icon }}" class="h-4 w-4"></i></span>
</{{ $tag }}>
