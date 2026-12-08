@props(['dark' => false])
<a href="{{ url('/') }}" aria-label="Rusdi Cut beranda" {{ $attributes->merge(['class' => 'display text-2xl ' . ($dark ? 'text-snow' : 'text-ink')]) }}>Rusdi Cut<span class="text-flame">.</span></a>
