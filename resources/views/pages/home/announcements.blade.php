@php
    $announcements = [
        ['label' => 'Admission Open for FYUP 2026', 'url' => 'https://www.admissionucc.in/', 'external' => true],
        ['label' => 'Download Prospectus', 'url' => asset('download/Prospectus 2026.pdf'), 'external' => true],
        ['label' => 'Introducing Uniform From This Session 2026.', 'url' => '#'],
    ];
@endphp

<div class="overflow-hidden bg-accent text-brand">
    <div class="ticker-x flex w-max py-3 text-sm font-semibold">
        @foreach ([false, true] as $duplicate)
            @foreach ($announcements as $item)
                <a href="{{ $item['url'] }}" @if (!empty($item['external'])) target="_blank" rel="noopener" @endif
                    @if ($duplicate) aria-hidden="true" tabindex="-1" @endif
                    class="flex shrink-0 items-center gap-3 px-8 hover:underline">
                    <span class="rounded bg-brand px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-accent">New</span>
                    {{ $item['label'] }}
                </a>
            @endforeach
        @endforeach
    </div>
</div>
