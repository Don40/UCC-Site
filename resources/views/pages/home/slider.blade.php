@php
    $slides = [
        ['image' => 'assets/images/slider/slide-01.jpg', 'title' => 'Come to the Living Water'],
        ['image' => 'assets/images/slider/slide-02.jpg'],
        ['image' => 'assets/images/slider/slide-03.jpg'],
        ['image' => 'assets/images/slider/slide-04.jpg'],
        ['image' => 'assets/images/slider/slide-05.jpg'],
        ['image' => 'assets/images/slider/slide-06.jpg'],
    ];
@endphp

<section class="relative" data-slider aria-label="Campus highlights">
    <div class="relative h-[70vh] min-h-[420px] overflow-hidden bg-brand">
        @foreach ($slides as $i => $slide)
            <div data-slide class="absolute inset-0 transition-opacity duration-1000 {{ $i === 0 ? 'opacity-100' : 'opacity-0' }}">
                <img src="{{ asset($slide['image']) }}" alt="" class="h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                @if (!empty($slide['title']))
                    <div class="absolute inset-x-0 bottom-24 px-6 text-center text-white">
                        <p class="text-3xl font-semibold md:text-5xl">&ldquo;{{ $slide['title'] }}&rdquo;</p>
                    </div>
                @endif
            </div>
        @endforeach

        <button type="button" data-slide-prev aria-label="Previous slide"
            class="absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-white/20 p-2 text-white hover:bg-white/40">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
        </button>
        <button type="button" data-slide-next aria-label="Next slide"
            class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-white/20 p-2 text-white hover:bg-white/40">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
        </button>

        <div class="absolute bottom-6 left-0 right-0 flex justify-center gap-2">
            @foreach ($slides as $i => $slide)
                <button type="button" data-slide-to="{{ $i }}" aria-label="Go to slide {{ $i + 1 }}"
                    class="h-2.5 w-2.5 rounded-full {{ $i === 0 ? 'bg-white' : 'bg-white/50' }}"></button>
            @endforeach
        </div>
    </div>
</section>
