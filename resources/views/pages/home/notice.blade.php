@php
    $notices = [
        ['label' => 'Notification of Reopening of the Institution for the 1st Semester students for the Academic Year 2025-2026', 'url' => 'https://www.uccollegemeghalaya.ac.in/notice/notification-of-reopening-of-the-institution-for-the-1st-semester-students-for-the-academic-year-2025-2026'],
        ['label' => 'Notification of Reopening For 3rd & 5th Semester', 'url' => 'https://www.uccollegemeghalaya.ac.in/notice/notification-of-reopening-for-3rd-5th-semester'],
        ['label' => 'North East NSS Festival Flyer', 'url' => 'https://www.uccollegemeghalaya.ac.in/notice/north-east-nss-festival-flyer'],
        ['label' => 'North East NSS Festival 2025', 'url' => 'https://www.uccollegemeghalaya.ac.in/notice/north-east-nss-festival-2025-1'],
        ['label' => 'Advertisment for Department of Education', 'url' => 'https://www.uccollegemeghalaya.ac.in/notice/advertisment-for-department-of-education-1'],
        ['label' => 'Faculty Development Programme', 'url' => 'https://www.uccollegemeghalaya.ac.in/notice/faculty-development-programme'],
        ['label' => 'Standard Operation Procedure (SOP) for Admission 2025', 'url' => 'https://www.uccollegemeghalaya.ac.in/notice/standard-operation-procedure-sop-for-admission-2025-1'],
        ['label' => 'FYUP Courses and Subject Domains for CUET 2025', 'url' => 'https://www.uccollegemeghalaya.ac.in/notice/fyup-courses-and-subject-domains-for-cuet-2025'],
    ];
@endphp

<section class="bg-white py-16">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="overflow-hidden rounded-2xl bg-black shadow-lg">
                <video class="aspect-video w-full" controls preload="metadata">
                    <source src="{{ asset('assets/download/UCC_Promotional_video.mp4') }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
            <a href="{{ route('student-corner') }}#alumni"
                class="mt-6 inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2 text-sm font-semibold text-white hover:bg-brand-light">
                Notable Alumni &rarr;
            </a>
        </div>

        <aside class="flex flex-col rounded-2xl bg-brand p-6 text-white shadow-lg">
            <h3 class="mb-4 text-2xl font-semibold">Notice <span class="text-accent">Board</span></h3>
            <div class="h-96 overflow-hidden">
                <ul class="ticker-y">
                    @foreach ([false, true] as $duplicate)
                        @foreach ($notices as $notice)
                            <li class="pb-4" @if ($duplicate) aria-hidden="true" @endif>
                                <a href="{{ $notice['url'] }}" target="_blank" rel="noopener"
                                    @if ($duplicate) tabindex="-1" @endif
                                    class="flex gap-3 text-sm leading-relaxed hover:text-accent">
                                    <span class="mt-0.5 shrink-0 rounded bg-accent px-1 text-[10px] font-bold uppercase text-brand">New</span>
                                    <span>{{ $notice['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</section>
