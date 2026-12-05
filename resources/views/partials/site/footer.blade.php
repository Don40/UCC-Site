<footer class="bg-brand text-slate-200">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 md:grid-cols-2 lg:grid-cols-4">
        <div>
            <img src="{{ asset('assets/images/ucc logo.png') }}" alt="Union Christian College" class="mb-5 h-16 w-auto rounded bg-white p-1">
            <p class="font-semibold uppercase text-white">Union Christian College</p>
            <p class="mt-2 text-sm leading-relaxed">P.O.- U.C.C, Umiam Khwan, Ri-Bhoi District<br>Pin Code-793122, Meghalaya</p>
            <a href="{{ route('contact') }}" class="mt-3 inline-block text-sm text-accent hover:underline">Contact us &rarr;</a>
        </div>

        <div>
            <h5 class="mb-4 font-semibold text-white">Quick Links</h5>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('department') }}" class="hover:text-accent">Departments</a></li>
                <li><a href="{{ route('course') }}" class="hover:text-accent">Courses</a></li>
                <li><a href="https://www.admissionucc.in/" target="_blank" rel="noopener" class="hover:text-accent">Admissions</a></li>
                <li><a href="{{ route('examination') }}" class="hover:text-accent">Examination</a></li>
                <li><a href="{{ route('examination.library') }}" class="hover:text-accent">Library</a></li>
            </ul>
        </div>

        <div>
            <h5 class="mb-4 font-semibold text-white">IQAC</h5>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('iqac.aqar') }}" class="hover:text-accent">AQAR</a></li>
                <li><a href="{{ route('iqac.ssr') }}" class="hover:text-accent">SSR</a></li>
                <li><a href="{{ route('iqac.minutes') }}" class="hover:text-accent">Minutes</a></li>
                <li><a href="{{ route('iqac.reports') }}" class="hover:text-accent">Reports</a></li>
                <li><a href="{{ route('iqac.cells') }}" class="hover:text-accent">Cells under IQAC</a></li>
            </ul>
        </div>

        <div>
            <h5 class="mb-4 font-semibold text-white">Courses Offered</h5>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('course') }}" class="hover:text-accent">BCA</a></li>
                <li><a href="{{ route('course') }}" class="hover:text-accent">B.Com</a></li>
                <li><a href="{{ route('course') }}" class="hover:text-accent">B.A</a></li>
                <li><a href="{{ route('course') }}" class="hover:text-accent">B.Sc</a></li>
                <li><a href="{{ route('course.add_on_courses') }}" class="hover:text-accent">Add-on Courses</a></li>
            </ul>

            <h5 class="mb-3 mt-6 font-semibold text-white">Follow Us</h5>
            <div class="flex gap-3 text-sm">
                <a href="https://twitter.com/MeghalayaUnion" target="_blank" rel="noopener" class="rounded-full border border-white/30 px-3 py-1 hover:border-accent hover:text-accent">X / Twitter</a>
                <a href="https://www.instagram.com/ucc_meghalaya" target="_blank" rel="noopener" class="rounded-full border border-white/30 px-3 py-1 hover:border-accent hover:text-accent">Instagram</a>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-5 text-sm">
            <a href="https://unionchristiancollege.is-best.net/iqac" target="_blank" rel="noopener" title="Reach us at - drklukes@gmail.com or +91-8794253833" class="hover:text-white">
                Designed &amp; Developed by <span class="text-accent">Dawn R Kharlukhi</span>
            </a>
        </div>
    </div>
</footer>
