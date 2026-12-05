@php
    $cards = [
        [
            'title' => 'Facilities',
            'url' => 'https://www.uccollegemeghalaya.ac.in/facilities',
            'icon' => 'M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z',
            'items' => [
                ['label' => 'Hostels', 'url' => 'https://www.uccollegemeghalaya.ac.in/facilities#hostels'],
                ['label' => 'Language Lab', 'url' => 'https://www.uccollegemeghalaya.ac.in/facilities#language_lab'],
                ['label' => 'Canteen', 'url' => 'https://www.uccollegemeghalaya.ac.in/facilities#canteen'],
                ['label' => 'Sports', 'url' => 'https://www.uccollegemeghalaya.ac.in/facilities#sports'],
                ['label' => 'Herbal Garden', 'url' => 'https://www.uccollegemeghalaya.ac.in/facilities#garden'],
            ],
        ],
        [
            'title' => 'Student Corner',
            'url' => 'https://www.uccollegemeghalaya.ac.in/student_corner',
            'icon' => 'M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342',
            'items' => [
                ['label' => 'Scholarship', 'url' => 'https://www.uccollegemeghalaya.ac.in/student_corner#scholarship'],
                ['label' => 'Placement Cell', 'url' => 'https://www.uccollegemeghalaya.ac.in/student_corner#placement_cell'],
                ['label' => 'Career guidance cell', 'url' => 'https://www.uccollegemeghalaya.ac.in/student_corner#career_cell'],
                ['label' => 'Anti-Ragging Cell', 'url' => 'https://www.uccollegemeghalaya.ac.in/student_corner#anti_ragging'],
                ['label' => 'Alumni', 'url' => 'https://www.uccollegemeghalaya.ac.in/student_corner#alumni'],
            ],
        ],
        [
            'title' => 'Teachers Corner',
            'url' => null,
            'icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
            'items' => [
                ['label' => 'UGC Regulations 2010', 'url' => 'https://www.uccollegemeghalaya.ac.in/download/UGC_REGULATIONS_2010.pdf'],
                ['label' => 'UGC Regulations 2018', 'url' => 'https://www.uccollegemeghalaya.ac.in/download/UGC_REGULATIONS_2018.pdf'],
                ['label' => 'United Board: Project Grants', 'url' => 'https://unitedboard.org/grant-guidelines/apply-for-a-grant/project-grants/'],
                ['label' => 'United Board: Bamboo Grants', 'url' => 'https://unitedboard.org/grant-guidelines/apply-for-a-grant/bamboo-grants-program/'],
                ['label' => 'College Research Support'],
            ],
        ],
        [
            'title' => 'Programmes/Activities',
            'url' => null,
            'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
            'items' => [
                ['label' => 'Add-on Course', 'url' => 'https://www.uccollegemeghalaya.ac.in/add_on_courses'],
                ['label' => 'Seminars', 'url' => 'https://www.uccollegemeghalaya.ac.in/seminars_publication#seminars'],
                ['label' => 'College Publications', 'url' => 'https://www.uccollegemeghalaya.ac.in/seminars_publication#publications'],
            ],
        ],
    ];
@endphp

<section class="bg-white py-16">
    <div class="mx-auto max-w-7xl px-4">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($cards as $card)
                <div class="group flex flex-col rounded-2xl border border-slate-200 p-6 transition hover:-translate-y-1 hover:border-brand hover:shadow-lg">
                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-brand text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" />
                        </svg>
                    </div>

                    <h5 class="text-lg font-semibold text-brand">
                        @if ($card['url'])
                            <a href="{{ $card['url'] }}" class="hover:text-accent">{{ $card['title'] }}</a>
                        @else
                            {{ $card['title'] }}
                        @endif
                    </h5>

                    <ul class="mt-4 space-y-2 text-sm text-slate-600">
                        @foreach ($card['items'] as $item)
                            <li class="flex gap-2">
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-accent"></span>
                                @if (isset($item['url']))
                                    <a href="{{ $item['url'] }}" target="_blank" rel="noopener" class="hover:text-brand hover:underline">{{ $item['label'] }}</a>
                                @else
                                    <span>{{ $item['label'] }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>
