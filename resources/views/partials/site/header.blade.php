@php
    $menu = [
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Platinum Jubilee', 'url' => route('platinum')],
        [
            'label' => 'About Us',
            'children' => [
                ['label' => "Principal's Message", 'url' => route('about') . '#principal_msg'],
                ['label' => 'Organogram Office Structure', 'url' => asset('download/ORGANOGRAM OFFICE STRUCTURE.pdf')],
                ['label' => 'History', 'url' => route('about') . '#history'],
                ['label' => 'Vision and Mission', 'url' => route('about') . '#vision_mission'],
                ['label' => 'Recognition', 'url' => route('about') . '#affiliation&recognition'],
                ['label' => 'Governing Body', 'url' => route('about') . '#members'],
                ['label' => 'RTI', 'url' => route('about') . '#rti'],
            ],
        ],
        [
            'label' => 'Academics',
            'children' => [
                ['label' => 'Departments', 'url' => route('department')],
                ['label' => 'Courses', 'url' => route('course')],
                ['label' => 'Admissions', 'url' => 'https://www.admissionucc.in', 'external' => true],
                ['label' => 'Examination', 'url' => route('examination')],
                ['label' => 'Library', 'url' => route('examination') . '#library'],
                ['label' => 'UCC Research Grant', 'url' => asset('download/UCC -Reserach Grant Guidelines.pdf'), 'external' => true],
            ],
        ],
        [
            'label' => "Student's Services",
            'children' => [
                ['label' => 'SRC', 'url' => route('student-services') . '#src'],
                ['label' => 'NSS', 'url' => route('student-services') . '#nss'],
                ['label' => 'NCC', 'url' => route('student-services') . '#ncc'],
                ['label' => 'SCM', 'url' => route('student-services') . '#scm'],
                ['label' => 'Transport', 'url' => route('student-services') . '#transport'],
                ['label' => 'Refectories', 'url' => route('student-services') . '#refectories'],
            ],
        ],
        [
            'label' => 'IQAC',
            'children' => [
                ['label' => 'AQAR', 'url' => route('iqac') . '#aqar_minutes'],
                ['label' => 'SSR', 'url' => route('ssr')],
                ['label' => 'Minutes', 'url' => route('iqac') . '#aqar_minutes'],
                ['label' => 'IIQA', 'url' => route('iqac') . '#iiqa'],
                ['label' => 'Reports', 'url' => route('iqac') . '#reports'],
                ['label' => 'Cells under IQAC', 'url' => route('iqac') . '#iqac_cells'],
            ],
        ],
        [
            'label' => 'Downloads',
            'children' => [
                ['label' => 'Question Banks', 'url' => route('downloads') . '#question-banks'],
                ['label' => 'Forms', 'url' => route('downloads') . '#forms'],
                ['label' => 'Holiday Lists', 'url' => asset('download/LIST_OF_HOLIDAYS_2020.pdf'), 'external' => true],
            ],
        ],
        ['label' => 'Contact Us', 'url' => route('contact')],
        ['label' => 'ERP', 'url' => 'https://erp.uccollegemeghalaya.ac.in/', 'external' => true],
    ];
@endphp

<div class="bg-brand text-white">
    <a href="{{ route('platinum') }}" class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2 text-sm hover:bg-brand-light/30">
        <span class="font-medium">Platinum Jubilee Celebration <span class="text-accent">1952 – 2027</span></span>
        <span class="hidden font-semibold text-accent md:inline">Explore &rarr;</span>
    </a>
</div>

<header class="sticky top-0 z-50 border-b border-white/10 bg-brand/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 py-3">
        <a href="{{ route('home') }}" class="shrink-0">
            <img src="{{ asset('assets/images/ucc logo.png') }}" alt="UCC Logo" class="h-14 w-auto">
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Main">
            @foreach ($menu as $item)
                @if (isset($item['children']))
                    <div class="group relative">
                        <button type="button"
                            class="flex items-center gap-1 rounded-md px-3 py-2 text-sm font-medium text-white/90 hover:bg-white/10 hover:text-accent">
                            {{ $item['label'] }}
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div
                            class="invisible absolute left-0 top-full w-64 translate-y-1 rounded-lg border border-slate-200 bg-white py-2 opacity-0 shadow-lg transition group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                            @foreach ($item['children'] as $child)
                                <a href="{{ $child['url'] }}"
                                    @if (!empty($child['external'])) target="_blank" rel="noopener" @endif
                                    class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 hover:text-brand">{{ $child['label'] }}</a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $item['url'] }}"
                        class="rounded-md px-3 py-2 text-sm font-medium text-white/90 hover:bg-white/10 hover:text-accent {{ request()->routeIs('home') && $loop->first ? 'text-accent' : '' }}">
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>

        <button type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu"
            class="rounded-md p-2 text-white hover:bg-white/10 lg:hidden" aria-label="Toggle navigation">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <div id="mobile-menu" data-mobile-menu class="hidden max-h-[75vh] overflow-y-auto border-t border-white/10 bg-brand lg:hidden">
        <ul class="divide-y divide-white/10 px-4 py-2">
            @foreach ($menu as $item)
                <li class="py-1">
                    @if (isset($item['children']))
                        <button type="button" data-submenu-toggle aria-expanded="false"
                            class="flex w-full items-center justify-between py-2 text-left font-medium text-white">
                            {{ $item['label'] }}
                            <span aria-hidden="true">+</span>
                        </button>
                        <ul class="hidden space-y-1 pb-2 pl-4">
                            @foreach ($item['children'] as $child)
                                <li>
                                    <a href="{{ $child['url'] }}"
                                        @if (!empty($child['external'])) target="_blank" rel="noopener" @endif
                                        class="block py-1.5 text-sm text-white/80 hover:text-accent">{{ $child['label'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <a href="{{ $item['url'] }}" class="block py-2 font-medium text-white">{{ $item['label'] }}</a>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</header>
