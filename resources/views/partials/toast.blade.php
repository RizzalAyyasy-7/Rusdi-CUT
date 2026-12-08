@php $pesan = session('status') ?? session('error') ?? $errors->first(); @endphp
@if ($pesan)
    <div data-toast role="status" class="fixed right-5 top-5 z-50 flex items-center gap-2 rounded-full bg-ink px-5 py-3 text-sm font-bold text-snow shadow-xl">
        <span class="h-2 w-2 rounded-full {{ session('status') ? 'bg-flame' : 'bg-red-500' }}"></span>{{ $pesan }}
    </div>
@endif
