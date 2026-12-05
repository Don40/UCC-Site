@php
    $holidays = [
        ['date' => '26th January 2025', 'from' => '2025-01-26', 'to' => '2025-01-26', 'occasion' => 'Republic Day', 'days' => '1'],
        ['date' => '14th March 2025', 'from' => '2025-03-14', 'to' => '2025-03-14', 'occasion' => 'Holi', 'days' => '1'],
        ['date' => '31st March 2025', 'from' => '2025-03-31', 'to' => '2025-03-31', 'occasion' => 'Id-ul-Fitr', 'days' => '1'],
        ['date' => '18th April 2025', 'from' => '2025-04-18', 'to' => '2025-04-18', 'occasion' => 'Good Friday', 'days' => '1'],
        ['date' => '7th June 2025', 'from' => '2025-06-07', 'to' => '2025-06-07', 'occasion' => 'Id-ul-Zuha (Bakrid)', 'days' => '1'],
        ['date' => '22nd June 2025', 'from' => '2025-06-22', 'to' => '2025-06-22', 'occasion' => 'Rev. Thomas Jones Day', 'days' => '1'],
        ['date' => '14th July 2025', 'from' => '2025-07-14', 'to' => '2025-07-14', 'occasion' => 'Beh Dienkhlam', 'days' => '1'],
        ['date' => '17th July 2025', 'from' => '2025-07-17', 'to' => '2025-07-17', 'occasion' => 'U Tirot Sing Day', 'days' => '1'],
        ['date' => '15th August 2025', 'from' => '2025-08-15', 'to' => '2025-08-15', 'occasion' => 'Independence Day', 'days' => '1'],
        ['date' => '16th August 2025', 'from' => '2025-08-16', 'to' => '2025-08-16', 'occasion' => 'Janmashtami', 'days' => '1'],
        ['date' => '1st October 2025', 'from' => '2025-10-01', 'to' => '2025-10-01', 'occasion' => 'Maha Navami (Durga Puja)', 'days' => '1'],
        ['date' => '2nd October 2025', 'from' => '2025-10-02', 'to' => '2025-10-02', 'occasion' => 'Mahatma Gandhi’s Birthday/ Dusherra', 'days' => '1'],
        ['date' => '20th October 2025', 'from' => '2025-10-20', 'to' => '2025-10-20', 'occasion' => 'Diwali', 'days' => '1'],
        ['date' => '7th November 2025', 'from' => '2025-11-07', 'to' => '2025-11-07', 'occasion' => 'Wangala Festival', 'days' => '1'],
        ['date' => '23rd November 2025', 'from' => '2025-11-23', 'to' => '2025-11-23', 'occasion' => 'Seng Kut Snem', 'days' => '1'],
        ['date' => '12th December 2025', 'from' => '2025-12-12', 'to' => '2025-12-12', 'occasion' => 'Pa Togan Nengminja Sangma', 'days' => '1'],
        ['date' => '18th December 2025', 'from' => '2025-12-18', 'to' => '2025-12-18', 'occasion' => 'Death Anniversary of SoSo Tham', 'days' => '1'],
        ['date' => '24th - 27th December 2025', 'from' => '2025-12-24', 'to' => '2025-12-27', 'occasion' => 'Christmas', 'days' => '4'],
        ['date' => '30th December 2025', 'from' => '2025-12-30', 'to' => '2025-12-30', 'occasion' => 'Death Anniversary of U Kiang Nangbah', 'days' => '1'],
        ['date' => '20th Dec 2025 - 5th Feb 2026', 'from' => '2025-12-20', 'to' => '2026-02-05', 'occasion' => 'Winter Holidays (Teaching Staff & Students)', 'days' => '47 (Tentative)'],
        ['date' => '20th Dec 2025 - 14th Jan 2026', 'from' => '2025-12-20', 'to' => '2026-01-14', 'occasion' => 'Winter Holidays (Administrative Staff)', 'days' => '25 (Tentative)'],
    ];
@endphp

<section class="bg-slate-100 py-16">
    <div class="mx-auto max-w-7xl px-4">
        <div class="mb-10">
            <p class="text-sm font-semibold uppercase tracking-widest text-brand-light">Calendar</p>
            <h3 class="mt-2 text-3xl font-semibold text-brand">Academic Calendar 2026</h3>
        </div>

        <div class="grid gap-8 lg:grid-cols-5">
            <div class="lg:col-span-2">
                <div class="rounded-2xl bg-white p-6 shadow-sm" data-calendar data-events="{{ json_encode(array_map(fn ($h) => ['from' => $h['from'], 'to' => $h['to'], 'occasion' => $h['occasion']], $holidays)) }}">
                    <div class="mb-4 flex items-center justify-between">
                        <button type="button" data-calendar-prev aria-label="Previous month"
                            class="rounded-full p-2 text-brand hover:bg-slate-100">&larr;</button>
                        <h4 class="font-semibold text-brand" data-calendar-title></h4>
                        <button type="button" data-calendar-next aria-label="Next month"
                            class="rounded-full p-2 text-brand hover:bg-slate-100">&rarr;</button>
                    </div>
                    <div class="mb-2 grid grid-cols-7 text-center text-xs font-semibold uppercase text-slate-500">
                        <div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div><div>Sun</div>
                    </div>
                    <div class="grid grid-cols-7 gap-1" data-calendar-days></div>
                    <p class="mt-4 flex items-center gap-2 text-xs text-slate-500">
                        <span class="inline-block h-3 w-3 rounded bg-accent/25"></span> Holiday
                    </p>
                </div>

                <div class="mt-6 space-y-3 rounded-2xl bg-white p-6 text-sm text-slate-600 shadow-sm">
                    <p>Depending on the State Govt. notification the date may be altered.</p>
                    <p>Local holidays will be declared as and when declared by the Deputy Commissioner.</p>
                    <a href="https://www.uccollegemeghalaya.ac.in/download/LIST_OF_HOLIDAYS_2025.pdf" target="_blank" rel="noopener"
                        class="inline-flex items-center gap-2 font-semibold text-brand hover:text-accent">
                        Download Holiday Lists (2026) &darr;
                    </a>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm lg:col-span-3">
                <div class="h-[640px] overflow-y-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="sticky top-0 bg-brand text-white">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Date</th>
                                <th class="px-4 py-3 font-semibold">Occasion</th>
                                <th class="px-4 py-3 font-semibold">No. of Days</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($holidays as $holiday)
                                <tr class="hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-4 py-3 text-slate-700">{{ $holiday['date'] }}</td>
                                    <td class="px-4 py-3 text-slate-800">{{ $holiday['occasion'] }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $holiday['days'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
