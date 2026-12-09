@props([
    'name',
    'value' => '',
    'placeholder' => 'Pilih tanggal',
    'autoSubmit' => false,
    'required' => false,
    'roundedFull' => false,
])
@php
    $formatted = '';
    if ($value) {
        try {
            $formatted = \Illuminate\Support\Carbon::parse($value)->locale('id')->translatedFormat('d M Y');
        } catch (\Throwable $e) {
            $formatted = $value;
        }
    }
    $shape = $roundedFull ? '!w-auto !rounded-full' : 'w-full';
@endphp
<div data-date-picker data-placeholder="{{ $placeholder }}" class="relative {{ $roundedFull ? 'inline-flex' : 'block w-full' }} items-center">
    <button type="button" data-date-btn
            {{ $attributes->merge(['class' => "field flex items-center justify-between gap-3 text-left cursor-pointer $shape"]) }}>
        <span data-date-text class="truncate {{ $formatted ? 'text-ink' : 'text-mute' }}">{{ $formatted ?: $placeholder }}</span>
        <i data-lucide="calendar" class="h-4 w-4 shrink-0 text-ink"></i>
    </button>
    <input type="date"
           name="{{ $name }}"
           value="{{ $value }}"
           data-date-input
           @if ($autoSubmit) data-auto-submit="1" @endif
           @if ($required) required @endif
           tabindex="-1"
           aria-hidden="true"
           class="pointer-events-none absolute inset-0 h-full w-full opacity-0">
</div>
