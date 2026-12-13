<section id="error-404-page" class="w-full max-w-[1280px] mx-auto bg-[#111111] text-white border-t border-white/15">

    <!-- 1. Split-Horizon 404 Hero Banner -->
    <div class="relative bg-[#111111] border-b border-white/15 overflow-hidden">
        <!-- Top White Horizon Band -->
        <div class="hidden lg:block absolute top-0 inset-x-0 h-[112px] bg-white z-0"></div>

        <!-- Subtle Warm Amber-Orange Radial Glow -->
        <div class="absolute top-24 right-10 w-[520px] h-[340px] rounded-full bg-gradient-to-tr from-[#FF5500]/25 via-amber-500/10 to-transparent blur-[115px] pointer-events-none z-0"></div>

        <div class="relative z-10 p-8 sm:p-12 lg:pt-7 lg:px-16 lg:pb-14">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8 lg:mb-12">
                <span class="bg-[#FF5500] text-white text-[11px] font-semibold tracking-widest uppercase px-5 py-2">
                    ERROR 404 • PAGE NOT FOUND
                </span>
                <span class="text-xs font-semibold uppercase tracking-widest text-neutral-400 lg:text-[#0A0A0A]">
                    2–4 JULY 2027 • YASHOBHOOMI (IICC), DWARKA, NEW DELHI
                </span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                <div class="lg:col-span-8">
                    <h1 class="text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.04]">
                        <span class="block text-white lg:text-[#0A0A0A]">404 — That Page</span>
                        <span class="block text-white mt-1">Moved Off The Show Floor.</span>
                    </h1>
                    <p class="text-sm sm:text-base text-neutral-300 mt-6 max-w-2xl leading-relaxed">
                        The link you followed may have been updated or renamed. Explore the complete directory of <strong class="text-white">Wedding India Expo 2027</strong> pages, co-located pavilions, visitor passes, media channels, and exhibitor kits below.
                    </p>
                </div>

                <!-- High-Contrast Return Home & Quick Actions Card -->
                <div class="lg:col-span-4 bg-white text-[#0A0A0A] p-6 sm:p-7 border-t-4 border-[#FF5500]">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">
                        QUICK NAVIGATION
                    </span>
                    <h2 class="text-xl font-bold tracking-tight mt-1">
                        Jump Right Back In
                    </h2>
                    <p class="text-xs text-neutral-600 mt-2 leading-relaxed">
                        Need help finding a stall, brochure, or visitor pass? Call <strong class="text-[#0A0A0A]">+91 999-185-6776</strong>.
                    </p>
                    <div class="mt-5 space-y-2.5">
                        <a href="{{ url('/') }}" class="group flex items-center justify-between w-full bg-[#111111] hover:bg-[#FF5500] text-white px-5 py-3 transition-colors duration-300">
                            <span class="text-xs font-bold uppercase tracking-wider">Back To Homepage</span>
                            <span class="text-[#FF5500] group-hover:text-white font-bold">→</span>
                        </a>
                        <a href="{{ url('/tickets-registration') }}" class="group flex items-center justify-between w-full border border-black/20 hover:border-[#FF5500] text-[#0A0A0A] px-5 py-3 transition-colors duration-300">
                            <span class="text-xs font-bold uppercase tracking-wider">Tickets &amp; Registration</span>
                            <span class="text-[#FF5500] font-bold">→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Complete Site Directory (All Links Organized Into 4 Pillars) -->
    <div class="p-8 sm:p-12 lg:p-16 border-b border-white/15">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">Complete Website Directory</span>
                <h2 class="text-2xl sm:text-4xl font-medium tracking-tight mt-1">All Wedding India Expo 2027 Pages</h2>
            </div>
            <span class="text-xs uppercase tracking-widest text-neutral-400">weddingindiaexpo.com</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Column 1: Core Event & Visitor Pages -->
            <div class="bg-[#161616] border border-white/15 p-6 sm:p-7 flex flex-col justify-between">
                <div>
                    <span class="inline-block px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider">
                        01 • EVENT &amp; VISITORS
                    </span>
                    <h3 class="text-lg font-semibold mt-4 text-white">Show Overview &amp; Passes</h3>
                    <ul class="mt-4 space-y-2.5 border-t border-white/10 pt-4 text-sm text-neutral-300">
                        <li><a href="{{ url('/') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Home — Wedding India Expo 2027</span><span>→</span></a></li>
                        <li><a href="{{ url('/about') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>About The Exhibition</span><span>→</span></a></li>
                        <li><a href="{{ url('/why-visit') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Why Visit &amp; Audience Profile</span><span>→</span></a></li>
                        <li><a href="{{ url('/tickets-registration') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Show Tickets &amp; Visitor Pass</span><span>→</span></a></li>
                        <li><a href="{{ url('/hosted-buyer') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Hosted Buyer &amp; B2B Matchmaking</span><span>→</span></a></li>
                        <li><a href="{{ url('/regional-roadshows') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Join Regional Roadshows</span><span>→</span></a></li>
                    </ul>
                </div>
            </div>

            <!-- Column 2: Exhibitors, Sponsorship & Kits -->
            <div class="bg-[#161616] border border-white/15 p-6 sm:p-7 flex flex-col justify-between">
                <div>
                    <span class="inline-block px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider">
                        02 • EXHIBITORS &amp; KITS
                    </span>
                    <h3 class="text-lg font-semibold mt-4 text-white">Stalls, Tariffs &amp; Founding Partner</h3>
                    <ul class="mt-4 space-y-2.5 border-t border-white/10 pt-4 text-sm text-neutral-300">
                        <li><a href="{{ url('/exhibitor') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Exhibitor Space &amp; Booth Booking</span><span>→</span></a></li>
                        <li><a href="{{ url('/exhibitor/download-brochure') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Download Brochure &amp; Floorplan</span><span>→</span></a></li>
                        <li><a href="{{ url('/founding-partner') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Founding Partner (36 sqm + 9 sqm Free)</span><span>→</span></a></li>
                        <li><a href="{{ url('/sponsorship') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Title &amp; Pavilion Sponsorships</span><span>→</span></a></li>
                        <li><a href="{{ url('/startup-pavilion') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Wedding Startup Pavilion</span><span>→</span></a></li>
                    </ul>
                </div>
            </div>

            <!-- Column 3: Co-Located 2027 Expos -->
            <div class="bg-[#161616] border border-white/15 p-6 sm:p-7 flex flex-col justify-between">
                <div>
                    <span class="inline-block px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider">
                        03 • CO-LOCATED EXPOS
                    </span>
                    <h3 class="text-lg font-semibold mt-4 text-white">Specialized 2027 Pavilions</h3>
                    <ul class="mt-4 space-y-2.5 border-t border-white/10 pt-4 text-sm text-neutral-300">
                        <li><a href="{{ url('/saree-india-expo') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Saree &amp; Ethnic India Expo</span><span>→</span></a></li>
                        <li><a href="{{ url('/photography-videography-india-expo') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Photography &amp; Videography Expo</span><span>→</span></a></li>
                        <li><a href="{{ url('/sweets-catering-india-expo') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Sweets &amp; Catering India Expo</span><span>→</span></a></li>
                        <li><a href="{{ url('/bartender-india-expo') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Bartender India Expo</span><span>→</span></a></li>
                        <li><a href="{{ url('/customize-india-expo') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Customize India Expo</span><span>→</span></a></li>
                        <li><a href="{{ url('/wedding-gift-expo') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Wedding Gift Expo</span><span>→</span></a></li>
                    </ul>
                </div>
            </div>

            <!-- Column 4: Media, Awards, Legal & Contact -->
            <div class="bg-[#161616] border border-white/15 p-6 sm:p-7 flex flex-col justify-between">
                <div>
                    <span class="inline-block px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider">
                        04 • MEDIA, AWARDS &amp; LEGAL
                    </span>
                    <h3 class="text-lg font-semibold mt-4 text-white">TV, Talks, Honors &amp; Policies</h3>
                    <ul class="mt-4 space-y-2.5 border-t border-white/10 pt-4 text-sm text-neutral-300">
                        <li><a href="{{ url('/wedding-india-tv') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Wedding India TV (YouTube)</span><span>→</span></a></li>
                        <li><a href="{{ url('/wedding-insider-talk') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Wedding Insider Talk &amp; Podcast</span><span>→</span></a></li>
                        <li><a href="{{ url('/awards') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Global Excellence &amp; Innovation Awards</span><span>→</span></a></li>
                        <li><a href="{{ url('/contact') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Contact Exhibition Help Desk</span><span>→</span></a></li>
                        <li><a href="{{ url('/privacy-policy') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Privacy Policy (DPDP Act)</span><span>→</span></a></li>
                        <li><a href="{{ url('/terms-and-conditions') }}" class="flex items-center justify-between hover:text-[#FF5500] transition"><span>Terms &amp; Conditions</span><span>→</span></a></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>

    <!-- 3. Bottom Help Desk Strip -->
    <div class="p-8 sm:p-10 lg:px-16 bg-[#151515] flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">THE EXHIBITION NETWORK • EXHIBITION HELP CENTER</span>
            <p class="text-sm sm:text-base text-neutral-300 mt-1">
                Direct Helpline: <a href="tel:+919991856776" class="text-white font-bold hover:text-[#FF5500]">+91 999-185-6776</a> • Email: <a href="mailto:team@weddingindiaexpo.com" class="text-white font-bold hover:text-[#FF5500]">team@weddingindiaexpo.com</a>
            </p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <a href="{{ url('/exhibitor/download-brochure') }}" class="inline-flex items-center gap-2 bg-white text-[#0A0A0A] hover:bg-[#FF5500] hover:text-white px-6 py-3.5 text-xs font-bold uppercase tracking-wider transition">
                <span>Download Brochure →</span>
            </a>
            <a href="{{ url('/contact') }}" class="inline-flex items-center gap-2 bg-[#FF5500] text-white hover:bg-white hover:text-[#0A0A0A] px-6 py-3.5 text-xs font-bold uppercase tracking-wider transition">
                <span>Contact Us →</span>
            </a>
        </div>
    </div>

</section>