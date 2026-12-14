<main>
    @php
        $defaultTitle = "Wedding Gift Expo 2027 | India's Exclusive & Luxurious International Destination Wedding & Tourism Expo | 2–4 July 2027 | Yashobhoomi Delhi, India";
        $defaultDescription = "Wedding Gift Expo 2027 at Wedding India Expo 2027 is a flagship wedding expo and India's premier upcoming tourism expo, bringing an exclusive, luxurious international destination wedding exhibition to Yashobhoomi (IICC), New Delhi, India from 2–4 July 2027.";
        $defaultImage = asset('public/wedding_india.svg');
        $defaultKeywords = 'wedding india expo 2027, wedding gift expo, yashobhoomi dwarka new delhi, destination wedding expo india, luxury wedding gifting';

        switch ($board ?? null) {
            case 'saree-india-expo':
                $pageTitle = 'Saree India Expo 2027 | Bridal Silks, Handlooms & Trousseau | Yashobhoomi Delhi';
                $metaDescription = 'Exhibit silk weaves, handloom clusters, bridal sarees, and trousseau collections at Saree India Expo 2027 at Yashobhoomi (IICC), New Delhi.';
                $metaImage = asset('public/saree_india_expo.svg');
                $metaKeywords = 'saree india expo 2027, banarasi silk saree expo, kanjivaram handloom trade show, bridal trousseau delhi, wedding india expo';
                break;

            case 'photography-videography-india-expo':
                $pageTitle = 'Photography & Videography India Expo 2027 | Cinema Gear & Studios | Yashobhoomi Delhi';
                $metaDescription = 'Showcase cameras, lenses, drones, lighting, wedding studios, and fine-art album labs at Photography & Videography India Expo 2027 at Yashobhoomi, New Delhi.';
                $metaImage = asset('public/photography_videography_expo.svg');
                $metaKeywords = 'photography videography india expo 2027, cinema gear expo india, wedding photography studios delhi, camera lens exhibition yashobhoomi';
                break;

            case 'sweets-catering-india-expo':
                $pageTitle = 'Sweets & Catering India Expo 2027 | Wedding Food & Mithai Pavilion | Yashobhoomi Delhi';
                $metaDescription = 'Connect with wedding planners, hoteliers, and HNI families for wedding catering, artisanal mithai, and luxury food showcases at Yashobhoomi, New Delhi.';
                $metaImage = asset('public/sweets_catering_expo.svg');
                $metaKeywords = 'sweets catering india expo 2027, wedding catering expo india, luxury mithai hampers delhi, banquet food exhibition yashobhoomi';
                break;

            case 'bartender-india-expo':
                $pageTitle = 'Bartender India Expo 2027 | Wedding Wine & Mixology Experience | Yashobhoomi Delhi';
                $metaDescription = 'Exhibit luxury mobile bars, craft mixology, wines, zero-proof beverages, and barware at Bartender India Expo 2027 at Yashobhoomi, New Delhi.';
                $metaImage = asset('public/bartender_india_expo.svg');
                $metaKeywords = 'bartender india expo 2027, wedding cocktail bar expo, wine mixology exhibition india, luxury bar setup delhi';
                break;

            case 'customize-india-expo':
                $pageTitle = 'Customize India Expo 2027 | Bespoke Invitations, Hampers & Decor | Yashobhoomi Delhi';
                $metaDescription = 'Showcase bespoke wedding invitations, luxury hampers, trousseau trunks, and custom event fabrication at Customize India Expo 2027 at Yashobhoomi, New Delhi.';
                $metaImage = asset('public/customize_india_expo.svg');
                $metaKeywords = 'customize india expo 2027, bespoke wedding invitations india, custom wedding hampers delhi, event fabrication expo yashobhoomi';
                break;

            case 'wedding-gift-expo':
                $pageTitle = $meta['title'] ?? $defaultTitle;
                $metaDescription = $meta['description'] ?? $defaultDescription;
                $metaImage = $meta['image'] ?? $defaultImage;
                $metaKeywords = $meta['keywords'] ?? $defaultKeywords;
                break;

            default:
                $pageTitle = $meta['title'] ?? $defaultTitle;
                $metaDescription = $meta['description'] ?? $defaultDescription;
                $metaImage = $meta['image'] ?? $defaultImage;
                $metaKeywords = $meta['keywords'] ?? $defaultKeywords;
                break;
        }

        $metaUrl = $meta['url'] ?? url()->current();
    @endphp


    @if($board == 'visitor_profile')
        <section class="py-16 bg-gradient-to-b from-rose-50 to-white">
            <div class="max-w-7xl mx-auto px-6">

                <div class="text-center mb-12">
                    <span class="inline-block bg-rose-100 text-rose-700 px-4 py-1 rounded-full text-sm font-semibold">
                        Visitor Profile
                    </span>

                    <h2 class="mt-4 text-4xl font-bold text-gray-900">
                        Who Will Visit Wedding India Expo?
                    </h2>

                    <p class="mt-4 text-lg text-gray-600 max-w-3xl mx-auto">
                        Connect with India's most influential wedding professionals, hospitality leaders,
                        tourism partners, luxury brands, and families planning unforgettable destination weddings.
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

                    <!-- Card -->
                    <div class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-rose-100 rounded-full flex items-center justify-center text-rose-600">
                            💍
                        </div>
                        <h3 class="mt-4 font-semibold text-gray-800">
                            Wedding Planners
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Destination Wedding Specialists
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-blue-100 rounded-full flex items-center justify-center text-blue-600">
                            🏨
                        </div>
                        <h3 class="mt-4 font-semibold text-gray-800">
                            Hotels & Resorts
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Wedding Venues
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-green-100 rounded-full flex items-center justify-center text-green-600">
                            🌍
                        </div>
                        <h3 class="mt-4 font-semibold text-gray-800">
                            Tourism Boards
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Convention Bureaus
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-sky-100 rounded-full flex items-center justify-center text-sky-600">
                            ✈️
                        </div>
                        <h3 class="mt-4 font-semibold text-gray-800">
                            Airlines
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Travel Companies
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-amber-100 rounded-full flex items-center justify-center text-amber-600">
                            🍽️
                        </div>
                        <h3 class="mt-4 font-semibold text-gray-800">
                            Caterers
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Luxury Hospitality Brands
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-purple-100 rounded-full flex items-center justify-center text-purple-600">
                            🎉
                        </div>
                        <h3 class="mt-4 font-semibold text-gray-800">
                            Decor Companies
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Event Production
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-pink-100 rounded-full flex items-center justify-center text-pink-600">
                            📸
                        </div>
                        <h3 class="mt-4 font-semibold text-gray-800">
                            Photography
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Entertainment Professionals
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-yellow-100 rounded-full flex items-center justify-center text-yellow-600">
                            👗
                        </div>
                        <h3 class="mt-4 font-semibold text-gray-800">
                            Bridal Fashion
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Jewellery Brands
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600">
                            💻
                        </div>
                        <h3 class="mt-4 font-semibold text-gray-800">
                            Wedding Technology
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Digital Solutions
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-red-100 rounded-full flex items-center justify-center text-red-600">
                            ❤️
                        </div>
                        <h3 class="mt-4 font-semibold text-gray-800">
                            Couples & Families
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Wedding Planning
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-cyan-100 rounded-full flex items-center justify-center text-cyan-600">
                            🤝
                        </div>
                        <h3 class="mt-4 font-semibold text-gray-800">
                            Corporate Buyers
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Event Procurement
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 text-center">
                        <div class="w-16 h-16 mx-auto bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600">
                            ✨
                        </div>
                        <h3 class="mt-4 font-semibold text-gray-800">
                            Luxury Lifestyle
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Premium Buyers
                        </p>
                    </div>

                </div>

            </div>
        </section>
    @elseif($board == 'founding-partner')
        <section id="founding-partner-page" class="w-full max-w-[1280px] mx-auto bg-[#111111] text-white border-t border-white/15">

            <!-- 1. Split-Horizon Hero Banner: Founding Partner Privilege -->
            <div class="relative bg-[#111111] border-b border-white/15 overflow-hidden">
                <!-- Top White Horizon Band -->
                <div class="hidden lg:block absolute top-0 inset-x-0 h-[112px] bg-white z-0"></div>

                <!-- Subtle Warm Amber-Orange Glow -->
                <div class="absolute top-24 right-10 w-[520px] h-[340px] rounded-full bg-gradient-to-tr from-[#FF5500]/25 via-amber-500/10 to-transparent blur-[115px] pointer-events-none z-0"></div>

                <div class="relative z-10 p-8 sm:p-12 lg:pt-7 lg:px-16 lg:pb-14">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-8 lg:mb-12">
                        <span class="bg-[#FF5500] text-white text-[11px] font-semibold tracking-widest uppercase px-5 py-2 rounded-full shadow-md">
                            FOUNDING PARTNER PROGRAM • LIMITED PAVILION SLOTS
                        </span>
                        <span class="text-xs font-semibold uppercase tracking-widest text-neutral-400 lg:text-[#0A0A0A]">
                            02 – 04 July 2027 • YASHOBHOOMI (IICC), NEW DELHI
                        </span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                        <div class="lg:col-span-8">
                            <h1 class="text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.04]">
                                <span class="block text-white lg:text-[#0A0A0A]">Become A Founding</span>
                                <span class="block text-white mt-1">Partner Of WIE 2027.</span>
                            </h1>
                            <p class="text-sm sm:text-base text-neutral-300 mt-6 max-w-2xl leading-relaxed">
                                Book a flagship <strong class="text-white">36 sqm Pavilion Space</strong> at <strong class="text-white">Wedding India Expo 2027</strong> (Yashobhoomi, Dwarka, New Delhi) at <strong class="text-white">Founding Partner Special Rates</strong>—and unlock a <strong class="text-[#FF5500]">Complimentary 9 sqm Booth Next Year</strong> plus year-round access to Podcasts, Business Magazines, Executive Interviews, and Premium B2B Deal Rooms.
                            </p>
                        </div>

                        <!-- High-Contrast Founding Partner Flagship Offer Card -->
                        <div class="lg:col-span-4 bg-white text-[#0A0A0A] p-6 sm:p-8 border-t-4 border-[#FF5500]">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">
                                BOOK 36 SQM • GET 9 SQM FREE NEXT YEAR
                            </span>
                            <div class="mt-2">
                                <span class="text-2xl sm:text-3xl font-bold tracking-tight block">36 sqm + 9 sqm Free</span>
                                <span class="text-xs font-bold uppercase tracking-wider text-neutral-600">
                                    Founding Partner Special Rates
                                </span>
                            </div>
                            <p class="text-xs text-neutral-600 mt-3 leading-relaxed">
                                Lock in prime anchor placement for 2027, receive a free 9 sqm exhibition stall in the 2028 edition, and get full media & hosted-buyer privileges.
                            </p>
                            <a href="#founding-partner-application" class="mt-5 group flex items-center justify-between w-full bg-[#111111] hover:bg-[#FF5500] text-white px-5 py-3.5 transition-colors duration-300">
                                <span class="text-xs font-bold uppercase tracking-wider">Claim Founding Partner Slot</span>
                                <svg class="w-4 h-4 text-[#FF5500] group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17M17 17H7V7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Core Founding Partner Value Strip (4 High-Impact Numbers) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 border-b border-white/15 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">01 / FLAGSHIP PAVILION</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">36 sqm</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Prime Anchor Booth At Yashobhoomi</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">02 / NEXT-YEAR BONUS</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2 text-[#FF5500]">9 sqm Free</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Complimentary Space In Next Edition</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">03 / PREFERENTIAL TARIFF</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">Special Rates</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Locked Founding Partner Pricing</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">04 / 365-DAY MEDIA</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">All-Access</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Podcast • Magazine • Interviews</p>
                </div>
            </div>

            <!-- 3. Six Exclusive Founding Partner Privileges -->
            <div class="p-8 sm:p-12 lg:p-16 border-b border-white/15">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">All-Inclusive Founding Partner Ecosystem</span>
                        <h2 class="text-2xl sm:text-4xl font-medium tracking-tight mt-1">What You Unlock As A Founding Partner</h2>
                    </div>
                    <span class="text-xs uppercase tracking-widest text-neutral-400">2027 Edition + 2028 Carry-Forward Benefits</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <!-- Privilege 1: 36 sqm Pavilion + Special Rates -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                        <div>
                            <div class="relative h-20 bg-[#111111] border-b border-white/10 px-6 flex items-center justify-between">
                                <div class="absolute top-0 inset-x-0 h-[40%] bg-white"></div>
                                <span class="relative z-10 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">
                                    01 • 36 SQM PAVILION
                                </span>
                                <span class="relative z-10 text-xs font-mono text-neutral-300">SPECIAL RATES</span>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-semibold tracking-tight">36 sqm Flagship Space At Special Rates</h3>
                                <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                    Command high-footfall island or multi-side open pavilion space at <strong class="text-white">Yashobhoomi (IICC), New Delhi</strong> with preferential Founding Partner sq. mtr. tariffs and priority hall placement.
                                </p>
                            </div>
                        </div>
                        <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10 text-xs font-semibold text-neutral-300">
                            Prime Entrance & Main Aisle Visibility
                        </div>
                    </div>

                    <!-- Privilege 2: Next Year 9 sqm Free -->
                    <div class="bg-[#161616] border border-[#FF5500] flex flex-col justify-between overflow-hidden">
                        <div>
                            <div class="relative h-20 bg-[#111111] border-b border-white/10 px-6 flex items-center justify-between">
                                <div class="absolute top-0 inset-x-0 h-[40%] bg-white"></div>
                                <span class="relative z-10 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">
                                    02 • NEXT-YEAR GUARANTEE
                                </span>
                                <span class="relative z-10 text-xs font-mono text-[#FF5500] font-bold">₹0 SPACE FEE</span>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-semibold tracking-tight">Get Next Year 9 mtr (9 sqm) Free</h3>
                                <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                    Every Founding Partner who books 36 sqm in 2027 automatically secures a <strong class="text-white">complimentary 9 sqm turnkey stall</strong> in the next annual Wedding India Expo edition—guaranteeing two consecutive years of show presence.
                                </p>
                            </div>
                        </div>
                        <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10 text-xs font-semibold text-[#FF5500]">
                            2-Edition Continuity Built Into One Booking
                        </div>
                    </div>

                    <!-- Privilege 3: Premium Business Opportunities -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                        <div>
                            <div class="relative h-20 bg-[#111111] border-b border-white/10 px-6 flex items-center justify-between">
                                <div class="absolute top-0 inset-x-0 h-[40%] bg-white"></div>
                                <span class="relative z-10 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">
                                    03 • B2B DEAL ACCESS
                                </span>
                                <span class="relative z-10 text-xs font-mono text-neutral-300">VIP BUYERS</span>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-semibold tracking-tight">Premium Business Opportunities</h3>
                                <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                    Direct access to <strong class="text-white">Hosted Buyer Lounges, 1-on-1 B2B matchmaking</strong> with top destination wedding planners, NRI family offices, luxury hospitality chains, and state roadshow circuits.
                                </p>
                            </div>
                        </div>
                        <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10 text-xs font-semibold text-neutral-300">
                            Curated Decision-Maker Introductions
                        </div>
                    </div>

                    <!-- Privilege 4: Dedicated Podcast Episodes -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                        <div>
                            <div class="relative h-20 bg-[#111111] border-b border-white/10 px-6 flex items-center justify-between">
                                <div class="absolute top-0 inset-x-0 h-[40%] bg-white"></div>
                                <span class="relative z-10 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">
                                    04 • PODCAST & WEDDING TV
                                </span>
                                <span class="relative z-10 text-xs font-mono text-neutral-300">VIDEO SERIES</span>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-semibold tracking-tight">Featured Podcast & Talk Show</h3>
                                <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                    Record an exclusive leadership podcast episode on <strong class="text-white">Wedding India TV & Smart Business Talk Show</strong>—distributed across YouTube, LinkedIn, Instagram, and B2B buyer networks.
                                </p>
                            </div>
                        </div>
                        <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10 text-xs font-semibold text-neutral-300">
                            Studio Production + Multi-Channel Distribution
                        </div>
                    </div>

                    <!-- Privilege 5: Business Magazine Cover & Editorial -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                        <div>
                            <div class="relative h-20 bg-[#111111] border-b border-white/10 px-6 flex items-center justify-between">
                                <div class="absolute top-0 inset-x-0 h-[40%] bg-white"></div>
                                <span class="relative z-10 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">
                                    05 • BUSINESS MAGAZINE
                                </span>
                                <span class="relative z-10 text-xs font-mono text-neutral-300">PRINT + DIGITAL</span>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-semibold tracking-tight">Business Magazine Feature & Print Ad</h3>
                                <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                    Full-page brand profile and print advertisement across <strong class="text-white">Wedding India Magazine</strong> and <strong class="text-white">GTTC India</strong> diplomatic/tourism board editions for 2 years.
                                </p>
                            </div>
                        </div>
                        <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10 text-xs font-semibold text-neutral-300">
                            Circulated To Embassies, Tourism Boards & Planners
                        </div>
                    </div>

                    <!-- Privilege 6: Executive Interviews & Stage Authority -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                        <div>
                            <div class="relative h-20 bg-[#111111] border-b border-white/10 px-6 flex items-center justify-between">
                                <div class="absolute top-0 inset-x-0 h-[40%] bg-white"></div>
                                <span class="relative z-10 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">
                                    06 • EXECUTIVE INTERVIEWS
                                </span>
                                <span class="relative z-10 text-xs font-mono text-neutral-300">MEDIA DESK</span>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-semibold tracking-tight">1-on-1 Interviews & Keynote Recognition</h3>
                                <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                    On-floor founder interviews, press releases, keynote panel seating, and VIP recognition at the <strong class="text-white">Global Excellence & Innovation Awards</strong> gala.
                                </p>
                            </div>
                        </div>
                        <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10 text-xs font-semibold text-neutral-300">
                            Official Founding Partner Plaque & Stage Honor
                        </div>
                    </div>

                </div>
            </div>

            <!-- 4. Founding Partner Application & Special Rate Request Form -->
            <div id="founding-partner-application" class="p-8 sm:p-12 lg:p-16">
                <div class="max-w-5xl mx-auto bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] p-8 sm:p-12">
                    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-black/10">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">PRIORITY ALLOCATION • FOUNDING PARTNER DESK</span>
                            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1">
                                Apply For Founding Partner Special Rates (36 sqm + 9 sqm Free)
                            </h2>
                            <p class="text-xs sm:text-sm text-neutral-600 mt-1">
                                Share your details below—our leadership team will send the 36 sqm pavilion layout, Founding Partner tariff sheet, and podcast/magazine schedule.
                            </p>
                        </div>
                        <span class="bg-[#111111] text-white text-xs font-bold px-4 py-2 rounded-full">
                            Direct Line: 999-185-6776
                        </span>
                    </div>

                    <form method="POST" action="#" class="mt-8 space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Founder / Director Name *</label>
                                <input type="text" name="name" placeholder="Enter your full name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Brand / Company Name *</label>
                                <input type="text" name="company" placeholder="Your organization name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Phone / WhatsApp *</label>
                                <input type="tel" name="phone" placeholder="+91 999-185-6776" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Official Email *</label>
                                <input type="email" name="email" placeholder="founder@company.com" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Industry Vertical *</label>
                                <select name="vertical" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                    <option value="Luxury Hotels, Palaces & Destination Venues">Luxury Hotels, Palaces & Destination Venues</option>
                                    <option value="Bridal Sarees, Couture & Heritage Jewelry">Bridal Sarees, Couture & Heritage Jewelry</option>
                                    <option value="Royal Wedding Caterers & Hospitality Groups">Royal Wedding Caterers & Hospitality Groups</option>
                                    <option value="National & International Tourism Boards">National & International Tourism Boards</option>
                                    <option value="Luxury Decor, Production & Event Architecture">Luxury Decor, Production & Event Architecture</option>
                                    <option value="Gifting, Banquets & Wedding Technology">Gifting, Banquets & Wedding Technology</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Space & Media Package *</label>
                                <select name="package" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                    <option value="Founding Partner 36 sqm + Next Year 9 sqm Free">Founding Partner 36 sqm + Next Year 9 sqm Free</option>
                                    <option value="Founding Partner 36 sqm + Podcast & Magazine Cover">Founding Partner 36 sqm + Podcast & Magazine Cover</option>
                                    <option value="Custom Pavilion (54 sqm / 72 sqm) + Next Year 9 sqm Free">Custom Pavilion (54 sqm / 72 sqm) + Next Year 9 sqm Free</option>
                                    <option value="Request Founding Partner Special Rate Card">Request Founding Partner Special Rate Card</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">
                                Preferred Hall Location, Podcast Topic Or Business Goals
                            </label>
                            <textarea rows="3" name="notes" placeholder="Let us know your preferred pavilion orientation, target buyers, or podcast/magazine interview focus..." class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]"></textarea>
                        </div>

                        <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-black/10">
                            <span class="text-xs text-neutral-600">
                                July 2–4, 2027 • Yashobhoomi (IICC), Dwarka, New Delhi • team@weddingindiaexpo.com
                            </span>
                            <button type="submit" class="inline-flex items-center justify-center gap-3 bg-[#111111] hover:bg-[#FF5500] text-white px-8 py-4 text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer">
                                <span>Request Founding Partner Special Rates →</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </section>
    @elseif($board == 'advertising-sponsorship')
        <section class="relative overflow-hidden bg-white border border-gray-200 rounded-xl p-10 md:p-14 min-h-[500px]">

            <!-- Top Right -->
            <div class="absolute top-8 right-8">
                <h2 class="text-[#ff3300] text-3xl font-black uppercase leading-none text-right">
                    Know Your<br>Audience
                </h2>
            </div>

            <!-- Main Heading -->
            <div class="relative z-10 max-w-5xl">
                <h1 class="text-[72px] md:text-[110px] lg:text-[125px] font-black leading-[0.9] tracking-[-0.06em] text-neutral-900">
                    Smart<br>
                    Business<br>
                    Opportunities
                </h1>
            </div>

            <!-- Bottom Right Arrow -->
            <div class="absolute bottom-12 right-12">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-16 h-16 text-[#ff3300]"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 5L5 19M19 19H5V5" />
                </svg>
            </div>

        </section>

        <x-promoteyourbrand />
        <section id="register-talk-show" class="w-full max-w-[1280px] mx-auto bg-[#111111] text-white border-t border-white/15">

            <!-- 1. Editorial Intro & Event Details Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 border-b border-white/15">
                <div class="lg:col-span-7 p-8 sm:p-12 lg:p-16 border-b lg:border-b-0 lg:border-r border-white/15 flex flex-col justify-between">
                    <div>
                        <span class="inline-block bg-[#FF5500] text-white text-[11px] font-semibold tracking-widest uppercase px-4 py-1.5 rounded-full mb-6">
                            WEDDING INDIA TV LIVE STAGE
                        </span>
                        <h2 class="text-3xl sm:text-5xl font-medium tracking-[-0.03em] leading-[1.08]">
                            Unfiltered Conversations on <span class="text-neutral-400">Destination Weddings & Luxury Hospitality.</span>
                        </h2>
                    </div>
                    <p class="text-sm sm:text-base text-neutral-400 mt-8 max-w-xl leading-relaxed">
                        Join India’s leading wedding planners, hoteliers, tourism boards, and luxury couturiers for live panel discussions, B2B growth playbooks, and fireside interviews at Yashobhoomi.
                    </p>
                </div>

                <div class="lg:col-span-5 bg-white text-[#0A0A0A] p-8 sm:p-12 lg:p-16 flex flex-col justify-between">
                    <div class="space-y-6">
                        <div class="border-b border-black/10 pb-4">
                            <span class="block text-[11px] font-semibold uppercase tracking-widest text-neutral-500">Dates & Timing</span>
                            <p class="text-xl sm:text-2xl font-semibold tracking-tight mt-1">July 2–4, 2027 • 11:30 AM Onwards</p>
                        </div>
                        <div class="border-b border-black/10 pb-4">
                            <span class="block text-[11px] font-semibold uppercase tracking-widest text-neutral-500">Venue Stage</span>
                            <p class="text-xl sm:text-2xl font-semibold tracking-tight mt-1">Main Concourse Arena, Yashobhoomi (IICC), New Delhi</p>
                        </div>
                    </div>

                    <div class="mt-8 pt-2">
                        <a href="#book-seat" class="group inline-flex items-center justify-between w-full bg-[#111111] hover:bg-[#FF5500] text-white px-6 py-4 transition-colors duration-300">
                            <span class="text-sm font-semibold uppercase tracking-wider">Reserve Talk Show Pass</span>
                            <svg class="w-5 h-5 text-[#FF5500] group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17M17 17H7V7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2. Featured Speakers Grid -->
            <div class="p-8 sm:p-12 lg:p-16 border-b border-white/15">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">Featured Voices</span>
                        <h3 class="text-2xl sm:text-4xl font-medium tracking-tight mt-1">Keynote Speakers & Panelists</h3>
                    </div>
                    <span class="text-xs uppercase tracking-widest text-neutral-400">01 / 03 — Season 2027</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Speaker Card 1 -->
                    <div class="group relative bg-[#161616] border border-white/15 overflow-hidden flex flex-col">
                        <div class="relative h-72 bg-[#111111] overflow-hidden">
                            <div class="absolute top-0 inset-x-0 h-[24%] bg-white"></div>
                            <span class="relative z-10 inline-block m-4 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-semibold uppercase tracking-wider rounded-full">Keynote</span>
                            <img src="speaker-1.png" alt="Mr. Rakesh" class="absolute bottom-0 right-2 h-[94%] w-auto object-contain object-bottom grayscale contrast-125 group-hover:scale-105 transition-transform duration-500" />
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between border-t border-white/15">
                            <div>
                                <h4 class="text-xl font-semibold tracking-tight">Mr. Rakesh</h4>
                                <p class="text-xs uppercase tracking-wider text-[#FF5500] font-medium mt-1">Hospitality & Luxury Venues</p>
                                <p class="text-sm text-neutral-400 mt-3 leading-relaxed">Scaling 5-star wedding buyouts and international destination hospitality partnerships across India.</p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-neutral-400">
                                <span>Day 01 • 12:00 PM</span>
                                <span class="text-white font-medium group-hover:text-[#FF5500] transition-colors">Session 01 →</span>
                            </div>
                        </div>
                    </div>

                    <!-- Speaker Card 2 -->
                    <div class="group relative bg-[#161616] border border-white/15 overflow-hidden flex flex-col">
                        <div class="relative h-72 bg-[#111111] overflow-hidden">
                            <div class="absolute top-0 inset-x-0 h-[24%] bg-white"></div>
                            <span class="relative z-10 inline-block m-4 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-semibold uppercase tracking-wider rounded-full">Panel Lead</span>
                            <img src="speaker-2.png" alt="Destination Planner" class="absolute bottom-0 right-2 h-[94%] w-auto object-contain object-bottom grayscale contrast-125 group-hover:scale-105 transition-transform duration-500" />
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between border-t border-white/15">
                            <div>
                                <h4 class="text-xl font-semibold tracking-tight">Luxury Wedding Architecture</h4>
                                <p class="text-xs uppercase tracking-wider text-[#FF5500] font-medium mt-1">Celebration Design & Production</p>
                                <p class="text-sm text-neutral-400 mt-3 leading-relaxed">Designing high-margin experiential wedding sets, sustainable floral logistics, and royal palace mandates.</p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-neutral-400">
                                <span>Day 02 • 02:30 PM</span>
                                <span class="text-white font-medium group-hover:text-[#FF5500] transition-colors">Session 02 →</span>
                            </div>
                        </div>
                    </div>

                    <!-- Speaker Card 3 -->
                    <div class="group relative bg-[#161616] border border-white/15 overflow-hidden flex flex-col">
                        <div class="relative h-72 bg-[#111111] overflow-hidden">
                            <div class="absolute top-0 inset-x-0 h-[24%] bg-white"></div>
                            <span class="relative z-10 inline-block m-4 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-semibold uppercase tracking-wider rounded-full">Fireside Chat</span>
                            <img src="speaker-3.png" alt="Couture & Bridal Retail" class="absolute bottom-0 right-2 h-[94%] w-auto object-contain object-bottom grayscale contrast-125 group-hover:scale-105 transition-transform duration-500" />
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between border-t border-white/15">
                            <div>
                                <h4 class="text-xl font-semibold tracking-tight">Bridal Couture & Saree Export</h4>
                                <p class="text-xs uppercase tracking-wider text-[#FF5500] font-medium mt-1">Wedding Saree Expo Showcase</p>
                                <p class="text-sm text-neutral-400 mt-3 leading-relaxed">Connecting heritage handloom weavers and bridal designers with global NRI retail buyers.</p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-neutral-400">
                                <span>Day 03 • 04:00 PM</span>
                                <span class="text-white font-medium group-hover:text-[#FF5500] transition-colors">Session 03 →</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Session Agenda List -->
            <div class="p-8 sm:p-12 lg:p-16">
                <div class="mb-8">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">Live Broadcast Schedule</span>
                    <h3 class="text-2xl sm:text-3xl font-medium tracking-tight mt-1">Talk Show Agenda</h3>
                </div>

                <div class="divide-y divide-white/15 border-y border-white/15">
                    <div class="py-6 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-white/[0.03] px-4 transition-colors">
                        <div class="flex items-center gap-6">
                            <span class="text-sm font-mono text-[#FF5500] font-semibold shrink-0">05 MAR • 11:30 AM</span>
                            <div>
                                <h4 class="text-lg font-medium">The ₹100 Cr Destination Wedding Playbook: India vs. Global Venues</h4>
                                <p class="text-xs text-neutral-400 mt-0.5">State Tourism Boards • Luxury Hotel GMs • Wedding Planners</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider border border-white/20 px-4 py-2 rounded-full shrink-0 self-start md:self-center">
                            <span class="w-2 h-2 rounded-full bg-[#FF5500]"></span> Stage A
                        </span>
                    </div>

                    <div class="py-6 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-white/[0.03] px-4 transition-colors">
                        <div class="flex items-center gap-6">
                            <span class="text-sm font-mono text-[#FF5500] font-semibold shrink-0">06 MAR • 02:00 PM</span>
                            <div>
                                <h4 class="text-lg font-medium">Gourmet Wedding Catering, Mixology & Bespoke Gifting Trends 2027</h4>
                                <p class="text-xs text-neutral-400 mt-0.5">Celebrity Chefs • Luxury Caterers • Wine & Bar Curators</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider border border-white/20 px-4 py-2 rounded-full shrink-0 self-start md:self-center">
                            <span class="w-2 h-2 rounded-full bg-[#FF5500]"></span> Stage A
                        </span>
                    </div>

                    <div class="py-6 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-white/[0.03] px-4 transition-colors">
                        <div class="flex items-center gap-6">
                            <span class="text-sm font-mono text-[#FF5500] font-semibold shrink-0">07 MAR • 04:30 PM</span>
                            <div>
                                <h4 class="text-lg font-medium">Global Excellence & Innovation Awards — Live Fireside Finale</h4>
                                <p class="text-xs text-neutral-400 mt-0.5">Award Nominees • Wedding India TV Special Broadcast</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider border border-white/20 px-4 py-2 rounded-full shrink-0 self-start md:self-center">
                            <span class="w-2 h-2 rounded-full bg-[#FF5500]"></span> Main Arena
                        </span>
                    </div>
                </div>
            </div>

        </section>

        <!-- 4. Low-Friction Interactive "Let's Explore Together" Inquiry Form -->
        <div id="connect-brand-desk" class="p-8 sm:p-12 lg:p-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 bg-white text-[#0A0A0A] border-t-4 border-[#FF5500]">
                
                <!-- Left 5 Columns: Warm Invitation & Direct Helpline -->
                <div class="lg:col-span-5 p-8 sm:p-12 bg-neutral-100 border-b lg:border-b-0 lg:border-r border-black/10 flex flex-col justify-between">
                    <div>
                        <span class="inline-block bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-widest px-3.5 py-1 rounded-full">
                            NO-OBLIGATION CONSULTATION
                        </span>
                        <h3 class="text-2xl sm:text-4xl font-bold tracking-tight mt-4 leading-tight">
                            Thinking About Promoting Your Business? Let’s Talk.
                        </h3>
                        <p class="text-sm text-neutral-700 mt-4 leading-relaxed">
                            Not sure which booth size, tasting pod, roadshow, or membership fits your budget? Share a few details—our exhibition advisors will send customized options and ROI ideas for your category.
                        </p>
                    </div>

                    <div class="mt-8 pt-6 border-t border-black/10 space-y-3">
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-widest text-neutral-500">Exhibition Help Center</span>
                            <p class="text-xl font-bold text-[#0A0A0A]">999-185-6776</p>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-widest text-neutral-500">Official Desk</span>
                            <p class="text-sm font-semibold text-neutral-800">team@weddingindiaexpo.com</p>
                        </div>
                    </div>
                </div>

                <!-- Right 7 Columns: Quick Connect Form -->
                <div class="lg:col-span-7 p-8 sm:p-12">
                    @if ($submitted)
                            <div class="mt-8 border-t-4 border-[#FF5500] bg-neutral-100 p-6 sm:p-8">
                                <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">
                                    Inquiry Confirmed • Wedding India Expo 2027
                                </span>
                                <h3 class="text-xl sm:text-2xl font-bold text-[#0A0A0A] mt-2">
                                    Thank You — Your Stall & Floorplan Request Is In
                                </h3>
                                <p class="text-sm text-neutral-700 mt-2">
                                    Our exhibitor desk has received your details and will share available stall options, floorplan layouts, and Founding Partner rates for <strong>02 – 04 July 2027 at Yashobhoomi (IICC), Dwarka, New Delhi</strong>.
                                </p>
                                <p class="text-xs text-neutral-600 mt-3">
                                    Need immediate assistance? Call or WhatsApp <strong>999-185-6776</strong> or email <strong>team@weddingindiaexpo.com</strong>.
                                </p>
                                <button
                                    type="button"
                                    wire:click="$set('submitted', false)"
                                    class="mt-6 inline-flex items-center justify-center bg-[#111111] hover:bg-[#FF5500] text-white px-6 py-3 text-xs font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer"
                                >
                                    Submit Another Inquiry
                                </button>
                            </div>
                        @else
                            <form wire:submit.prevent="subBmitweddinggiftexpo('advertising-sponsorship')" class="space-y-5">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Your Name *</label>
                                        <input type="text" wire:model.lazy="name" placeholder="Enter your full name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Brand / Company Name *</label>
                                        <input type="text" wire:model.lazy="company" placeholder="Your business name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    @error('company') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">WhatsApp / Phone *</label>
                                        <input type="tel" wire:model.lazy="phone" placeholder="+91 123-000-0776" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">email *</label>
                                        <input type="text" wire:model.lazy="email" placeholder="share your email" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">What Would You Like To Promote? *</label>
                                    <select wire:model.lazy="category" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                        <option value="stall">Book An Exhibition Stall (Products / Couture / Venues — From ₹65,000)</option>
                                        <option value="catering-bar">Culinary Tasting Pod / Catering & Bar Showcase</option>
                                        <option value="founding-member">Founding Member Network & Roadshows (₹3,500/Year)</option>
                                        <option value="brand-sponsorship">Brand Sponsorship / Wedding India TV Feature</option>
                                        <option value="explore">Just Exploring — Send Me Brochure & Tariff</option>
                                    </select>
                                    @error('category') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Tell Us Briefly About Your Products Or Services</label>
                                    <textarea wire:model.lazy="notes" rows="3" placeholder="Share your category, target buyers, or any questions you have..." class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]"></textarea>
                                    @error('notes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <span class="text-xs text-neutral-500">
                                        July 2–4, 2027 • Yashobhoomi (IICC), Dwarka, New Delhi
                                    </span>
                                    <button type="submit" class="inline-flex items-center justify-center gap-3 bg-[#111111] hover:bg-[#FF5500] text-white px-8 py-4 text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer">
                                        <span>Request Brochure & Call Back</span>
                                        <svg class="w-4 h-4 text-[#FF5500]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17M17 17H7V7"/>
                                        </svg>
                                    </button>
                                </div>
                            </form>
                    @endif
                </div>

            </div>
        </div>
    @elseif($board == 'exhibit')
      <x-exhibit />
    @elseif($board == 'whatis')
      <x-whatis />
    @elseif($board == 'tickets')
      <x-tickets />
    @elseif($board == 'howtogetthere')
      <x-howtogetthere />
    @elseif($board == 'planyourtrip')
      <x-planyourtrip />    
    @elseif($board == 'exhibitorservice')
      <x-exhibitorservice />
    @elseif($board == 'promoteyourbrand') 
      <x-promoteyourbrand />
    @elseif($board == 'subcategory')
      <x-subcategory />
    @elseif($board == 'exhibit-with-us')
      <x-exhibitwithus />
    @elseif($board == 'download-brochure')
        <section id="download-brochure-page" class="w-full max-w-[1280px] mx-auto bg-[#111111] text-white border-t border-white/15">

            <!-- 1. Split-Horizon Hero Banner: Download Official Exhibitor Brochure & Floorplan -->
            <div class="relative bg-[#111111] border-b border-white/15 overflow-hidden">
                <!-- Top White Horizon Band -->
                <div class="hidden lg:block absolute top-0 inset-x-0 h-[112px] bg-white z-0"></div>

                <!-- Subtle Warm Amber-Orange Glow -->
                <div class="absolute top-24 right-10 w-[500px] h-[320px] rounded-full bg-gradient-to-tr from-[#FF5500]/20 via-amber-500/10 to-transparent blur-[110px] pointer-events-none z-0"></div>

                <div class="relative z-10 p-8 sm:p-12 lg:pt-7 lg:px-16 lg:pb-14">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-8 lg:mb-12">
                        <span class="bg-[#FF5500] text-white text-[11px] font-semibold tracking-widest uppercase px-5 py-2 rounded-full shadow-md">
                            OFFICIAL EXHIBITOR KIT • 2027 EDITION
                        </span>
                        <span class="text-xs font-semibold uppercase tracking-widest text-neutral-400 lg:text-[#0A0A0A]">
                            02 – 04 July 2027 • YASHOBHOOMI (IICC), NEW DELHI
                        </span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                        <div class="lg:col-span-8">
                            <h1 class="text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.04]">
                                <span class="block text-white lg:text-[#0A0A0A]">Download Official</span>
                                <span class="block text-white mt-1">Brochure & Floorplan.</span>
                            </h1>
                            <p class="text-sm sm:text-base text-neutral-300 mt-6 max-w-2xl leading-relaxed">
                                Get complete stall tariffs (starting from <strong class="text-white">₹65,000</strong>), hall layouts at <strong class="text-white">Yashobhoomi (IICC), Dwarka, New Delhi</strong>, buyer demographics, co-located <strong class="text-white">Wedding Saree Expo 2027</strong> pavilions, and sponsorship deliverables in one comprehensive PDF kit.
                            </p>
                        </div>

                        <!-- High-Contrast Instant Kit Summary Card -->
                        <div class="lg:col-span-4 bg-white text-[#0A0A0A] p-6 sm:p-8 border-t-4 border-[#FF5500]">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">
                                INSTANT PDF ACCESS • FREE DOWNLOAD
                            </span>
                            <h2 class="text-xl font-bold tracking-tight mt-1">
                                WIE 2027 Exhibitor Dossier
                            </h2>
                            <p class="text-xs text-neutral-600 mt-2 leading-relaxed">
                                Includes Shell Scheme & Bare Space specs, ₹100 Cr Catering Tasting Pods, and 2-Year Print Media benefits.
                            </p>
                            <a href="#brochure-download-form" class="mt-5 group flex items-center justify-between w-full bg-[#111111] hover:bg-[#FF5500] text-white px-5 py-3.5 transition-colors duration-300">
                                <span class="text-xs font-bold uppercase tracking-wider">Unlock & Download PDF</span>
                                <svg class="w-4 h-4 text-[#FF5500] group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Show Scale & Key Figures Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 border-b border-white/15 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">01 / EXHIBITION SPACE</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">250+</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Verified Wedding Brands & Venues</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">02 / TRADE BUYERS</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">15,000+</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Planners, Hoteliers & NRI Families</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">03 / GEOGRAPHIC REACH</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">28 States</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">& 18+ International Wedding Hubs</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">04 / ENTRY TARIFF</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">₹65,000</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Starting Turnkey Stall Package</p>
                </div>
            </div>

            <!-- 3. What's Inside The Brochure & Downloadable Documents Grid -->
            <div class="p-8 sm:p-12 lg:p-16 border-b border-white/15">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">Complete Event Documentation</span>
                        <h3 class="text-2xl sm:text-4xl font-medium tracking-tight mt-1">What You Receive Inside The Exhibitor Kit</h3>
                    </div>
                    <span class="text-xs uppercase tracking-widest text-neutral-400">4 Ready-To-Download PDF Documents</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                    <!-- Doc 1: Master Event Brochure -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                        <div>
                            <div class="relative h-20 bg-[#111111] border-b border-white/10 px-5 flex items-center justify-between">
                                <div class="absolute top-0 inset-x-0 h-[40%] bg-white"></div>
                                <span class="relative z-10 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">
                                    PDF 01 • MASTER DECK
                                </span>
                                <span class="relative z-10 text-[11px] font-mono text-neutral-300">24 PAGES</span>
                            </div>
                            <div class="p-6">
                                <h4 class="text-lg font-semibold tracking-tight">Exhibitor Brochure 2027</h4>
                                <p class="text-xs sm:text-sm text-neutral-400 mt-3 leading-relaxed">
                                    Complete show overview, visitor profile breakdown, Hosted Buyer Program, and ROI highlights for Wedding India Expo 2027.
                                </p>
                            </div>
                        </div>
                        <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10">
                            <a href="#brochure-download-form" class="text-xs font-bold uppercase tracking-wider text-white hover:text-[#FF5500] transition">Download Brochure →</a>
                        </div>
                    </div>

                    <!-- Doc 2: Hall Floorplan & Booth Sizes -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                        <div>
                            <div class="relative h-20 bg-[#111111] border-b border-white/10 px-5 flex items-center justify-between">
                                <div class="absolute top-0 inset-x-0 h-[40%] bg-white"></div>
                                <span class="relative z-10 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">
                                    PDF 02 • FLOORPLAN
                                </span>
                                <span class="relative z-10 text-[11px] font-mono text-neutral-300">IICC HALL MAP</span>
                            </div>
                            <div class="p-6">
                                <h4 class="text-lg font-semibold tracking-tight">Yashobhoomi Hall Layout</h4>
                                <p class="text-xs sm:text-sm text-neutral-400 mt-3 leading-relaxed">
                                    Detailed pavilion zoning for Venues, Bridal Couture & Saree Expo, ₹100 Cr Catering Pods, Decor, and Island/Corner Booths.
                                </p>
                            </div>
                        </div>
                        <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10">
                            <a href="#brochure-download-form" class="text-xs font-bold uppercase tracking-wider text-white hover:text-[#FF5500] transition">Download Floorplan →</a>
                        </div>
                    </div>

                    <!-- Doc 3: Space Tariff & Shell Scheme Specs -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                        <div>
                            <div class="relative h-20 bg-[#111111] border-b border-white/10 px-5 flex items-center justify-between">
                                <div class="absolute top-0 inset-x-0 h-[40%] bg-white"></div>
                                <span class="relative z-10 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">
                                    PDF 03 • TARIFF CARD
                                </span>
                                <span class="relative z-10 text-[11px] font-mono text-neutral-300">FROM ₹65,000</span>
                            </div>
                            <div class="p-6">
                                <h4 class="text-lg font-semibold tracking-tight">Booth Tariff & Inclusions</h4>
                                <p class="text-xs sm:text-sm text-neutral-400 mt-3 leading-relaxed">
                                    Pricing for 9 sqm, 15 sqm, 24 sqm & custom pavilions, Shell Scheme furniture lists, power specs, and early-bird discounts.
                                </p>
                            </div>
                        </div>
                        <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10">
                            <a href="#brochure-download-form" class="text-xs font-bold uppercase tracking-wider text-white hover:text-[#FF5500] transition">Download Tariff Sheet →</a>
                        </div>
                    </div>

                    <!-- Doc 4: Sponsorship, Awards & Media Kit -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                        <div>
                            <div class="relative h-20 bg-[#111111] border-b border-white/10 px-5 flex items-center justify-between">
                                <div class="absolute top-0 inset-x-0 h-[40%] bg-white"></div>
                                <span class="relative z-10 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">
                                    PDF 04 • BRANDING
                                </span>
                                <span class="relative z-10 text-[11px] font-mono text-neutral-300">MEDIA + AWARDS</span>
                            </div>
                            <div class="p-6">
                                <h4 class="text-lg font-semibold tracking-tight">Sponsorship & Media Kit</h4>
                                <p class="text-xs sm:text-sm text-neutral-400 mt-3 leading-relaxed">
                                    Title & Pavilion Sponsorships, Global Excellence Awards, Wedding India TV, GTTC India & 2-year free print magazine options.
                                </p>
                            </div>
                        </div>
                        <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10">
                            <a href="#brochure-download-form" class="text-xs font-bold uppercase tracking-wider text-white hover:text-[#FF5500] transition">Download Media Kit →</a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- 4. Lead-Capture Gate For Instant Brochure & Floorplan Download -->
            <div id="brochure-download-form" class="p-8 sm:p-12 lg:p-16">
                <div class="max-w-5xl mx-auto bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] p-8 sm:p-12">
                    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-black/10">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">INSTANT DOWNLOAD • WEDDING INDIA EXPO 2027</span>
                            <h3 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1">
                                Enter Your Details To Download Brochure & Floorplan
                            </h3>
                            <p class="text-xs sm:text-sm text-neutral-600 mt-1">
                                We will unlock your PDF kit immediately and send a copy with available corner booths to your email & WhatsApp.
                            </p>
                        </div>
                        <span class="bg-[#111111] text-white text-xs font-bold px-4 py-2 rounded-full">
                            Help Center: 999-185-6776
                        </span>
                    </div>

                    <div>
                        @if ($submitted)
                            <div class="mt-8 border-t-4 border-[#FF5500] bg-neutral-100 p-6 sm:p-8">
                                <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">
                                    Inquiry Confirmed • Wedding India Expo 2027
                                </span>
                                <h3 class="text-xl sm:text-2xl font-bold text-[#0A0A0A] mt-2">
                                    Thank You — Your Stall & Floorplan Request Is In
                                </h3>
                                <p class="text-sm text-neutral-700 mt-2">
                                    Our exhibitor desk has received your details and will share available stall options, floorplan layouts, and Founding Partner rates for <strong>02 – 04 July 2027 at Yashobhoomi (IICC), Dwarka, New Delhi</strong>.
                                </p>
                                <p class="text-xs text-neutral-600 mt-3">
                                    Need immediate assistance? Call or WhatsApp <strong>999-185-6776</strong> or email <strong>team@weddingindiaexpo.com</strong>.
                                </p>
                                <button
                                    type="button"
                                    wire:click="$set('submitted', false)"
                                    class="mt-6 inline-flex items-center justify-center bg-[#111111] hover:bg-[#FF5500] text-white px-6 py-3 text-xs font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer"
                                >
                                    Submit Another Inquiry
                                </button>
                            </div>
                        @else
                        
                         <form wire:submit.prevent="subBmitweddinggiftexpo('download-brochure')" class="mt-8 space-y-6">
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Full Name *</label>
                                <input type="text" name="name" wire:model.lazy="name" placeholder="Enter your full name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Company / Brand Name *</label>
                                <input type="text" name="company" wire:model.lazy="company" placeholder="Your brand or organization" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Phone / WhatsApp *</label>
                                <input type="tel" name="phone" wire:model.lazy="phone" placeholder="+91 999-185-6776" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Business Email *</label>
                                <input type="email" name="email" wire:model.lazy="email" placeholder="you@company.com" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Business Category *</label>
                                <select name="category" wire:model.lazy="category" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                    <option value="Hotels, Resorts & Destination Venues">Hotels, Resorts & Destination Venues</option>
                                    <option value="Bridal Sarees, Couture & Jewelry">Bridal Sarees, Couture & Jewelry</option>
                                    <option value="Wedding Caterers, Chefs & Bar/Mixology">Wedding Caterers, Chefs & Bar/Mixology</option>
                                    <option value="Wedding Planners & Event Designers">Wedding Planners & Event Designers</option>
                                    <option value="Decor, Floral, Lighting & Production">Decor, Floral, Lighting & Production</option>
                                    <option value="Tourism Boards & International Pavilions">Tourism Boards & International Pavilions</option>
                                    <option value="Gifting, Sweets, Invitations & Hospitality Tech">Gifting, Sweets, Invitations & Hospitality Tech</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Preferred Booth Size</label>
                                <select name="booth_size" wire:model.lazy="booth_size" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                    <option value="Standard Turnkey Booth (From ₹65,000)">Standard Turnkey Booth (From ₹65,000)</option>
                                    <option value="15 sqm Two-Side Open Booth">15 sqm Two-Side Open Booth</option>
                                    <option value="24 sqm Corner / Pavilion Space">24 sqm Corner / Pavilion Space</option>
                                    <option value="Culinary Tasting Pod / Lounge">Culinary Tasting Pod / Lounge</option>
                                    <option value="Title / Pavilion Sponsorship">Title / Pavilion Sponsorship</option>
                                </select>
                            </div>
                        </div>

                        <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-black/10">
                            <span class="text-xs text-neutral-600">
                                July 2–4, 2027 • Yashobhoomi (IICC), Dwarka, New Delhi • team@weddingindiaexpo.com
                            </span>
                            <button type="submit" class="inline-flex items-center justify-center gap-3 bg-[#111111] hover:bg-[#FF5500] text-white px-8 py-4 text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer">
                                <span>Download Brochure & Floorplan PDF</span>
                                <svg class="w-4 h-4 text-[#FF5500]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16"/>
                                </svg>
                            </button>
                        </div>
                    </form>
                        @endif
                    </div>
                    

                </div>
            </div>

        </section>
    @elseif($board == 'saree-india-expo')
        <section id="saree-india-expo-exhibitor" class="w-full max-w-[1280px] mx-auto bg-[#111111] text-white border-t border-white/15">

            <!-- 1. Split-Horizon Hero Banner with Visual Showcase -->
            <div class="relative bg-[#111111] border-b border-white/15 overflow-hidden">
                <!-- Top White Horizon Band -->
                <div class="hidden lg:block absolute top-0 inset-x-0 h-[112px] bg-white z-0"></div>

                <!-- Subtle Warm Amber-Orange Radial Glow -->
                <div class="absolute top-24 right-10 w-[520px] h-[340px] rounded-full bg-gradient-to-tr from-[#FF5500]/25 via-amber-500/10 to-transparent blur-[115px] pointer-events-none z-0"></div>

                <div class="relative z-10 p-8 sm:p-12 lg:pt-7 lg:px-16 lg:pb-14">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-8 lg:mb-12">
                        <span class="bg-[#FF5500] text-white text-[11px] font-semibold tracking-widest uppercase px-5 py-2 rounded-full shadow-md">
                            SAREE INDIA EXPO 2027 • CO-LOCATED WITH WEDDING INDIA EXPO
                        </span>
                        <span class="text-xs font-semibold uppercase tracking-widest text-neutral-400 lg:text-[#0A0A0A]">
                             
                            @if (!empty($showdetails?->start_date))
                                @if (!empty($showdetails?->end_date) && $showdetails->start_date->ne($showdetails->end_date))
                                    @if ($showdetails->start_date->isSameMonth($showdetails->end_date) && $showdetails->start_date->isSameYear($showdetails->end_date))
                                        {{ $showdetails->start_date->format('d') }} – {{ $showdetails->end_date->format('d F Y') }}
                                    @else
                                        {{ $showdetails->start_date->format('d M') }} – {{ $showdetails->end_date->format('d M Y') }}
                                    @endif
                                @else
                                    {{ $showdetails->start_date->format('d F Y') }}
                                @endif
                            @else
                                02 – 04 July 2027
                            @endif
                            @if (!empty($showdetails?->venue_name))
                                • {{ collect([$showdetails->venue_name, $showdetails->city, $showdetails->country])->filter()->implode(', ') }}
                            @endif

                        </span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                        <div class="lg:col-span-8">
                            <h1 class="text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.04]">
                                <span class="block text-white lg:text-[#0A0A0A]">Exhibit At Saree</span>
                                <span class="block text-white mt-1">India Expo 2027.</span>
                            </h1>
                            <p class="text-sm sm:text-base text-neutral-300 mt-6 max-w-2xl leading-relaxed">
                                India’s premier B2B & luxury bridal textile marketplace—connecting <strong class="text-white">Master Weavers, Handloom Clusters, Bridal Saree Houses, Silk Manufacturers, and Couture Labels</strong> directly with multi-designer retail buyers, wholesale distributors, bridal stylists, and international NRI trousseau buyers at <strong class="text-white">Yashobhoomi (IICC), New Delhi</strong>.
                            </p>
                        </div>

                        <!-- High-Contrast Exhibitor Stall Card with Textile Preview -->
                        <div class="lg:col-span-4 bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] overflow-hidden">
                            <div class="relative h-40 overflow-hidden bg-neutral-900">
                                <img
                                    src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=900&q=80"
                                    alt="Handwoven Indian Silk Saree & Zari Border"
                                    class="w-full h-full object-cover object-center"
                                />
                                <span class="absolute bottom-3 left-3 bg-[#111111]/90 text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">
                                    HERITAGE SILKS & BRIDAL WEAVES
                                </span>
                            </div>

                            <div class="p-6 sm:p-7">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">
                                    TURNKEY BOOTHS & WEAVER PAVILIONS
                                </span>
                                <div class="mt-1.5 flex items-baseline gap-2">
                                    <span class="text-3xl sm:text-4xl font-bold tracking-tight">₹65,000</span>
                                    <span class="text-xs font-bold uppercase tracking-wider text-neutral-600">Starting Tariff</span>
                                </div>
                                <p class="text-xs text-neutral-600 mt-2 leading-relaxed">
                                    Includes dual footfall from <strong class="text-[#0A0A0A]">Wedding India Expo 2027</strong>, Hosted Buyer B2B meetings & 2-Year Print Magazine visibility.
                                </p>
                                <a href="#saree-exhibitor-booking" class="mt-5 group flex items-center justify-between w-full bg-[#111111] hover:bg-[#FF5500] text-white px-5 py-3.5 transition-colors duration-300">
                                    <span class="text-xs font-bold uppercase tracking-wider">Reserve Your Saree Stall</span>
                                    <svg class="w-4 h-4 text-[#FF5500] group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17M17 17H7V7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Visual Gallery Strip: Heritage Weaves, Zari Craft & Exhibition Pavilions -->
                    <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1583391733956-6c78276477e2?auto=format&fit=crop&w=900&q=80"
                                alt="Banarasi & Kanchipuram Silk Weaves"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">01 • SILK & HANDLOOM CLUSTERS</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Banarasi, Kanchipuram, Patola & Paithani</p>
                            </div>
                        </div>

                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=900&q=80"
                                alt="Bridal Couture & Zardozi Embroidery"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">02 • BRIDAL TROUSSEAU & COUTURE</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Zardozi, Gota Patti & Luxury Bridal Drapes</p>
                            </div>
                        </div>

                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=900&q=80"
                                alt="International Exhibition Hall & B2B Trade Show"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">03 • YASHOBHOOMI (IICC) PAVILIONS</span>
                                <p class="text-sm font-semibold text-white mt-0.5">15,000+ Retail Buyers, Stylists & NRI Families</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Market Reach & Buyer Numbers Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 border-b border-white/15 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">01 / DUAL EXPO FOOTFALL</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">15,000+</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Retail Buyers, Stylists & NRI Families</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">02 / HERITAGE CLUSTERS</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">28 States</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Banarasi, Kanchipuram, Patola & More</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">03 / GLOBAL EXPORT BUYERS</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">18+ Hubs</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">UAE, UK, USA, Singapore & Europe</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">04 / SHOW DATES</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">2-4 Jul</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">2027 • Peak Bridal Sourcing Window</p>
                </div>
            </div>

            <!-- 3. Why Saree Brands & Textile Houses Exhibit Here (6 Cards with Visual Headers) -->
            <div class="p-8 sm:p-12 lg:p-16 border-b border-white/15">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">High-Conversion B2B & Trousseau Platform</span>
                        <h2 class="text-2xl sm:text-4xl font-medium tracking-tight mt-1">Why Exhibit At Saree India Expo 2027</h2>
                    </div>
                    <span class="text-xs uppercase tracking-widest text-neutral-400">Built For Wholesale Orders & Bridal Expansion</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <!-- Card 1 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1609709295948-17d77cb2a69b?auto=format&fit=crop&w=800&q=80" alt="Luxury Saree Showroom" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">01 / WHOLESALE ORDERS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Direct Access To Multi-Brand Retailers</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Meet verified boutique owners, saree showroom buyers, and regional distributors from Tier-1 and Tier-2 cities looking to stock festive and 2027–28 bridal collections.
                            </p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80" alt="Bridal Trousseau Textiles" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">02 / NRI & EXPORT BUYERS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Global Bridal Trousseau Sourcing</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Connect with overseas bridal importers, boutique owners, and high-spending NRI families flying into New Delhi specifically for complete wedding trousseau procurement.
                            </p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=800&q=80" alt="Grand Destination Wedding Venue" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">03 / WEDDING SYNERGY</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">15,000+ Wedding Planners & Families</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Co-located inside <strong class="text-white">Wedding India Expo 2027</strong> at Yashobhoomi—putting your sarees and bridal drapes directly in front of wedding planners and bridal stylists.
                            </p>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?auto=format&fit=crop&w=800&q=80" alt="Textile Craft & Drape Showcase" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">04 / CURATED SHOWCASE</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Live Saree Showcase & Bridal Styling</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Present your signature weaves, zari craftsmanship, and contemporary bridal drapes on our dedicated spotlight stage in front of trade press and VIP buyers.
                            </p>
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=800&q=80" alt="Hosted Buyer B2B Meeting Lounge" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">05 / HOSTED BUYER LOUNGE</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Pre-Scheduled 1-on-1 B2B Meetings</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Lock in private buyer appointments before the doors open through our Hosted Buyer Matchmaking Desk to close bulk seasonal contracts faster.
                            </p>
                        </div>
                    </div>

                    <!-- Card 6 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=800&q=80" alt="Print Magazine & Media Coverage" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">06 / MEDIA & ROADSHOWS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Wedding TV, Magazine & Roadshows</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Amplify your label year-round via <strong class="text-white">Wedding India TV</strong>, <strong class="text-white">Wedding India Magazine</strong>, <strong class="text-white">GTTC India</strong> embassy editions, and multi-city roadshows.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- 4. Who Should Exhibit (Pavilion Categories) & Booth Packages -->
            <div class="grid grid-cols-1 lg:grid-cols-12 border-b border-white/15 divide-y lg:divide-y-0 lg:divide-x divide-white/15">

                <!-- Left 6 Columns: Exhibitor Categories with Craft Banner -->
                <div class="lg:col-span-6 p-8 sm:p-12 lg:p-14 bg-[#111111] flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 mb-6 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1610030469668-8e9f641aaf27?auto=format&fit=crop&w=1000&q=80"
                                alt="Handloom Silk Weaving & Zari Textiles"
                                class="w-full h-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <span class="absolute bottom-3 left-4 text-xs font-bold uppercase tracking-widest text-white">
                                CURATED TEXTILE & BRIDAL PAVILIONS
                            </span>
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-medium tracking-tight">
                            Who Should Exhibit At Saree India Expo
                        </h3>
                        <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                            Dedicated zones organized by craft heritage and wholesale/bridal buying segments:
                        </p>

                        <ul class="mt-6 space-y-3.5 border-t border-white/10 pt-6 text-sm text-neutral-300">
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Silk & Heritage Handloom Clusters:</strong> Banarasi, Kanchipuram, Paithani, Patola, Chanderi, Maheshwari, Baluchari, Gadwal & Pochampally weavers.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Bridal Saree & Designer Couture Houses:</strong> Zardozi, Gota Patti, Chikankari, Bandhani, Organza, Tissue & contemporary pre-draped bridal labels.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Wholesale Textile Mills & Saree Manufacturers:</strong> Surat, Varanasi, Kolkata, Coimbatore, Ahmedabad & Bengaluru bulk saree producers.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Bridal Trousseau, Dupattas & Blouse Studios:</strong> Embroidered bridal veils, custom couture blouses, and luxury fabric houses.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">State Handloom Boards & Craft Associations:</strong> Official state emporiums, weaver cooperatives, and GI-tagged heritage pavilions.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Right 6 Columns: Booth & Pavilion Packages with Exhibition Stall Preview -->
                <div class="lg:col-span-6 p-8 sm:p-12 lg:p-14 bg-[#151515] flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 mb-6 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1000&q=80"
                                alt="Exhibition Booth Pavilion & Trade Floor"
                                class="w-full h-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <span class="absolute bottom-3 left-4 text-xs font-bold uppercase tracking-widest text-white">
                                TURNKEY & CUSTOM SPACE OPTIONS
                            </span>
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-medium tracking-tight">
                            Exhibitor Space & Founding Partner Plans
                        </h3>

                        <div class="mt-6 space-y-4">
                            <div class="bg-[#111111] border border-white/15 p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">01 • TURNKEY SHELL SCHEME</span>
                                    <span class="text-sm font-bold text-white">From ₹65,000</span>
                                </div>
                                <p class="text-xs text-neutral-400 mt-2 leading-relaxed">
                                    Ready-to-exhibit stall with octanorm walls, fascia branding, spotlights, display racks/counter, power socket, and directory listing.
                                </p>
                            </div>

                            <div class="bg-[#111111] border border-white/15 p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">02 • CORNER / 2-SIDE OPEN BOOTH (15–24 SQM)</span>
                                    <span class="text-sm font-bold text-white">Custom Tariff</span>
                                </div>
                                <p class="text-xs text-neutral-400 mt-2 leading-relaxed">
                                    High-visibility corner layout with private buyer seating area, mannequin display pedestals, and Hosted Buyer matchmaking priority.
                                </p>
                            </div>

                            <div class="bg-white text-[#0A0A0A] border-l-4 border-[#FF5500] p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">03 • FOUNDING PARTNER PAVILION (36 SQM)</span>
                                    <span class="text-xs font-bold bg-[#111111] text-white px-2.5 py-1 rounded-full">+ 9 SQM FREE NEXT YEAR</span>
                                </div>
                                <p class="text-xs text-neutral-700 mt-2 leading-relaxed">
                                    Book 36 sqm at Founding Partner special rates and get <strong class="text-[#0A0A0A]">next year 9 sqm free</strong>, plus featured Podcast, Business Magazine profile, and Executive Interviews.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-4 border-t border-white/10 flex items-center justify-between">
                        <span class="text-xs text-neutral-400">Help Center: <strong class="text-white">999-185-6776</strong></span>
                        <a href="#saree-exhibitor-booking" class="text-xs font-bold uppercase tracking-wider text-[#FF5500] hover:text-white transition">
                            Request Floorplan & Tariff →
                        </a>
                    </div>
                </div>

            </div>

            <!-- 5. Saree India Expo Exhibitor Space Booking & Floorplan Inquiry Form -->
            <div id="saree-exhibitor-booking" class="p-8 sm:p-12 lg:p-16">
                <div class="max-w-5xl mx-auto bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] p-8 sm:p-12">
                    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-black/10">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">SAREE INDIA EXPO 2027 • EXHIBITOR DESK</span>
                            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1">
                                Book Your Stall Or Request Saree Expo Floorplan
                            </h2>
                            <p class="text-xs sm:text-sm text-neutral-600 mt-1">
                                Share your label or textile house details—our team will send available corner stalls, weaver pavilion rates, and buyer profiles.
                            </p>
                        </div>
                        <span class="bg-[#111111] text-white text-xs font-bold px-4 py-2 rounded-full">
                            Helpline: 999-185-6776
                        </span>
                    </div>

                    <div>
                        @if ($submitted)
                            <div class="mt-8 border-t-4 border-[#FF5500] bg-neutral-100 p-6 sm:p-8">
                                <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">
                                    Inquiry Confirmed • Wedding India Expo 2027
                                </span>
                                <h3 class="text-xl sm:text-2xl font-bold text-[#0A0A0A] mt-2">
                                    Thank You — Your Stall & Floorplan Request Is In
                                </h3>
                                <p class="text-sm text-neutral-700 mt-2">
                                    Our exhibitor desk has received your details and will share available stall options, floorplan layouts, and Founding Partner rates for <strong>02 – 04 July 2027 at Yashobhoomi (IICC), Dwarka, New Delhi</strong>.
                                </p>
                                <p class="text-xs text-neutral-600 mt-3">
                                    Need immediate assistance? Call or WhatsApp <strong>999-185-6776</strong> or email <strong>team@weddingindiaexpo.com</strong>.
                                </p>
                                <button
                                    type="button"
                                    wire:click="$set('submitted', false)"
                                    class="mt-6 inline-flex items-center justify-center bg-[#111111] hover:bg-[#FF5500] text-white px-6 py-3 text-xs font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer"
                                >
                                    Submit Another Inquiry
                                </button>
                            </div>
                       @else
                            <form wire:submit.prevent="subBmitweddinggiftexpo('saree-india-expo')"  class="mt-8 space-y-6">
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Contact Person Name *</label>
                                        <input type="text" name="name" wire:model.lazy="name" placeholder="Enter your full name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Saree Brand / Textile Mill Name *</label>
                                        <input type="text" name="company" wire:model.lazy="company" placeholder="Your brand, loom, or company name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Phone / WhatsApp *</label>
                                        <input type="tel" name="phone" wire:model.lazy="phone" placeholder="+91 999-185-6776" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Business Email *</label>
                                        <input type="email" name="email" wire:model.lazy="email" placeholder="you@brand.com" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Saree / Craft Specialization *</label>
                                        <select name="category" wire:model.lazy="category" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                            <option value="Banarasi & North Indian Silk Weaves">Banarasi & North Indian Silk Weaves</option>
                                            <option value="Kanchipuram & South Indian Handlooms">Kanchipuram & South Indian Handlooms</option>
                                            <option value="Bridal Designer Sarees & Couture Drapes">Bridal Designer Sarees & Couture Drapes</option>
                                            <option value="Patola, Bandhani & Western Heritage Weaves">Patola, Bandhani & Western Heritage Weaves</option>
                                            <option value="Wholesale Saree Mill / Surat & Pan-India">Wholesale Saree Mill / Surat & Pan-India</option>
                                            <option value="State Handloom Board / Weaver Cooperative">State Handloom Board / Weaver Cooperative</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Preferred Booth Option *</label>
                                        <select name="booth_size" wire:model.lazy="booth_size" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                            <option value="Turnkey Booth (Starting ₹65,000)">Turnkey Booth (Starting ₹65,000)</option>
                                            <option value="15 sqm Two-Side Open Booth">15 sqm Two-Side Open Booth</option>
                                            <option value="24 sqm Corner Boutique Pavilion">24 sqm Corner Boutique Pavilion</option>
                                            <option value="36 sqm Founding Partner + 9 sqm Free Next Year">36 sqm Founding Partner + 9 sqm Free Next Year</option>
                                            <option value="Send Floorplan & Brochure First">Send Floorplan & Brochure First</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">
                                        City / Weaving Cluster & Target Buyers
                                    </label>
                                    <textarea rows="3" name="notes" wire:model.lazy="notes" placeholder="Share your city/cluster (e.g., Varanasi, Kanchipuram, Surat, Kolkata, Jaipur) and whether you are targeting retail boutiques, export buyers, or bridal families..." class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]"></textarea>
                                </div>

                                <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-black/10">
                                    <span class="text-xs text-neutral-600">
                                        02 – 04 July 2027 • Yashobhoomi (IICC), Dwarka, New Delhi • team@weddingindiaexpo.com
                                    </span>
                                    <button type="submit" class="inline-flex items-center justify-center gap-3 bg-[#111111] hover:bg-[#FF5500] text-white px-8 py-4 text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer">
                                        <span>Request Stall Availability & Floorplan →</span>
                                    </button>
                                </div>
                            </form>
                       @endif    
                    </div>
                    
                </div>
            </div>

        </section>
    @elseif($board == 'photography-videography-india-expo')
        <section id="photography-videography-india-expo" class="w-full max-w-[1280px] mx-auto bg-[#111111] text-white border-t border-white/15">

            <!-- 1. Split-Horizon Hero Banner with Visual Showcase -->
            <div class="relative bg-[#111111] border-b border-white/15 overflow-hidden">
                <!-- Top White Horizon Band -->
                <div class="hidden lg:block absolute top-0 inset-x-0 h-[112px] bg-white z-0"></div>

                <!-- Subtle Warm Amber-Orange Radial Glow -->
                <div class="absolute top-24 right-10 w-[520px] h-[340px] rounded-full bg-gradient-to-tr from-[#FF5500]/25 via-amber-500/10 to-transparent blur-[115px] pointer-events-none z-0"></div>

                <div class="relative z-10 p-8 sm:p-12 lg:pt-7 lg:px-16 lg:pb-14">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-8 lg:mb-12">
                        <span class="bg-[#FF5500] text-white text-[11px] font-semibold tracking-widest uppercase px-5 py-2 rounded-full shadow-md">
                            PHOTOGRAPHY & VIDEOGRAPHY INDIA EXPO 2027 • CO-LOCATED PAVILION
                        </span>
                        <span class="text-xs font-semibold uppercase tracking-widest text-neutral-400 lg:text-[#0A0A0A]">
                                                     
                            @if (!empty($showdetails?->start_date))
                                @if (!empty($showdetails?->end_date) && $showdetails->start_date->ne($showdetails->end_date))
                                    @if ($showdetails->start_date->isSameMonth($showdetails->end_date) && $showdetails->start_date->isSameYear($showdetails->end_date))
                                        {{ $showdetails->start_date->format('d') }} – {{ $showdetails->end_date->format('d F Y') }}
                                    @else
                                        {{ $showdetails->start_date->format('d M') }} – {{ $showdetails->end_date->format('d M Y') }}
                                    @endif
                                @else
                                    {{ $showdetails->start_date->format('d F Y') }}
                                @endif
                            @else
                                02 – 04 JULY 2027
                            @endif
                            @if (!empty($showdetails?->venue_name))
                                • {{ collect([$showdetails->venue_name, $showdetails->city, $showdetails->country])->filter()->implode(', ') }}
                            @endif

                        </span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                        <div class="lg:col-span-8">
                            <h1 class="text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.04]">
                                <span class="block text-white lg:text-[#0A0A0A]">Photography &</span>
                                <span class="block text-white mt-1">Videography India Expo 2027.</span>
                            </h1>
                            <p class="text-sm sm:text-base text-neutral-300 mt-6 max-w-2xl leading-relaxed">
                                India’s premier B2B imaging, cinema gear, and visual storytelling marketplace—uniting <strong class="text-white">Camera & Lens Brands, Cinema Rig & Drone Manufacturers, Luxury Wedding Studios, Fine-Art Album Labs, and AI Post-Production Platforms</strong> directly with 15,000+ wedding planners, production houses, and NRI families at <strong class="text-white">Yashobhoomi (IICC), New Delhi</strong>.
                            </p>
                        </div>

                        <!-- High-Contrast Exhibitor Stall Card with Camera Gear Preview -->
                        <div class="lg:col-span-4 bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] overflow-hidden">
                            <div class="relative h-40 overflow-hidden bg-neutral-900">
                                <img
                                    src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=900&q=80"
                                    alt="Professional Cinema Camera & Optical Lens Rig"
                                    class="w-full h-full object-cover object-center"
                                />
                                <span class="absolute bottom-3 left-3 bg-[#111111]/90 text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">
                                    CINEMA GEAR • STUDIOS • LABS
                                </span>
                            </div>

                            <div class="p-6 sm:p-7">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">
                                    DEMO ZONES & STUDIO SHOWCASE PODS
                                </span>
                                <div class="mt-1.5 flex items-baseline gap-2">
                                    <span class="text-3xl sm:text-4xl font-bold tracking-tight">₹65,000</span>
                                    <span class="text-xs font-bold uppercase tracking-wider text-neutral-600">Starting Tariff</span>
                                </div>
                                <p class="text-xs text-neutral-600 mt-2 leading-relaxed">
                                    Includes dual footfall from <strong class="text-[#0A0A0A]">Wedding India Expo 2027</strong>, Hosted Planner B2B meetings & 2-Year Print Magazine visibility.
                                </p>
                                <a href="#photo-video-exhibitor-booking" class="mt-5 group flex items-center justify-between w-full bg-[#111111] hover:bg-[#FF5500] text-white px-5 py-3.5 transition-colors duration-300">
                                    <span class="text-xs font-bold uppercase tracking-wider">Book Booth Or Studio Pod</span>
                                    <svg class="w-4 h-4 text-[#FF5500] group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17M17 17H7V7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Visual Gallery Strip: Imaging Tech, Aerial Cinema & Wedding Film Galleries -->
                    <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1502982720700-bfff97f2ecac?auto=format&fit=crop&w=900&q=80"
                                alt="Cinema Lenses, Gimbals & Studio Lighting"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">01 • CAMERAS, LENSES & LIGHTING</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Mirrorless, Cinema Rigs, Gimbals & LED Panels</p>
                            </div>
                        </div>

                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1508614589041-895b88991e3e?auto=format&fit=crop&w=900&q=80"
                                alt="Aerial Drone Cinematography & FPV Systems"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">02 • DRONES, AUDIO & LIVE STREAMING</span>
                                <p class="text-sm font-semibold text-white mt-0.5">FPV Aerial Systems, Wireless Audio & Multi-Cam Broadcast</p>
                            </div>
                        </div>

                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=900&q=80"
                                alt="Luxury Destination Wedding Photography Gallery"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">03 • WEDDING STUDIOS & FINE-ART LABS</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Frames of India Gallery, Handcrafted Albums & AI Culling</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Market Reach & Buyer Numbers Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 border-b border-white/15 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">01 / COMBINED BUYER FOOTFALL</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">15,000+</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Planners, Studio Owners & NRI Families</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">02 / PAN-INDIA CREATOR REACH</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">28 States</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Production Houses & Retail Gear Dealers</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">03 / GLOBAL DESTINATION HUBS</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">18+ Hubs</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">UAE, UK, USA, Europe & ASEAN Planners</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">04 / SHOW DATES</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">2-4 Jul</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">2027 • Yashobhoomi (IICC), New Delhi</p>
                </div>
            </div>

            <!-- 3. Why Imaging Brands, Studios & Labs Exhibit Here (6 Cards with Visual Headers) -->
            <div class="p-8 sm:p-12 lg:p-16 border-b border-white/15">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">Hardware, Gear & Creative Services</span>
                        <h2 class="text-2xl sm:text-4xl font-medium tracking-tight mt-1">Why Exhibit At Photography & Videography India Expo</h2>
                    </div>
                    <span class="text-xs uppercase tracking-widest text-neutral-400">B2B Bulk Orders + Destination Studio Bookings</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <!-- Card 1 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=800&q=80" alt="Hands-On Camera & Lens Demo Zone" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">01 / LIVE GEAR DEMO ZONES</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Hands-On Camera, Lens & Lighting Tests</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Set up live portrait and low-light cinema sets where thousands of working wedding cinematographers, studio owners, and dealers test and place bulk gear orders on the spot.
                            </p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=800&q=80" alt="Destination Wedding Planner Empanelment" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">02 / PLANNER EMPANELMENT</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Direct Retainers With Wedding Planners</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Wedding photography studios and film teams pitch directly to 3,000+ top domestic and international destination planners looking for 2027–28 season empanelments.
                            </p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=800&q=80" alt="Luxury Handcrafted Wedding Photo Albums" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">03 / FINE-ART ALBUM LABS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Bespoke Printing, Framing & Packaging</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Showcase archival Italian leather albums, museum-grade canvas prints, velvet keepsake boxes, and custom USB/cloud delivery suites to studio founders nationwide.
                            </p>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?auto=format&fit=crop&w=800&q=80" alt="AI Photo Culling & Color Grading Suite" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">04 / AI & POST-PRODUCTION</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">AI Face-Recognition, Editing & SaaS</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Demo instant guest photo delivery apps, AI culling tools, cloud storage workflows, and studio CRM software to high-volume production houses.
                            </p>
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1478720568477-152d9b164e26?auto=format&fit=crop&w=800&q=80" alt="Frames of India Film Screening & Masterclass" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">05 / FRAMES OF INDIA GALLERY</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Masterclasses & Film Screening Theater</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Host live lighting workshops, color-grading masterclasses, and premiere your signature wedding trailers in front of VIP buyers and industry press.
                            </p>
                        </div>
                    </div>

                    <!-- Card 6 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=800&q=80" alt="Regional Roadshows & Media Visibility" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">06 / ROADSHOWS & AWARDS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Year-Round Roadshows, TV & Awards</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Extend your reach across post-expo state roadshows, <strong class="text-white">Wedding India TV</strong> podcasts, <strong class="text-white">Wedding India Magazine</strong> features, and the Global Excellence Awards.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- 4. Exhibitor Categories & Booth / Studio Showcase Packages -->
            <div class="grid grid-cols-1 lg:grid-cols-12 border-b border-white/15 divide-y lg:divide-y-0 lg:divide-x divide-white/15">

                <!-- Left 6 Columns: Exhibitor Categories with Visual Header -->
                <div class="lg:col-span-6 p-8 sm:p-12 lg:p-14 bg-[#111111] flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 mb-6 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&w=1000&q=80"
                                alt="Cinematographer Filming Luxury Event"
                                class="w-full h-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <span class="absolute bottom-3 left-4 text-xs font-bold uppercase tracking-widest text-white">
                                WHO SHOULD EXHIBIT • IMAGING & CREATIVE PAVILIONS
                            </span>
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-medium tracking-tight">
                            Exhibitor Profile & Pavilion Zones
                        </h3>
                        <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                            Dedicated technology, printing, and creative studio zones at Yashobhoomi (IICC):
                        </p>

                        <ul class="mt-6 space-y-3.5 border-t border-white/10 pt-6 text-sm text-neutral-300">
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Cameras, Optics & Cinema Rig Brands:</strong> Mirrorless systems, prime/zoom lenses, cinema bodies, tripods, sliders, and stabilizers.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Drones, Aerial Cinematography & Live Broadcast:</strong> Cinema drones, FPV rigs, wireless video transmitters, and multi-cam live-streaming gear.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Studio Lighting, Strobes & Audio Gear:</strong> Continuous LED panels, RGB tubes, modifiers, wireless lavaliers, and field recorders.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Luxury Wedding Photography & Film Studios:</strong> Destination wedding photographers, candid teams, and pre-wedding film directors.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Photo Album Labs, Printers & AI SaaS Platforms:</strong> Fine-art print houses, bespoke album makers, AI face-tagging galleries, and editing agencies.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Right 6 Columns: Booth & Studio Packages with Visual Header -->
                <div class="lg:col-span-6 p-8 sm:p-12 lg:p-14 bg-[#151515] flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 mb-6 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1000&q=80"
                                alt="Exhibition Pavilion & Demo Booth Setup"
                                class="w-full h-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <span class="absolute bottom-3 left-4 text-xs font-bold uppercase tracking-widest text-white">
                                BOOTH & STUDIO SHOWCASE PACKAGES
                            </span>
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-medium tracking-tight">
                            Exhibitor Space & Founding Partner Plans
                        </h3>

                        <div class="mt-6 space-y-4">
                            <div class="bg-[#111111] border border-white/15 p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">01 • STUDIO GALLERY / TURNKEY STALL</span>
                                    <span class="text-sm font-bold text-white">From ₹65,000</span>
                                </div>
                                <p class="text-xs text-neutral-400 mt-2 leading-relaxed">
                                    Ready-to-exhibit booth or fine-art gallery wall with spotlights, display counter, power connection, and direct planner/family lead access.
                                </p>
                            </div>

                            <div class="bg-[#111111] border border-white/15 p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">02 • LIVE GEAR DEMO BOOTH (15–24 SQM)</span>
                                    <span class="text-sm font-bold text-white">Custom Tariff</span>
                                </div>
                                <p class="text-xs text-neutral-400 mt-2 leading-relaxed">
                                    Two-side open corner pavilion with dedicated shooting zone, lens bar, LED display screen, and Hosted Buyer 1-on-1 meetings.
                                </p>
                            </div>

                            <div class="bg-white text-[#0A0A0A] border-l-4 border-[#FF5500] p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">03 • FOUNDING PARTNER PAVILION (36 SQM)</span>
                                    <span class="text-xs font-bold bg-[#111111] text-white px-2.5 py-1 rounded-full">+ 9 SQM FREE NEXT YEAR</span>
                                </div>
                                <p class="text-xs text-neutral-700 mt-2 leading-relaxed">
                                    Book 36 sqm at Founding Partner special rates and get <strong class="text-[#0A0A0A]">next year 9 sqm free</strong>, plus featured Podcast, Business Magazine profile, and Stage Workshop slot.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-4 border-t border-white/10 flex items-center justify-between">
                        <span class="text-xs text-neutral-400">Help Center: <strong class="text-white">999-185-6776</strong></span>
                        <a href="#photo-video-exhibitor-booking" class="text-xs font-bold uppercase tracking-wider text-[#FF5500] hover:text-white transition">
                            Request Floorplan & Tariff →
                        </a>
                    </div>
                </div>

            </div>

            <!-- 5. Photography & Videography India Expo Exhibitor Booking Form -->
            <div id="photo-video-exhibitor-booking" class="p-8 sm:p-12 lg:p-16">
                <div class="max-w-5xl mx-auto bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] p-8 sm:p-12">
                    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-black/10">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">PHOTOGRAPHY & VIDEOGRAPHY INDIA EXPO 2027</span>
                            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1">
                                Book Exhibitor Space Or Studio Gallery Pod
                            </h2>
                            <p class="text-xs sm:text-sm text-neutral-600 mt-1">
                                Submit your brand, studio, or lab details to receive available demo booths, floorplan maps, and Founding Partner rates.
                            </p>
                        </div>
                        <span class="bg-[#111111] text-white text-xs font-bold px-4 py-2 rounded-full">
                            Helpline: 999-185-6776
                        </span>
                    </div>

                    <div>
                        @if ($submitted)
                            <div class="mt-8 border-t-4 border-[#FF5500] bg-neutral-100 p-6 sm:p-8">
                                <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">
                                    Inquiry Confirmed • Wedding India Expo 2027
                                </span>
                                <h3 class="text-xl sm:text-2xl font-bold text-[#0A0A0A] mt-2">
                                    Thank You — Your Stall & Floorplan Request Is In
                                </h3>
                                <p class="text-sm text-neutral-700 mt-2">
                                    Our exhibitor desk has received your details and will share available stall options, floorplan layouts, and Founding Partner rates for <strong>02 – 04 July 2027 at Yashobhoomi (IICC), Dwarka, New Delhi</strong>.
                                </p>
                                <p class="text-xs text-neutral-600 mt-3">
                                    Need immediate assistance? Call or WhatsApp <strong>999-185-6776</strong> or email <strong>team@weddingindiaexpo.com</strong>.
                                </p>
                                <button
                                    type="button"
                                    wire:click="$set('submitted', false)"
                                    class="mt-6 inline-flex items-center justify-center bg-[#111111] hover:bg-[#FF5500] text-white px-6 py-3 text-xs font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer"
                                >
                                    Submit Another Inquiry
                                </button>
                            </div>
                        @else
                           <form wire:submit.prevent="submitPhotoVideoExhibitorBooking('photo-video-exhibitor-booking')" class="mt-8 space-y-6">
                        
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Contact Person Name *</label>
                                        <input type="text" name="name" wire:model.lazy="name" placeholder="Enter your full name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Brand / Studio / Lab Name *</label>
                                        <input type="text" name="company" wire:model.lazy="company" placeholder="Your company or production house" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Phone / WhatsApp *</label>
                                        <input type="tel" name="phone" wire:model.lazy="phone" placeholder="+91 999-185-6776" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Business Email *</label>
                                        <input type="email" name="email" wire:model.lazy="email" placeholder="you@studio.com" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Exhibitor Category *</label>
                                        <select name="category" wire:model.lazy="category" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                            <option value="Cameras, Lenses & Cinema Equipment">Cameras, Lenses & Cinema Equipment</option>
                                            <option value="Drones, Gimbals, Lighting & Audio Gear">Drones, Gimbals, Lighting & Audio Gear</option>
                                            <option value="Luxury Wedding Photography & Film Studio">Luxury Wedding Photography & Film Studio</option>
                                            <option value="Photo Album Lab, Printing & Packaging">Photo Album Lab, Printing & Packaging</option>
                                            <option value="AI Culling, Cloud Delivery & Post-Production">AI Culling, Cloud Delivery & Post-Production</option>
                                            <option value="Photography Academy / Creator Community">Photography Academy / Creator Community</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Preferred Booth Size *</label>
                                        <select name="booth_size" wire:model.lazy="booth_size" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                            <option value="Turnkey Booth / Studio Gallery (From ₹65,000)">Turnkey Booth / Studio Gallery (From ₹65,000)</option>
                                            <option value="15 sqm Two-Side Open Demo Booth">15 sqm Two-Side Open Demo Booth</option>
                                            <option value="24 sqm Corner Equipment Pavilion">24 sqm Corner Equipment Pavilion</option>
                                            <option value="36 sqm Founding Partner + 9 sqm Free Next Year">36 sqm Founding Partner + 9 sqm Free Next Year</option>
                                            <option value="Send Floorplan & Brochure First">Send Floorplan & Brochure First</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">
                                        City, Product Lineup Or Masterclass Interest
                                    </label>
                                    <textarea rows="3" name="notes" wire:model.lazy="notes" placeholder="Share your city, featured gear/studio portfolio, or if you'd like to host a live lighting/cinema workshop on stage..." class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]"></textarea>
                                </div>

                                <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-black/10">
                                    <span class="text-xs text-neutral-600">
                                        02 – 04 July 2027 • Yashobhoomi (IICC), Dwarka, New Delhi • team@weddingindiaexpo.com
                                        @if (!empty($showdetails?->start_date))
                                            @if (!empty($showdetails?->end_date) && $showdetails->start_date->ne($showdetails->end_date))
                                                @if ($showdetails->start_date->isSameMonth($showdetails->end_date) && $showdetails->start_date->isSameYear($showdetails->end_date))
                                                    {{ $showdetails->start_date->format('d') }} – {{ $showdetails->end_date->format('d F Y') }}
                                                @else
                                                    {{ $showdetails->start_date->format('d M') }} – {{ $showdetails->end_date->format('d M Y') }}
                                                @endif
                                            @else
                                                {{ $showdetails->start_date->format('d F Y') }}
                                            @endif
                                        @else
                                            02 – 04 JULY 2027 test
                                        @endif

                                        @if (!empty($showdetails?->venue_name))
                                            • {{ $showdetails->venue_name }} @if(!empty($showdetails?->city)), {{ $showdetails->city }}, {{$showdetails->country}}@endif
                                        @endif
                                    </span>
                                    <button type="submit" class="inline-flex items-center justify-center gap-3 bg-[#111111] hover:bg-[#FF5500] text-white px-8 py-4 text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer">
                                        <span>Request Stall Availability & Floorplan →</span>
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>

                    
                </div>
            </div>

        </section>
    @elseif($board == 'sweets-catering-india-expo')
        <section id="sweets-catering-india-expo" class="w-full max-w-[1280px] mx-auto bg-[#111111] text-white border-t border-white/15">

            <!-- 1. Split-Horizon Hero Banner with Visual Showcase -->
            <div class="relative bg-[#111111] border-b border-white/15 overflow-hidden">
                <!-- Top White Horizon Band -->
                <div class="hidden lg:block absolute top-0 inset-x-0 h-[112px] bg-white z-0"></div>

                <!-- Subtle Warm Amber-Orange Radial Glow -->
                <div class="absolute top-24 right-10 w-[520px] h-[340px] rounded-full bg-gradient-to-tr from-[#FF5500]/25 via-amber-500/10 to-transparent blur-[115px] pointer-events-none z-0"></div>

                <div class="relative z-10 p-8 sm:p-12 lg:pt-7 lg:px-16 lg:pb-14">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-8 lg:mb-12">
                        <span class="bg-[#FF5500] text-white text-[11px] font-semibold tracking-widest uppercase px-5 py-2 rounded-full shadow-md">
                            SWEETS & CATERING INDIA EXPO 2027 • ₹100 CR WEDDING FOOD PAVILION
                        </span>
                        <span class="text-xs font-semibold uppercase tracking-widest text-neutral-400 lg:text-[#0A0A0A]">
                           @if (!empty($showdetails?->start_date))
                                @if (!empty($showdetails?->end_date) && $showdetails->start_date->ne($showdetails->end_date))
                                    @if ($showdetails->start_date->isSameMonth($showdetails->end_date) && $showdetails->start_date->isSameYear($showdetails->end_date))
                                        {{ $showdetails->start_date->format('d') }} – {{ $showdetails->end_date->format('d F Y') }}
                                    @else
                                        {{ $showdetails->start_date->format('d M') }} – {{ $showdetails->end_date->format('d M Y') }}
                                    @endif
                                @else
                                    {{ $showdetails->start_date->format('d F Y') }}
                                @endif
                            @else
                                02 – 04 July 2027
                            @endif
                            @if (!empty($showdetails?->venue_name))
                                • {{ collect([$showdetails->venue_name, $showdetails->city, $showdetails->country])->filter()->implode(', ') }}
                            @endif

                        </span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                        <div class="lg:col-span-8">
                            <h1 class="text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.04]">
                                <span class="block text-white lg:text-[#0A0A0A]">Sweets & Catering</span>
                                <span class="block text-white mt-1">India Expo 2027.</span>
                            </h1>
                            <p class="text-sm sm:text-base text-neutral-300 mt-6 max-w-2xl leading-relaxed">
                                India’s premier luxury culinary, mithai, and hospitality procurement marketplace—uniting <strong class="text-white">Royal Wedding Caterers, Heritage Mithai & Gourmet Sweet Houses, Craft Bar & Mixology Specialists, and Commercial Banquet Kitchens</strong> directly with 15,000+ destination wedding planners, 5-star F&B directors, and HNI/NRI families at <strong class="text-white">Yashobhoomi (IICC), New Delhi</strong>.
                            </p>
                        </div>

                        <!-- High-Contrast Exhibitor Stall Card with Gourmet Mithai & Buffet Preview -->
                        <div class="lg:col-span-4 bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] overflow-hidden">
                            <div class="relative h-40 overflow-hidden bg-neutral-900">
                                <img
                                    src="https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=900&q=80"
                                    alt="Luxury Wedding Buffet & Gourmet Culinary Showcase"
                                    class="w-full h-full object-cover object-center"
                                />
                                <span class="absolute bottom-3 left-3 bg-[#111111]/90 text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">
                                    LIVE TASTING PODS • MITHAI • BAR
                                </span>
                            </div>

                            <div class="p-6 sm:p-7">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">
                                    TASTING PODS & CULINARY PAVILIONS
                                </span>
                                <div class="mt-1.5 flex items-baseline gap-2">
                                    <span class="text-3xl sm:text-4xl font-bold tracking-tight">₹65,000</span>
                                    <span class="text-xs font-bold uppercase tracking-wider text-neutral-600">Starting Tariff</span>
                                </div>
                                <p class="text-xs text-neutral-600 mt-2 leading-relaxed">
                                    Includes dual footfall from <strong class="text-[#0A0A0A]">Wedding India Expo 2027</strong>, Hosted Planner Tasting Sessions & 2-Year Print Magazine visibility.
                                </p>
                                <a href="#sweets-catering-exhibitor-booking" class="mt-5 group flex items-center justify-between w-full bg-[#111111] hover:bg-[#FF5500] text-white px-5 py-3.5 transition-colors duration-300">
                                    <span class="text-xs font-bold uppercase tracking-wider">Reserve Tasting Pod Or Stall</span>
                                    <svg class="w-4 h-4 text-[#FF5500] group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17M17 17H7V7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Visual Gallery Strip: Royal Catering, Artisanal Mithai & Luxury Bar Mixology -->
                    <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=900&q=80"
                                alt="Artisanal Indian Mithai & Luxury Wedding Gift Hampers"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">01 • ARTISANAL MITHAI & TROUSSEAU BOXES</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Heritage Sweets, Dry-Fruit Hampers & Velvet Gift Packaging</p>
                            </div>
                        </div>

                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=900&q=80"
                                alt="Royal Destination Wedding Catering & Live Counters"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">02 • ₹100 CR WEDDING FOOD PAVILION</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Royal Indian Kitchens, Global Cuisines & Live Tasting Pods</p>
                            </div>
                        </div>

                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=900&q=80"
                                alt="The Wedding Wine Experience & Craft Bar Mixology"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">03 • BAR, MIXOLOGY & WINE EXPERIENCE</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Craft Cocktails, Sommelier Tasting & Molecular Beverage Bars</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Market Reach & Buyer Numbers Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 border-b border-white/15 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">01 / COMBINED BUYER FOOTFALL</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">15,000+</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Planners, Hoteliers & HNI/NRI Families</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">02 / PLANNER EMPANELMENT</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">3,000+</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Top Wedding Planners & Event Agencies</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">03 / DESTINATION HUBS</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">28 States</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">& 18+ International Wedding Circuits</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">04 / SHOW DATES</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">2-4 Jul</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">2027 • Yashobhoomi (IICC), New Delhi</p>
                </div>
            </div>

            <!-- 3. Why Caterers, Mithai Brands & F&B Leaders Exhibit Here (6 Cards with Visual Headers) -->
            <div class="p-8 sm:p-12 lg:p-16 border-b border-white/15">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">High-Volume Wedding F&B Contracts</span>
                        <h2 class="text-2xl sm:text-4xl font-medium tracking-tight mt-1">Why Exhibit At Sweets & Catering India Expo 2027</h2>
                    </div>
                    <span class="text-xs uppercase tracking-widest text-neutral-400">Live Tasting + Bulk Trousseau Gifting Orders</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <!-- Card 1 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=800&q=80" alt="Live Wedding Food Tasting Pods" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">01 / LIVE TASTING PODS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Direct Tastings For Planners & Families</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Serve curated signature courses from dedicated live tasting pods—allowing destination planners and wedding families to experience your hospitality standards firsthand before booking.
                            </p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=800&q=80" alt="Gourmet Mithai & Wedding Invitation Hampers" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">02 / BULK MITHAI & GIFTING</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">High-Volume Bhaji & Trousseau Orders</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Lock in bulk orders for luxury wedding invitation boxes, room welcome hampers, artisanal mithai, gourmet chocolates, and dry-fruit collections for the 2027–28 season.
                            </p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=800&q=80" alt="5-Star Hotel & Destination Venue Empanelment" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">03 / VENUE & HOTEL TIE-UPS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Empanelment With Palaces & Resorts</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Connect directly with General Managers and F&B Directors of destination resorts and banquet properties seeking specialist outdoor wedding caterers across India and overseas.
                            </p>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=800&q=80" alt="The Wedding Wine Experience & Craft Mixology" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">04 / WINE & CRAFT MIXOLOGY</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">The Wedding Wine & Bar Experience</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Showcase bespoke cocktail bars, zero-proof botanical infusions, wine pairings, and luxury ice/barware setups in front of Sangeet and cocktail-night decision-makers.
                            </p>
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=800&q=80" alt="Commercial Banquet Kitchen & Tableware" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">05 / BANQUET GEAR & TABLEWARE</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Silverware, Chafing & Kitchen Tech</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Supply brass/silver buffet presentation ware, live-station carts, commercial mobile kitchens, and food-safety packaging to India’s largest catering operators.
                            </p>
                        </div>
                    </div>

                    <!-- Card 6 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=800&q=80" alt="Culinary Awards & Regional Roadshows" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">06 / CULINARY AWARDS & MEDIA</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Culinary Honors, TV & Roadshows</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Gain national recognition at the <strong class="text-white">Global Excellence & Innovation Awards</strong>, feature on <strong class="text-white">Wedding India TV</strong> & Magazine, and join state tasting roadshows.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- 4. Exhibitor Categories & Culinary Pavilion Packages -->
            <div class="grid grid-cols-1 lg:grid-cols-12 border-b border-white/15 divide-y lg:divide-y-0 lg:divide-x divide-white/15">

                <!-- Left 6 Columns: Exhibitor Categories with Visual Header -->
                <div class="lg:col-span-6 p-8 sm:p-12 lg:p-14 bg-[#111111] flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 mb-6 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1000&q=80"
                                alt="Luxury Indian Wedding Gastronomy & Feast"
                                class="w-full h-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <span class="absolute bottom-3 left-4 text-xs font-bold uppercase tracking-widest text-white">
                                WHO SHOULD EXHIBIT • CULINARY & MITHAI PAVILIONS
                            </span>
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-medium tracking-tight">
                            Exhibitor Profile & Pavilion Zones
                        </h3>
                        <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                            Dedicated culinary, confectionery, and beverage zones at Yashobhoomi (IICC):
                        </p>

                        <ul class="mt-6 space-y-3.5 border-t border-white/10 pt-6 text-sm text-neutral-300">
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Luxury Wedding Caterers & Royal Kitchens:</strong> Multi-cuisine destination caterers, regional specialty chefs (Awadhi, Rajasthani, Wazwan, South Indian), and banquet operators.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Heritage Mithai, Bakery & Gourmet Sweet Houses:</strong> Artisanal sweet makers, patisseries, luxury chocolatiers, and custom dry-fruit gifting brands.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Craft Bar, Mixology, Wine & Beverage Brands:</strong> Luxury bar setups, sommelier experiences, specialty coffee/tea bars, and craft mixers.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Trousseau Gifting & Luxury Box Packaging:</strong> Velvet & brass hamper makers, rigid box manufacturers, and bespoke wedding favor studios.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Banquet Tableware, Crockery & Catering Equipment:</strong> Silver/copper chafing dishes, live cooking counters, commercial kitchen gear, and cold-chain logistics.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Right 6 Columns: Tasting Pods & Pavilion Packages with Visual Header -->
                <div class="lg:col-span-6 p-8 sm:p-12 lg:p-14 bg-[#151515] flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 mb-6 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1000&q=80"
                                alt="Exhibition Pavilion & Live Tasting Booth"
                                class="w-full h-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <span class="absolute bottom-3 left-4 text-xs font-bold uppercase tracking-widest text-white">
                                TASTING PODS & PAVILION PACKAGES
                            </span>
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-medium tracking-tight">
                            Exhibitor Space & Founding Partner Plans
                        </h3>

                        <div class="mt-6 space-y-4">
                            <div class="bg-[#111111] border border-white/15 p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">01 • MITHAI / GIFTING TURNKEY STALL</span>
                                    <span class="text-sm font-bold text-white">From ₹65,000</span>
                                </div>
                                <p class="text-xs text-neutral-400 mt-2 leading-relaxed">
                                    Ready-to-exhibit booth with display counters, spotlights, fascia branding, power socket, and direct planner/family lead access.
                                </p>
                            </div>

                            <div class="bg-[#111111] border border-white/15 p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">02 • LIVE CULINARY TASTING POD (15–24 SQM)</span>
                                    <span class="text-sm font-bold text-white">Custom Tariff</span>
                                </div>
                                <p class="text-xs text-neutral-400 mt-2 leading-relaxed">
                                    Two-side open corner tasting lounge with dedicated plating prep counter, power/exhaust provision, and Hosted Planner tasting slots.
                                </p>
                            </div>

                            <div class="bg-white text-[#0A0A0A] border-l-4 border-[#FF5500] p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">03 • FOUNDING PARTNER PAVILION (36 SQM)</span>
                                    <span class="text-xs font-bold bg-[#111111] text-white px-2.5 py-1 rounded-full">+ 9 SQM FREE NEXT YEAR</span>
                                </div>
                                <p class="text-xs text-neutral-700 mt-2 leading-relaxed">
                                    Book 36 sqm at Founding Partner special rates and get <strong class="text-[#0A0A0A]">next year 9 sqm free</strong>, plus featured Podcast, Business Magazine profile, and ₹100 Cr Wedding Food spotlight.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-4 border-t border-white/10 flex items-center justify-between">
                        <span class="text-xs text-neutral-400">Help Center: <strong class="text-white">999-185-6776</strong></span>
                        <a href="#sweets-catering-exhibitor-booking" class="text-xs font-bold uppercase tracking-wider text-[#FF5500] hover:text-white transition">
                            Request Floorplan & Tariff →
                        </a>
                    </div>
                </div>

            </div>

            <!-- 5. Sweets & Catering India Expo Exhibitor Booking Form -->
            <div id="sweets-catering-exhibitor-booking" class="p-8 sm:p-12 lg:p-16">
                <div class="max-w-5xl mx-auto bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] p-8 sm:p-12">
                    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-black/10">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">SWEETS & CATERING INDIA EXPO 2027 • EXHIBITOR DESK</span>
                            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1">
                                Book A Tasting Pod Or Exhibitor Stall
                            </h2>
                            <p class="text-xs sm:text-sm text-neutral-600 mt-1">
                                Share your catering kitchen, mithai brand, or bar setup details—our team will send available tasting pods, floorplan maps, and Founding Partner rates.
                            </p>
                        </div>
                        <span class="bg-[#111111] text-white text-xs font-bold px-4 py-2 rounded-full">
                            Helpline: 999-185-6776
                        </span>
                    </div>
                    <div>
                        @if ($submitted)
                            <div class="mt-8 border-t-4 border-[#FF5500] bg-neutral-100 p-6 sm:p-8">
                                <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">
                                    Inquiry Confirmed • Wedding India Expo 2027
                                </span>
                                <h3 class="text-xl sm:text-2xl font-bold text-[#0A0A0A] mt-2">
                                    Thank You — Your Stall & Floorplan Request Is In
                                </h3>
                                <p class="text-sm text-neutral-700 mt-2">
                                    Our exhibitor desk has received your details and will share available stall options, floorplan layouts, and Founding Partner rates for <strong>02 – 04 July 2027 at Yashobhoomi (IICC), Dwarka, New Delhi</strong>.
                                </p>
                                <p class="text-xs text-neutral-600 mt-3">
                                    Need immediate assistance? Call or WhatsApp <strong>999-185-6776</strong> or email <strong>team@weddingindiaexpo.com</strong>.
                                </p>
                                <button
                                    type="button"
                                    wire:click="$set('submitted', false)"
                                    class="mt-6 inline-flex items-center justify-center bg-[#111111] hover:bg-[#FF5500] text-white px-6 py-3 text-xs font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer"
                                >
                                    Submit Another Inquiry
                                </button>
                            </div>
                        @else
                            <form wire:submit.prevent="subBmitweddinggiftexpo('sweets-catering-india-expo')" class="mt-8 space-y-6">
                            
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Contact Person Name *</label>
                                        <input type="text" name="name" wire:model.lazy="name" placeholder="Enter your full name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Caterer / Mithai / Bar Brand Name *</label>
                                        <input type="text" name="company" wire:model.lazy="company"  placeholder="Your brand or hospitality group" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Phone / WhatsApp *</label>
                                        <input type="tel" name="phone" wire:model.lazy="phone"   placeholder="+91 999-185-6776" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Business Email *</label>
                                        <input type="email" name="email" wire:model.lazy="email" placeholder="you@brand.com" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Culinary / Product Category *</label>
                                        <select name="category" wire:model.lazy="category" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                            <option value="Luxury Wedding Caterer & Royal Kitchen">Luxury Wedding Caterer & Royal Kitchen</option>
                                            <option value="Heritage Mithai, Bakery & Gourmet Sweets">Heritage Mithai, Bakery & Gourmet Sweets</option>
                                            <option value="Craft Bar, Mixology & Wine Experience">Craft Bar, Mixology & Wine Experience</option>
                                            <option value="Luxury Trousseau Hampers & Gift Packaging">Luxury Trousseau Hampers & Gift Packaging</option>
                                            <option value="Banquet Tableware, Chafing & Kitchen Equipment">Banquet Tableware, Chafing & Kitchen Equipment</option>
                                            <option value="Specialty Coffee, Tea & Artisanal Beverage Bar">Specialty Coffee, Tea & Artisanal Beverage Bar</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Preferred Space Option *</label>
                                        <select name="booth_size" wire:model.lazy="booth_size" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                            <option value="Turnkey Booth (Starting ₹65,000)">Turnkey Booth (Starting ₹65,000)</option>
                                            <option value="15 sqm Two-Side Open Tasting Pod">15 sqm Two-Side Open Tasting Pod</option>
                                            <option value="24 sqm Corner Culinary Lounge">24 sqm Corner Culinary Lounge</option>
                                            <option value="36 sqm Founding Partner + 9 sqm Free Next Year">36 sqm Founding Partner + 9 sqm Free Next Year</option>
                                            <option value="Send Floorplan & Brochure First">Send Floorplan & Brochure First</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">
                                        City, Signature Menu / Product Lineup & Power Requirements
                                    </label>
                                    <textarea rows="3" name="notes" wire:model.lazy="notes" placeholder="Share your city, signature cuisines or mithai range, and whether you require live tasting counter / electrical load provisions..." class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]"></textarea>
                                </div>

                                <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-black/10">
                                    <span class="text-xs text-neutral-600">
                                        02 – 04 July 2027 • Yashobhoomi (IICC), Dwarka, New Delhi • team@weddingindiaexpo.com
                                    </span>
                                    <button type="submit" class="inline-flex items-center justify-center gap-3 bg-[#111111] hover:bg-[#FF5500] text-white px-8 py-4 text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer">
                                        <span>Request Tasting Pod & Floorplan →</span>
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                    
                </div>
            </div>

        </section>
    @elseif($board == 'bartender-india-expo')
        <section id="bartender-india-expo" class="w-full max-w-[1280px] mx-auto bg-[#111111] text-white border-t border-white/15">

            <!-- 1. Split-Horizon Hero Banner with Visual Showcase -->
            <div class="relative bg-[#111111] border-b border-white/15 overflow-hidden">
                <!-- Top White Horizon Band -->
                <div class="hidden lg:block absolute top-0 inset-x-0 h-[112px] bg-white z-0"></div>

                <!-- Subtle Warm Amber-Orange Radial Glow -->
                <div class="absolute top-24 right-10 w-[520px] h-[340px] rounded-full bg-gradient-to-tr from-[#FF5500]/25 via-amber-500/10 to-transparent blur-[115px] pointer-events-none z-0"></div>

                <div class="relative z-10 p-8 sm:p-12 lg:pt-7 lg:px-16 lg:pb-14">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-8 lg:mb-12">
                        <span class="bg-[#FF5500] text-white text-[11px] font-semibold tracking-widest uppercase px-5 py-2 rounded-full shadow-md">
                            BARTENDER INDIA EXPO 2027 • THE WEDDING WINE & MIXOLOGY EXPERIENCE
                        </span>
                        <span class="text-xs font-semibold uppercase tracking-widest text-neutral-400 lg:text-[#0A0A0A]">
                           @if (!empty($showdetails?->start_date))
                                @if (!empty($showdetails?->end_date) && $showdetails->start_date->ne($showdetails->end_date))
                                    @if ($showdetails->start_date->isSameMonth($showdetails->end_date) && $showdetails->start_date->isSameYear($showdetails->end_date))
                                        {{ $showdetails->start_date->format('d') }} – {{ $showdetails->end_date->format('d F Y') }}
                                    @else
                                        {{ $showdetails->start_date->format('d M') }} – {{ $showdetails->end_date->format('d M Y') }}
                                    @endif
                                @else
                                    {{ $showdetails->start_date->format('d F Y') }}
                                @endif
                            @else
                                02 – 04 JULY 2027
                            @endif
                            @if (!empty($showdetails?->venue_name))
                                • {{ collect([$showdetails->venue_name, $showdetails->city, $showdetails->country])->filter()->implode(', ') }}
                            @endif

                        </span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                        <div class="lg:col-span-8">
                            <h1 class="text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.04]">
                                <span class="block text-white lg:text-[#0A0A0A]">Bartender India</span>
                                <span class="block text-white mt-1">Expo 2027.</span>
                            </h1>
                            <p class="text-sm sm:text-base text-neutral-300 mt-6 max-w-2xl leading-relaxed">
                                India’s premier luxury bar, mixology, and beverage hospitality showcase—connecting <strong class="text-white">Celebrity Bartenders, Mobile Luxury Bar Operators, Craft Spirit & Wine Labels, Molecular Mixologists, and Barware Manufacturers</strong> directly with 15,000+ destination wedding planners, 5-star F&B directors, and HNI/NRI families at <strong class="text-white">Yashobhoomi (IICC), New Delhi</strong>.
                            </p>
                        </div>

                        <!-- High-Contrast Exhibitor Stall Card with Craft Mixology Preview -->
                        <div class="lg:col-span-4 bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] overflow-hidden">
                            <div class="relative h-40 overflow-hidden bg-neutral-900">
                                <img
                                    src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=900&q=80"
                                    alt="Luxury Craft Cocktail Bar & Mixology Showcase"
                                    class="w-full h-full object-cover object-center"
                                />
                                <span class="absolute bottom-3 left-3 bg-[#111111]/90 text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">
                                    MIXOLOGY • WINE • LUXURY BARS
                                </span>
                            </div>

                            <div class="p-6 sm:p-7">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">
                                    BAR ISLANDS & TASTING LOUNGES
                                </span>
                                <div class="mt-1.5 flex items-baseline gap-2">
                                    <span class="text-3xl sm:text-4xl font-bold tracking-tight">₹65,000</span>
                                    <span class="text-xs font-bold uppercase tracking-wider text-neutral-600">Starting Tariff</span>
                                </div>
                                <p class="text-xs text-neutral-600 mt-2 leading-relaxed">
                                    Includes dual footfall from <strong class="text-[#0A0A0A]">Wedding India Expo 2027</strong>, Hosted Planner Tasting Sessions & 2-Year Print Magazine visibility.
                                </p>
                                <a href="#bartender-exhibitor-booking" class="mt-5 group flex items-center justify-between w-full bg-[#111111] hover:bg-[#FF5500] text-white px-5 py-3.5 transition-colors duration-300">
                                    <span class="text-xs font-bold uppercase tracking-wider">Reserve Bar Booth Or Lounge</span>
                                    <svg class="w-4 h-4 text-[#FF5500] group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17M17 17H7V7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Visual Gallery Strip: Flair Bartending, Sommelier Wine Tasting & Zero-Proof Botanical Bars -->
                    <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1551024709-8f23befc6f87?auto=format&fit=crop&w=900&q=80"
                                alt="Luxury Mobile Wedding Bar & Smoked Cocktail Craft"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">01 • LUXURY MOBILE BARS & MIXOLOGY</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Bespoke Sangeet Bars, Molecular Cocktails & Flair Showcases</p>
                            </div>
                        </div>

                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?auto=format&fit=crop&w=900&q=80"
                                alt="The Wedding Wine Experience & Sommelier Tasting"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">02 • THE WEDDING WINE EXPERIENCE</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Fine Wines, Champagne Towers, Craft Spirits & Sommeliers</p>
                            </div>
                        </div>

                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1536935338788-846bb9981813?auto=format&fit=crop&w=900&q=80"
                                alt="Zero-Proof Botanical Mixology & Artisanal Ice"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">03 • ZERO-PROOF BOTANICALS & BARWARE</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Artisanal Ice, Craft Mixers, Crystal Glassware & Bar Tools</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Market Reach & Buyer Numbers Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 border-b border-white/15 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">01 / COMBINED BUYER FOOTFALL</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">15,000+</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Planners, Hoteliers & HNI/NRI Families</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">02 / PLANNER EMPANELMENT</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">3,000+</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Wedding Planners & Sangeet Producers</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">03 / DESTINATION HUBS</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">28 States</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">& 18+ Global Destination Circuits</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">04 / SHOW DATES</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">2-4 Jul</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">2027 • Yashobhoomi (IICC), New Delhi</p>
                </div>
            </div>

            <!-- 3. Why Bar Operators, Beverage Brands & Mixologists Exhibit Here (6 Cards with Visual Headers) -->
            <div class="p-8 sm:p-12 lg:p-16 border-b border-white/15">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">High-Margin Wedding & Hospitality Contracts</span>
                        <h2 class="text-2xl sm:text-4xl font-medium tracking-tight mt-1">Why Exhibit At Bartender India Expo 2027</h2>
                    </div>
                    <span class="text-xs uppercase tracking-widest text-neutral-400">Live Mixology Demos + Season Retainers</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <!-- Card 1 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=800&q=80" alt="Sangeet & Cocktail Night Bar Booking" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">01 / PLANNER RETAINERS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Direct Sangeet & Destination Bar Bookings</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Pitch bespoke bar concepts—from welcome pool-party sundowners to high-energy Sangeet cocktail islands—directly to 3,000+ top wedding planners and HNI families.
                            </p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?auto=format&fit=crop&w=800&q=80" alt="The Wedding Wine Experience Tasting Sessions" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">02 / WINE & SPIRIT SHOWCASE</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">The Wedding Wine & Tasting Lounge</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Host guided sommelier tastings, vineyard launches, and craft spirit pairings for luxury banquet buyers, hotel F&B heads, and wedding hosts.
                            </p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1536935338788-846bb9981813?auto=format&fit=crop&w=800&q=80" alt="Zero-Proof Mocktail & Botanical Beverage Bars" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">03 / ZERO-PROOF & BOTANICALS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">High-Demand Zero-Proof Luxury Bars</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Capture massive demand for non-alcoholic botanical elixirs, artisanal tonics, cold-pressed infusions, and traditional Indian sherbet bars across dry-state and family weddings.
                            </p>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1551024709-8f23befc6f87?auto=format&fit=crop&w=800&q=80" alt="Live Mixology & Flair Championship Arena" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">04 / LIVE MIXOLOGY ARENA</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Live Flair & Signature Cocktail Arena</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Perform live molecular mixology, smoke-bubble presentations, and flair bartending battles in front of VIP buyers, hoteliers, and hospitality media.
                            </p>
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1575037614876-c38a4d44f5b8?auto=format&fit=crop&w=800&q=80" alt="Crystal Glassware, Artisanal Ice & Bar Equipment" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">05 / BARWARE & ICE TECH</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Crystal Glassware, Ice & Bar Counters</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Supply crystal stemware, custom monogrammed ice blocks, portable LED bar counters, and speed-rail equipment to caterers, clubs, and luxury hotels.
                            </p>
                        </div>
                    </div>

                    <!-- Card 6 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=800&q=80" alt="Hospitality Awards, TV & Regional Roadshows" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">06 / AWARDS & ROADSHOWS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Mixology Honors, TV & Tasting Roadshows</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Win national recognition at the <strong class="text-white">Global Excellence & Innovation Awards</strong>, feature on <strong class="text-white">Wedding India TV</strong> & Magazine, and pour at state roadshows.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- 4. Exhibitor Categories & Bar Pavilion Packages -->
            <div class="grid grid-cols-1 lg:grid-cols-12 border-b border-white/15 divide-y lg:divide-y-0 lg:divide-x divide-white/15">

                <!-- Left 6 Columns: Exhibitor Categories with Visual Header -->
                <div class="lg:col-span-6 p-8 sm:p-12 lg:p-14 bg-[#111111] flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 mb-6 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=1000&q=80"
                                alt="Luxury Bar & Beverage Hospitality Showcase"
                                class="w-full h-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <span class="absolute bottom-3 left-4 text-xs font-bold uppercase tracking-widest text-white">
                                WHO SHOULD EXHIBIT • BAR & BEVERAGE PAVILIONS
                            </span>
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-medium tracking-tight">
                            Exhibitor Profile & Pavilion Zones
                        </h3>
                        <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                            Dedicated mixology, wine, and bar hospitality zones at Yashobhoomi (IICC):
                        </p>

                        <ul class="mt-6 space-y-3.5 border-t border-white/10 pt-6 text-sm text-neutral-300">
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Luxury Wedding Bar & Mixology Agencies:</strong> Mobile cocktail bars, molecular mixologists, flair bartending troupes, and themed Sangeet bar setups.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Fine Wine, Champagne & Craft Spirit Houses:</strong> Vineyards, importers, single-malt/gin distillers, and sommelier tasting lounges.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Zero-Proof Mixers, Syrups & Botanical Brands:</strong> Artisanal tonic waters, cocktail bitters, dehydrated garnishes, and non-alcoholic spirit alternatives.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Artisanal Ice, Crystal Glassware & Bar Tools:</strong> Crystal-clear ice sculptors, imported stemware, copper/brass barware, and smoking guns.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Portable Bar Furniture & Bartending Academies:</strong> Modular LED/brass bar counters, commercial blenders/ice machines, and hospitality training institutes.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Right 6 Columns: Bar Islands & Pavilion Packages with Visual Header -->
                <div class="lg:col-span-6 p-8 sm:p-12 lg:p-14 bg-[#151515] flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 mb-6 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1000&q=80"
                                alt="Exhibition Pavilion & Bar Island Setup"
                                class="w-full h-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <span class="absolute bottom-3 left-4 text-xs font-bold uppercase tracking-widest text-white">
                                BAR ISLANDS & PAVILION PACKAGES
                            </span>
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-medium tracking-tight">
                            Exhibitor Space & Founding Partner Plans
                        </h3>

                        <div class="mt-6 space-y-4">
                            <div class="bg-[#111111] border border-white/15 p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">01 • BARWARE / MIXER TURNKEY STALL</span>
                                    <span class="text-sm font-bold text-white">From ₹65,000</span>
                                </div>
                                <p class="text-xs text-neutral-400 mt-2 leading-relaxed">
                                    Ready-to-exhibit booth with display shelving, counter, spotlights, fascia branding, power socket, and direct planner/hotelier lead access.
                                </p>
                            </div>

                            <div class="bg-[#111111] border border-white/15 p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">02 • LIVE MIXOLOGY & WINE ISLAND (15–24 SQM)</span>
                                    <span class="text-sm font-bold text-white">Custom Tariff</span>
                                </div>
                                <p class="text-xs text-neutral-400 mt-2 leading-relaxed">
                                    Two-side open corner bar island with custom back-bar shelving, prep counter, power provision, and Hosted Planner tasting appointments.
                                </p>
                            </div>

                            <div class="bg-white text-[#0A0A0A] border-l-4 border-[#FF5500] p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">03 • FOUNDING PARTNER PAVILION (36 SQM)</span>
                                    <span class="text-xs font-bold bg-[#111111] text-white px-2.5 py-1 rounded-full">+ 9 SQM FREE NEXT YEAR</span>
                                </div>
                                <p class="text-xs text-neutral-700 mt-2 leading-relaxed">
                                    Book 36 sqm at Founding Partner special rates and get <strong class="text-[#0A0A0A]">next year 9 sqm free</strong>, plus featured Podcast, Business Magazine profile, and Official Bar Partner stage spotlight.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-4 border-t border-white/10 flex items-center justify-between">
                        <span class="text-xs text-neutral-400">Help Center: <strong class="text-white">999-185-6776</strong></span>
                        <a href="#bartender-exhibitor-booking" class="text-xs font-bold uppercase tracking-wider text-[#FF5500] hover:text-white transition">
                            Request Floorplan & Tariff →
                        </a>
                    </div>
                </div>

            </div>

            <!-- 5. Bartender India Expo Exhibitor Booking Form -->
            <div id="bartender-exhibitor-booking" class="p-8 sm:p-12 lg:p-16">
                <div class="max-w-5xl mx-auto bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] p-8 sm:p-12">
                    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-black/10">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">BARTENDER INDIA EXPO 2027 • EXHIBITOR DESK</span>
                            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1">
                                Book A Bar Island Or Exhibitor Stall
                            </h2>
                            <p class="text-xs sm:text-sm text-neutral-600 mt-1">
                                Share your bar agency, beverage brand, or barware details—our team will send available island locations, floorplan maps, and Founding Partner rates.
                            </p>
                        </div>
                        <span class="bg-[#111111] text-white text-xs font-bold px-4 py-2 rounded-full">
                            Helpline: 999-185-6776
                        </span>
                    </div>
                    <div>
                         @if ($submitted)
                            <div class="mt-8 border-t-4 border-[#FF5500] bg-neutral-100 p-6 sm:p-8">
                                <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">
                                    Inquiry Confirmed • Wedding India Expo 2027
                                </span>
                                <h3 class="text-xl sm:text-2xl font-bold text-[#0A0A0A] mt-2">
                                    Thank You — Your Stall & Floorplan Request Is In
                                </h3>
                                <p class="text-sm text-neutral-700 mt-2">
                                    Our exhibitor desk has received your details and will share available stall options, floorplan layouts, and Founding Partner rates for <strong>02 – 04 July 2027 at Yashobhoomi (IICC), Dwarka, New Delhi</strong>.
                                </p>
                                <p class="text-xs text-neutral-600 mt-3">
                                    Need immediate assistance? Call or WhatsApp <strong>999-185-6776</strong> or email <strong>team@weddingindiaexpo.com</strong>.
                                </p>
                                <button
                                    type="button"
                                    wire:click="$set('submitted', false)"
                                    class="mt-6 inline-flex items-center justify-center bg-[#111111] hover:bg-[#FF5500] text-white px-6 py-3 text-xs font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer"
                                >
                                    Submit Another Inquiry
                                </button>
                            </div>
                        @else
                        <form wire:submit.prevent="subBmitweddinggiftexpo('bartender-india-expo')" class="mt-8 space-y-6">
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Contact Person Name *</label>
                                    <input type="text" name="name" wire:model.lazy="name" placeholder="Enter your full name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Bar Brand / Beverage Company *</label>
                                    <input type="text" name="company" wire:model.lazy="company" placeholder="Your bar agency or beverage label" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Phone / WhatsApp *</label>
                                    <input type="tel" name="phone" wire:model.lazy="phone" placeholder="+91 999-185-6776" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Business Email *</label>
                                    <input type="email" name="email" wire:model.lazy="email" placeholder="you@brand.com" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Bar / Beverage Category *</label>
                                    <select name="category" wire:model.lazy="category" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                        <option value="Luxury Wedding Bar & Mixology Agency">Luxury Wedding Bar & Mixology Agency</option>
                                        <option value="Fine Wine, Champagne & Craft Spirits">Fine Wine, Champagne & Craft Spirits</option>
                                        <option value="Zero-Proof Mixers, Syrups & Botanicals">Zero-Proof Mixers, Syrups & Botanicals</option>
                                        <option value="Artisanal Ice, Crystal Glassware & Barware">Artisanal Ice, Crystal Glassware & Barware</option>
                                        <option value="Portable Bar Counters & Bar Equipment">Portable Bar Counters & Bar Equipment</option>
                                        <option value="Bartending Academy & Flair Performers">Bartending Academy & Flair Performers</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Preferred Space Option *</label>
                                    <select name="booth_size" wire:model.lazy="booth_size" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                        <option value="Turnkey Booth (Starting ₹65,000)">Turnkey Booth (Starting ₹65,000)</option>
                                        <option value="15 sqm Two-Side Open Bar Island">15 sqm Two-Side Open Bar Island</option>
                                        <option value="24 sqm Corner Wine & Mixology Lounge">24 sqm Corner Wine & Mixology Lounge</option>
                                        <option value="36 sqm Founding Partner + 9 sqm Free Next Year">36 sqm Founding Partner + 9 sqm Free Next Year</option>
                                        <option value="Send Floorplan & Brochure First">Send Floorplan & Brochure First</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">
                                    City, Signature Bar Concept Or Live Arena Demo Interest
                                </label>
                                <textarea rows="3" name="notes" wire:model.lazy="notes" placeholder="Share your city, signature cocktail/wine concept, and whether you'd like to perform a live mixology session on stage..." class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]"></textarea>
                            </div>

                            <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-black/10">
                                <span class="text-xs text-neutral-600">
                                    02 – 04 July 2027 • Yashobhoomi (IICC), Dwarka, New Delhi • team@weddingindiaexpo.com
                                </span>
                                <button type="submit" class="inline-flex items-center justify-center gap-3 bg-[#111111] hover:bg-[#FF5500] text-white px-8 py-4 text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer">
                                    <span>Request Bar Island & Floorplan →</span>
                                </button>
                            </div>
                        </form>
                        @endif
                    </div>
                </div>
            </div>

        </section>
    @elseif($board == 'customize-india-expo')
        <section id="customize-india-expo" class="w-full max-w-[1280px] mx-auto bg-[#111111] text-white border-t border-white/15">

            <!-- 1. Split-Horizon Hero Banner with Visual Showcase -->
            <div class="relative bg-[#111111] border-b border-white/15 overflow-hidden">
                <!-- Top White Horizon Band -->
                <div class="hidden lg:block absolute top-0 inset-x-0 h-[112px] bg-white z-0"></div>

                <!-- Subtle Warm Amber-Orange Radial Glow -->
                <div class="absolute top-24 right-10 w-[520px] h-[340px] rounded-full bg-gradient-to-tr from-[#FF5500]/25 via-amber-500/10 to-transparent blur-[115px] pointer-events-none z-0"></div>

                <div class="relative z-10 p-8 sm:p-12 lg:pt-7 lg:px-16 lg:pb-14">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-8 lg:mb-12">
                        <span class="bg-[#FF5500] text-white text-[11px] font-semibold tracking-widest uppercase px-5 py-2 rounded-full shadow-md">
                            CUSTOMIZE INDIA EXPO 2027 • BESPOKE GIFTING, INVITATIONS & WEDDING PRODUCTION
                        </span>
                        <span class="text-xs font-semibold uppercase tracking-widest text-neutral-400 lg:text-[#0A0A0A]">
                           @if (!empty($showdetails?->start_date))
                                @if (!empty($showdetails?->end_date) && $showdetails->start_date->ne($showdetails->end_date))
                                    @if ($showdetails->start_date->isSameMonth($showdetails->end_date) && $showdetails->start_date->isSameYear($showdetails->end_date))
                                        {{ $showdetails->start_date->format('d') }} – {{ $showdetails->end_date->format('d F Y') }}
                                    @else
                                        {{ $showdetails->start_date->format('d M') }} – {{ $showdetails->end_date->format('d M Y') }}
                                    @endif
                                @else
                                    {{ $showdetails->start_date->format('d F Y') }}
                                @endif
                            @else
                                02 – 04 July 2027
                            @endif
                            @if (!empty($showdetails?->venue_name))
                                • {{ collect([$showdetails->venue_name, $showdetails->city, $showdetails->country])->filter()->implode(', ') }}
                            @endif

                        </span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                        <div class="lg:col-span-8">
                            <h1 class="text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.04]">
                                <span class="block text-white lg:text-[#0A0A0A]">Customize India</span>
                                <span class="block text-white mt-1">Expo 2027.</span>
                            </h1>
                            <p class="text-sm sm:text-base text-neutral-300 mt-6 max-w-2xl leading-relaxed">
                                India’s premier bespoke wedding gifting, luxury stationery, monogrammed trousseau, and custom decor fabrication marketplace—connecting <strong class="text-white">Luxury Invitation Designers, Velvet & Brass Hamper Studios, Custom Neon/Set Fabricators, Monogrammed Merchandise Makers, and Artisanal Favor Brands</strong> directly with 15,000+ destination wedding planners, corporate gifting buyers, and HNI/NRI families at <strong class="text-white">Yashobhoomi (IICC), New Delhi</strong>.
                            </p>
                        </div>

                        <!-- High-Contrast Exhibitor Stall Card with Luxury Custom Box Preview -->
                        <div class="lg:col-span-4 bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] overflow-hidden">
                            <div class="relative h-40 overflow-hidden bg-neutral-900">
                                <img
                                    src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=900&q=80"
                                    alt="Luxury Custom Wedding Invitation Box & Velvet Gift Hamper"
                                    class="w-full h-full object-cover object-center"
                                />
                                <span class="absolute bottom-3 left-3 bg-[#111111]/90 text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">
                                    INVITATIONS • HAMPERS • BESPOKE CRAFT
                                </span>
                            </div>

                            <div class="p-6 sm:p-7">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">
                                    BESPOKE SHOWCASE BOOTHS & PAVILIONS
                                </span>
                                <div class="mt-1.5 flex items-baseline gap-2">
                                    <span class="text-3xl sm:text-4xl font-bold tracking-tight">₹65,000</span>
                                    <span class="text-xs font-bold uppercase tracking-wider text-neutral-600">Starting Tariff</span>
                                </div>
                                <p class="text-xs text-neutral-600 mt-2 leading-relaxed">
                                    Includes dual footfall from <strong class="text-[#0A0A0A]">Wedding India Expo 2027</strong>, Hosted Planner B2B meetings & 2-Year Print Magazine visibility.
                                </p>
                                <a href="#customize-exhibitor-booking" class="mt-5 group flex items-center justify-between w-full bg-[#111111] hover:bg-[#FF5500] text-white px-5 py-3.5 transition-colors duration-300">
                                    <span class="text-xs font-bold uppercase tracking-wider">Reserve Custom Showcase Stall</span>
                                    <svg class="w-4 h-4 text-[#FF5500] group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17M17 17H7V7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Visual Gallery Strip: Luxury Invitations, Custom Gift Hampers & Bespoke Event Props -->
                    <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1607344645866-009c320b63e0?auto=format&fit=crop&w=900&q=80"
                                alt="Bespoke Wedding Invitations, Wax Seals & Acrylic Suites"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">01 • LUXURY INVITATIONS & STATIONERY</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Laser-Cut Boxes, Acrylic Suites, Wax Seals & E-Invites</p>
                            </div>
                        </div>

                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?auto=format&fit=crop&w=900&q=80"
                                alt="Monogrammed Room Hampers & Trousseau Trunks"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">02 • CUSTOM HAMPERS & TROUSSEAU TRUNKS</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Velvet Gift Boxes, Brassware, Scented Candles & Favors</p>
                            </div>
                        </div>

                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=900&q=80"
                                alt="Custom Wedding Props, Monograms & Event Installations"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">03 • BESPOKE PROPS & BRANDED MERCHANDISE</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Custom Monograms, Neon Signage, 3D Props & Guest Kits</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Market Reach & Buyer Numbers Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 border-b border-white/15 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">01 / COMBINED BUYER FOOTFALL</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">15,000+</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Planners, Corporate Buyers & NRI Families</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">02 / PLANNER & STUDIO NETWORK</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">3,000+</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Wedding Planners & Design Agencies</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">03 / DESTINATION HUBS</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">28 States</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">& 18+ Global Wedding & Gifting Markets</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">04 / SHOW DATES</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">2-4 Jul</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">2027 • Yashobhoomi (IICC), New Delhi</p>
                </div>
            </div>

            <!-- 3. Why Custom Gifting, Stationery & Production Studios Exhibit Here (6 Cards with Visual Headers) -->
            <div class="p-8 sm:p-12 lg:p-16 border-b border-white/15">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">High-Volume Bulk & Bespoke Orders</span>
                        <h2 class="text-2xl sm:text-4xl font-medium tracking-tight mt-1">Why Exhibit At Customize India Expo 2027</h2>
                    </div>
                    <span class="text-xs uppercase tracking-widest text-neutral-400">White-Label Bulk + HNI Custom Commissions</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <!-- Card 1 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=800&q=80" alt="Bulk Wedding Invitation & Room Hamper Orders" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">01 / BULK INVITATION & HAMPER ORDERS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">300–1,000+ Box Per-Wedding Orders</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Connect directly with destination planners and HNI families ordering hundreds of custom invitation trunks, welcome room hampers, and return favors for single multi-day weddings.
                            </p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?auto=format&fit=crop&w=800&q=80" alt="White-Label Manufacturing For Planners & Hotels" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">02 / WHITE-LABEL & CORPORATE</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">White-Label Tie-Ups With Planners & Hotels</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Become the backend custom packaging, monogrammed linen, or bespoke amenity supplier for 5-star hotel chains, boutique resorts, and luxury event agencies.
                            </p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=800&q=80" alt="Custom Decor Props & Set Fabrication" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">03 / CUSTOM DECOR & PROPS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Bespoke Stage Props, Brass & Fiber Art</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Showcase custom-fabricated mandap sculptures, monogrammed dance floors, acrylic furniture, and architectural lighting installations to top wedding decorators.
                            </p>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1607344645866-009c320b63e0?auto=format&fit=crop&w=800&q=80" alt="Live Engraving & Personalization Studio" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">04 / LIVE PERSONALIZATION</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">On-Site Calligraphy, Engraving & Perfume Bars</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Pitch interactive live-customization experiences—custom perfume blending, leather embossing, block printing, and live calligraphy—for Mehendi and welcome lounges.
                            </p>
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=800&q=80" alt="NRI & International Export Gifting Buyers" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">05 / NRI & GLOBAL EXPORTS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Export Orders For Overseas Weddings</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Meet NRI families and overseas wedding planners from UAE, UK, USA, and Europe sourcing authentic handcrafted Indian favors and luxury trousseau packaging.
                            </p>
                        </div>
                    </div>

                    <!-- Card 6 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=800&q=80" alt="Awards, Magazine & Roadshow Visibility" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">06 / MEDIA & DESIGN AWARDS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Design Honors, Magazine & Roadshows</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Gain recognition at the <strong class="text-white">Global Excellence & Innovation Awards</strong>, feature in <strong class="text-white">Wedding India Magazine</strong> & TV, and showcase at state roadshows.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- 4. Exhibitor Categories & Bespoke Pavilion Packages -->
            <div class="grid grid-cols-1 lg:grid-cols-12 border-b border-white/15 divide-y lg:divide-y-0 lg:divide-x divide-white/15">

                <!-- Left 6 Columns: Exhibitor Categories with Visual Header -->
                <div class="lg:col-span-6 p-8 sm:p-12 lg:p-14 bg-[#111111] flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 mb-6 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?auto=format&fit=crop&w=1000&q=80"
                                alt="Luxury Custom Wedding Packaging & Artisanal Gifting"
                                class="w-full h-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <span class="absolute bottom-3 left-4 text-xs font-bold uppercase tracking-widest text-white">
                                WHO SHOULD EXHIBIT • BESPOKE CRAFT & GIFTING PAVILIONS
                            </span>
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-medium tracking-tight">
                            Exhibitor Profile & Pavilion Zones
                        </h3>
                        <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                            Dedicated customization, luxury packaging, and bespoke fabrication zones at Yashobhoomi (IICC):
                        </p>

                        <ul class="mt-6 space-y-3.5 border-t border-white/10 pt-6 text-sm text-neutral-300">
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Luxury Wedding Invitations & Paper Craft Studios:</strong> Couture box invitations, foil stamping, acrylic/wood suites, wax seals, and digital RSVP experiences.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Trousseau Trunks, Velvet Boxes & Rigid Packaging:</strong> Custom hamper boxes, embroidered potlis, bridal trousseau trunks, and brass/silver giftware.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Artisanal Favors, Candles, Perfumes & Wellness Kits:</strong> Bespoke fragrances, handcrafted soy candles, organic skincare favors, and gourmet tea/coffee chests.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Custom Decor Props, Neon & Set Fabricators:</strong> 3D fiber/brass installations, custom wedding crests, LED neon signage, and themed furniture studios.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Monogrammed Merchandise & Live Event Artists:</strong> Embroidered guest robes/juttis, live caricature/calligraphy artists, and custom photo-booth creators.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Right 6 Columns: Booth & Pavilion Packages with Visual Header -->
                <div class="lg:col-span-6 p-8 sm:p-12 lg:p-14 bg-[#151515] flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 mb-6 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1000&q=80"
                                alt="Exhibition Pavilion & Bespoke Showcase Booth"
                                class="w-full h-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <span class="absolute bottom-3 left-4 text-xs font-bold uppercase tracking-widest text-white">
                                BOOTH & BESPOKE PAVILION PACKAGES
                            </span>
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-medium tracking-tight">
                            Exhibitor Space & Founding Partner Plans
                        </h3>

                        <div class="mt-6 space-y-4">
                            <div class="bg-[#111111] border border-white/15 p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">01 • BOUTIQUE GIFTING / INVITATION STALL</span>
                                    <span class="text-sm font-bold text-white">From ₹65,000</span>
                                </div>
                                <p class="text-xs text-neutral-400 mt-2 leading-relaxed">
                                    Ready-to-exhibit booth with display shelving, counter, spotlights, fascia branding, power socket, and direct planner/family lead access.
                                </p>
                            </div>

                            <div class="bg-[#111111] border border-white/15 p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">02 • CORNER SHOWCASE PAVILION (15–24 SQM)</span>
                                    <span class="text-sm font-bold text-white">Custom Tariff</span>
                                </div>
                                <p class="text-xs text-neutral-400 mt-2 leading-relaxed">
                                    Two-side open corner layout with custom hamper display pedestals, private consultation table, and Hosted Buyer matchmaking priority.
                                </p>
                            </div>

                            <div class="bg-white text-[#0A0A0A] border-l-4 border-[#FF5500] p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">03 • FOUNDING PARTNER PAVILION (36 SQM)</span>
                                    <span class="text-xs font-bold bg-[#111111] text-white px-2.5 py-1 rounded-full">+ 9 SQM FREE NEXT YEAR</span>
                                </div>
                                <p class="text-xs text-neutral-700 mt-2 leading-relaxed">
                                    Book 36 sqm at Founding Partner special rates and get <strong class="text-[#0A0A0A]">next year 9 sqm free</strong>, plus featured Podcast, Business Magazine profile, and VIP Welcome Hamper branding opportunity.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-4 border-t border-white/10 flex items-center justify-between">
                        <span class="text-xs text-neutral-400">Help Center: <strong class="text-white">999-185-6776</strong></span>
                        <a href="#customize-exhibitor-booking" class="text-xs font-bold uppercase tracking-wider text-[#FF5500] hover:text-white transition">
                            Request Floorplan & Tariff →
                        </a>
                    </div>
                </div>

            </div>

            <!-- 5. Customize India Expo Exhibitor Booking Form -->
            <div id="customize-exhibitor-booking" class="p-8 sm:p-12 lg:p-16">
                <div class="max-w-5xl mx-auto bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] p-8 sm:p-12">
                    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-black/10">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">CUSTOMIZE INDIA EXPO 2027 • EXHIBITOR DESK</span>
                            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1">
                                Book Your Bespoke Showcase Stall Or Pavilion
                            </h2>
                            <p class="text-xs sm:text-sm text-neutral-600 mt-1">
                                Share your brand, invitation studio, or custom fabrication details—our team will send available corner stalls, floorplan maps, and Founding Partner rates.
                            </p>
                        </div>
                        <span class="bg-[#111111] text-white text-xs font-bold px-4 py-2 rounded-full">
                            Helpline: 999-185-6776
                        </span>
                    </div>

                    <div>
                         @if ($submitted)
                            <div class="mt-8 border-t-4 border-[#FF5500] bg-neutral-100 p-6 sm:p-8">
                                <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">
                                    Inquiry Confirmed • Wedding India Expo 2027
                                </span>
                                <h3 class="text-xl sm:text-2xl font-bold text-[#0A0A0A] mt-2">
                                    Thank You — Your Stall & Floorplan Request Is In
                                </h3>
                                <p class="text-sm text-neutral-700 mt-2">
                                    Our exhibitor desk has received your details and will share available stall options, floorplan layouts, and Founding Partner rates for <strong>02 – 04 July 2027 at Yashobhoomi (IICC), Dwarka, New Delhi</strong>.
                                </p>
                                <p class="text-xs text-neutral-600 mt-3">
                                    Need immediate assistance? Call or WhatsApp <strong>999-185-6776</strong> or email <strong>team@weddingindiaexpo.com</strong>.
                                </p>
                                <button
                                    type="button"
                                    wire:click="$set('submitted', false)"
                                    class="mt-6 inline-flex items-center justify-center bg-[#111111] hover:bg-[#FF5500] text-white px-6 py-3 text-xs font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer"
                                >
                                    Submit Another Inquiry
                                </button>
                            </div>
                        @else
                        <form wire:submit.prevent="subBmitweddinggiftexpo('customize-india-expo')" class="mt-8 space-y-6">
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Contact Person Name *</label>
                                    <input type="text" name="name" wire:model.lazy="name" placeholder="Enter your full name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    @error('name') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Studio / Brand / Company Name *</label>
                                    <input type="text" name="company" wire:model.lazy="company" placeholder="Your gifting, invitation, or production brand" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    @error('company') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Phone / WhatsApp *</label>
                                    <input type="tel" name="phone" wire:model.lazy="phone" placeholder="+91 999-185-6776" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    @error('phone') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Business Email *</label>
                                    <input type="email" name="email" wire:model.lazy="email" placeholder="you@brand.com" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    @error('email') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Customization Category *</label>
                                    <select name="category" wire:model.lazy="category" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                        <option value="Luxury Wedding Invitations & Stationery">Luxury Wedding Invitations & Stationery</option>
                                        <option value="Trousseau Trunks, Velvet Boxes & Rigid Packaging">Trousseau Trunks, Velvet Boxes & Rigid Packaging</option>
                                        <option value="Artisanal Favors, Perfumes, Candles & Hampers">Artisanal Favors, Perfumes, Candles & Hampers</option>
                                        <option value="Custom Decor Props, Brassware & Set Fabrication">Custom Decor Props, Brassware & Set Fabrication</option>
                                        <option value="Monogrammed Merchandise & Live Event Artists">Monogrammed Merchandise & Live Event Artists</option>
                                        <option value="Corporate & Hotel Amenity Gifting Manufacturer">Corporate & Hotel Amenity Gifting Manufacturer</option>
                                    </select>
                                    @error('category') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Preferred Space Option *</label>
                                    <select name="booth_size" wire:model.lazy="booth_size" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                        <option value="Turnkey Booth (Starting ₹65,000)">Turnkey Booth (Starting ₹65,000)</option>
                                        <option value="15 sqm Two-Side Open Showcase Booth">15 sqm Two-Side Open Showcase Booth</option>
                                        <option value="24 sqm Corner Bespoke Pavilion">24 sqm Corner Bespoke Pavilion</option>
                                        <option value="36 sqm Founding Partner + 9 sqm Free Next Year">36 sqm Founding Partner + 9 sqm Free Next Year</option>
                                        <option value="Send Floorplan & Brochure First">Send Floorplan & Brochure First</option>
                                    </select>
                                    @error('booth_size') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">
                                    City, Product Lineup Or Official Gift Partner Interest
                                </label>
                                <textarea rows="3" name="notes" wire:model.lazy="notes" placeholder="Share your city, signature bespoke products, and whether you're interested in supplying official VIP/Speaker welcome hampers..." class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]"></textarea>
                                @error('notes') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-black/10">
                                <span class="text-xs text-neutral-600">
                                    02 – 04 July 2027 • Yashobhoomi (IICC), Dwarka, New Delhi • team@weddingindiaexpo.com
                                </span>
                                <button type="submit" class="inline-flex items-center justify-center gap-3 bg-[#111111] hover:bg-[#FF5500] text-white px-8 py-4 text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer">
                                    <span>Request Stall Availability & Floorplan →</span>
                                </button>
                            </div>
                        </form>
                        @endif
                    </div>
                    
                </div>
            </div>

        </section>
    @elseif($board == 'wedding-gift-expo')
        <section id="wedding-gift-expo" class="w-full max-w-[1280px] mx-auto bg-[#111111] text-white border-t border-white/15">

            <!-- 1. Split-Horizon Hero Banner with Visual Showcase -->
            <div class="relative bg-[#111111] border-b border-white/15 overflow-hidden">
                <!-- Top White Horizon Band -->
                <div class="hidden lg:block absolute top-0 inset-x-0 h-[112px] bg-white z-0"></div>

                <!-- Subtle Warm Amber-Orange Radial Glow -->
                <div class="absolute top-24 right-10 w-[520px] h-[340px] rounded-full bg-gradient-to-tr from-[#FF5500]/25 via-amber-500/10 to-transparent blur-[115px] pointer-events-none z-0"></div>

                <div class="relative z-10 p-8 sm:p-12 lg:pt-7 lg:px-16 lg:pb-14">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-8 lg:mb-12">
                        <span class="bg-[#FF5500] text-white text-[11px] font-semibold tracking-widest uppercase px-5 py-2 rounded-full shadow-md">
                            WEDDING GIFT EXPO 2027 • LUXURY TROUSSEAU, HAMPERS & RETURN FAVORS
                        </span>
                        <span class="text-xs font-semibold uppercase tracking-widest text-neutral-400 lg:text-[#0A0A0A]">
                           @if (!empty($showdetails?->start_date))
                                @if (!empty($showdetails?->end_date) && $showdetails->start_date->ne($showdetails->end_date))
                                    @if ($showdetails->start_date->isSameMonth($showdetails->end_date) && $showdetails->start_date->isSameYear($showdetails->end_date))
                                        {{ $showdetails->start_date->format('d') }} – {{ $showdetails->end_date->format('d F Y') }}
                                    @else
                                        {{ $showdetails->start_date->format('d M') }} – {{ $showdetails->end_date->format('d M Y') }}
                                    @endif
                                @else
                                    {{ $showdetails->start_date->format('d F Y') }}
                                @endif
                            @else
                                02 – 04 JULY 2027
                            @endif
                            @if (!empty($showdetails?->venue_name))
                                • {{ collect([$showdetails->venue_name, $showdetails->city, $showdetails->country])->filter()->implode(', ') }}
                            @endif

                        </span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                        <div class="lg:col-span-8">
                            <h1 class="text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.04]">
                                <span class="block text-white lg:text-[#0A0A0A]">Wedding Gift</span>
                                <span class="block text-white mt-1">Expo 2027.</span>
                            </h1>
                            <p class="text-sm sm:text-base text-neutral-300 mt-6 max-w-2xl leading-relaxed">
                                India’s premier luxury wedding gifting, trousseau packaging, and ceremonial favor showcase—connecting <strong class="text-white">Velvet & Brass Hamper Curators, Silverware & Heritage Gift Houses, Artisanal Mithai & Gourmet Confectioners, Bespoke Perfume & Wellness Brands, and Corporate Gifting Manufacturers</strong> directly with 15,000+ destination wedding planners, 5-star hotel procurement heads, and HNI/NRI families at <strong class="text-white">Yashobhoomi (IICC), New Delhi</strong>.
                            </p>
                        </div>

                        <!-- High-Contrast Exhibitor Stall Card with Luxury Gift Box Preview -->
                        <div class="lg:col-span-4 bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] overflow-hidden">
                            <div class="relative h-40 overflow-hidden bg-neutral-900">
                                <img
                                    src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=900&q=80"
                                    alt="Luxury Velvet Wedding Gift Hamper & Ceremonial Box"
                                    class="w-full h-full object-cover object-center"
                                />
                                <span class="absolute bottom-3 left-3 bg-[#111111]/90 text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">
                                    HAMPERS • SILVERWARE • FAVORS
                                </span>
                            </div>

                            <div class="p-6 sm:p-7">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">
                                    GIFTING PAVILIONS & SHOWCASE BOOTHS
                                </span>
                                <div class="mt-1.5 flex items-baseline gap-2">
                                    <span class="text-3xl sm:text-4xl font-bold tracking-tight">₹65,000</span>
                                    <span class="text-xs font-bold uppercase tracking-wider text-neutral-600">Starting Tariff</span>
                                </div>
                                <p class="text-xs text-neutral-600 mt-2 leading-relaxed">
                                    Includes dual footfall from <strong class="text-[#0A0A0A]">Wedding India Expo 2027</strong>, Hosted Planner B2B meetings & 2-Year Print Magazine visibility.
                                </p>
                                <a href="#wedding-gift-exhibitor-booking" class="mt-5 group flex items-center justify-between w-full bg-[#111111] hover:bg-[#FF5500] text-white px-5 py-3.5 transition-colors duration-300">
                                    <span class="text-xs font-bold uppercase tracking-wider">Reserve Gift Showcase Stall</span>
                                    <svg class="w-4 h-4 text-[#FF5500] group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17M17 17H7V7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Visual Gallery Strip: Velvet Gift Hampers, Silverware & Artisanal Favors -->
                    <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?auto=format&fit=crop&w=900&q=80"
                                alt="Luxury Velvet Wedding Hampers & Trousseau Trunks"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">01 • WELCOME HAMPERS & TROUSSEAU TRUNKS</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Velvet Boxes, Embroidered Potlis & Hotel Room Baskets</p>
                            </div>
                        </div>

                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=900&q=80"
                                alt="Gourmet Mithai, Chocolates & Dry-Fruit Gift Chests"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">02 • GOURMET MITHAI & INVITATION BOXES</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Artisanal Sweets, Luxury Chocolates & Saffron/Nut Chests</p>
                            </div>
                        </div>

                        <div class="group relative h-56 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=900&q=80"
                                alt="Silverware, Brass Artifacts, Perfumes & Luxury Favors"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">03 • SILVERWARE, PERFUMES & RETURN FAVORS</span>
                                <p class="text-sm font-semibold text-white mt-0.5">Handcrafted Brass/Silver, Attar Perfumes & Scented Candles</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Market Reach & Buyer Numbers Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 border-b border-white/15 divide-y sm:divide-y-0 sm:divide-x divide-white/15">
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">01 / COMBINED BUYER FOOTFALL</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">15,000+</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Planners, Corporate Buyers & NRI Families</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">02 / PLANNER & STUDIO NETWORK</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">3,000+</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">Destination Wedding Planners & Stylists</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">03 / DESTINATION HUBS</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">28 States</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">& 18+ International Wedding & Gifting Markets</p>
                </div>
                <div class="p-8">
                    <span class="text-xs font-mono font-bold text-[#FF5500]">04 / SHOW DATES</span>
                    <p class="text-3xl sm:text-4xl font-semibold mt-2">2-4 Jul</p>
                    <p class="text-xs text-neutral-400 mt-1 uppercase tracking-wider">2027 • Yashobhoomi (IICC), New Delhi</p>
                </div>
            </div>

            <!-- 3. Why Gifting Brands, Hamper Studios & Packaging Houses Exhibit Here (6 Cards with Visual Headers) -->
            <div class="p-8 sm:p-12 lg:p-16 border-b border-white/15">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">High-Volume Bulk & Ceremonial Orders</span>
                        <h2 class="text-2xl sm:text-4xl font-medium tracking-tight mt-1">Why Exhibit At Wedding Gift Expo 2027</h2>
                    </div>
                    <span class="text-xs uppercase tracking-widest text-neutral-400">300–1,000+ Unit Per-Wedding Orders</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <!-- Card 1 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=800&q=80" alt="Bulk Invitation & Welcome Room Hampers" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">01 / BULK WEDDING ORDERS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">High-Volume Hamper & Favor Contracts</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Close bulk orders for 300–1,000+ invitation boxes, hotel welcome room baskets, Mehendi favors, and Baraat welcome kits per wedding directly with planners and HNI families.
                            </p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=800&q=80" alt="5-Star Hotel & Resort Gifting Tie-Ups" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">02 / HOSPITALITY & CORPORATE</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Hotel Amenity & Festive Corporate Deals</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Partner with luxury resort groups, banquet venues, and corporate procurement heads looking for year-round VIP welcome hampers and festive gifting lines.
                            </p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1513201099705-a9746e1e201f?auto=format&fit=crop&w=800&q=80" alt="Bridal Trousseau Packing & Trunk Designers" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">03 / BRIDAL TROUSSEAU PACKING</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Trousseau Trunks, Saree Covers & Potlis</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Co-located with <strong class="text-white">Saree India Expo 2027</strong>—connecting trousseau packers and velvet box manufacturers directly with bridal boutiques and couture labels.
                            </p>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=800&q=80" alt="Silverware, Brassware & Artisanal Perfumes" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">04 / HEIRLOOM & LUXURY FAVORS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Silverware, Brassware & Bespoke Fragrances</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Showcase hallmarked silver articles, hand-beaten brassware, custom attar perfumes, crystal decor, and luxury wellness hampers to discerning bridal families.
                            </p>
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=800&q=80" alt="NRI & International Wedding Gifting Exports" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">05 / NRI & GLOBAL EXPORTS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">International Destination Gifting Orders</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Meet overseas wedding planners and NRI families from UAE, UK, USA, Singapore, and Europe sourcing lightweight, export-ready Indian wedding favors.
                            </p>
                        </div>
                    </div>

                    <!-- Card 6 -->
                    <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=800&q=80" alt="Awards, Magazine & Roadshow Visibility" class="w-full h-full object-cover" />
                            <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">06 / MEDIA & GIFTING AWARDS</span>
                        </div>
                        <div class="p-7 flex-1">
                            <h3 class="text-xl font-semibold">Gifting Excellence Honors & Media</h3>
                            <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                                Gain recognition at the <strong class="text-white">Global Excellence & Innovation Awards</strong>, feature in <strong class="text-white">Wedding India Magazine</strong> & TV, and join multi-city roadshows.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- 4. Exhibitor Categories & Gifting Pavilion Packages -->
            <div class="grid grid-cols-1 lg:grid-cols-12 border-b border-white/15 divide-y lg:divide-y-0 lg:divide-x divide-white/15">

                <!-- Left 6 Columns: Exhibitor Categories with Visual Header -->
                <div class="lg:col-span-6 p-8 sm:p-12 lg:p-14 bg-[#111111] flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 mb-6 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1000&q=80"
                                alt="Luxury Wedding Gift Hampers & Ceremonial Packaging"
                                class="w-full h-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <span class="absolute bottom-3 left-4 text-xs font-bold uppercase tracking-widest text-white">
                                WHO SHOULD EXHIBIT • GIFTING & TROUSSEAU PAVILIONS
                            </span>
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-medium tracking-tight">
                            Exhibitor Profile & Pavilion Zones
                        </h3>
                        <p class="text-sm text-neutral-400 mt-3 leading-relaxed">
                            Dedicated ceremonial gifting, trousseau packaging, and luxury favor zones at Yashobhoomi (IICC):
                        </p>

                        <ul class="mt-6 space-y-3.5 border-t border-white/10 pt-6 text-sm text-neutral-300">
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Luxury Gift Hampers & Trousseau Packaging Studios:</strong> Velvet & rigid boxes, trousseau trunks, embroidered potlis, and custom basket curators.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Silverware, Brassware & Heritage Artifact Brands:</strong> Hallmarked silver gifts, Pichwai/Meenakari trays, marble inlay, and crystal decor pieces.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Artisanal Mithai, Gourmet Chocolates & Dry-Fruit Chests:</strong> Luxury bhaji boxes, baklava/macaron assortments, saffron, honey, and organic tea chests.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Perfumes, Scented Candles & Luxury Wellness Favors:</strong> Custom attar/perfume bars, botanical skincare sets, and aromatherapy wedding favors.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-2 h-2 rounded-full bg-[#FF5500] mt-1.5 shrink-0"></span>
                                <span><strong class="text-white">Bespoke Invitations, Keepsakes & Return Favors:</strong> Couture box invitations, personalized luggage tags, shawls/stoles, and eco-friendly favor brands.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Right 6 Columns: Booth & Pavilion Packages with Visual Header -->
                <div class="lg:col-span-6 p-8 sm:p-12 lg:p-14 bg-[#151515] flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 mb-6 overflow-hidden border border-white/15">
                            <img
                                src="https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1000&q=80"
                                alt="Exhibition Pavilion & Gift Showcase Booth"
                                class="w-full h-full object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <span class="absolute bottom-3 left-4 text-xs font-bold uppercase tracking-widest text-white">
                                BOOTH & GIFTING PAVILION PACKAGES
                            </span>
                        </div>

                        <h3 class="text-2xl sm:text-3xl font-medium tracking-tight">
                            Exhibitor Space & Founding Partner Plans
                        </h3>

                        <div class="mt-6 space-y-4">
                            <div class="bg-[#111111] border border-white/15 p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">01 • BOUTIQUE GIFTING TURNKEY STALL</span>
                                    <span class="text-sm font-bold text-white">From ₹65,000</span>
                                </div>
                                <p class="text-xs text-neutral-400 mt-2 leading-relaxed">
                                    Ready-to-exhibit stall with display shelving, counter, spotlights, fascia branding, power socket, and direct planner/family lead access.
                                </p>
                            </div>

                            <div class="bg-[#111111] border border-white/15 p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">02 • CORNER HAMPER GALLERY (15–24 SQM)</span>
                                    <span class="text-sm font-bold text-white">Custom Tariff</span>
                                </div>
                                <p class="text-xs text-neutral-400 mt-2 leading-relaxed">
                                    Two-side open corner pavilion with illuminated hamper display pedestals, private consultation table, and Hosted Buyer matchmaking priority.
                                </p>
                            </div>

                            <div class="bg-white text-[#0A0A0A] border-l-4 border-[#FF5500] p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#FF5500]">03 • FOUNDING PARTNER PAVILION (36 SQM)</span>
                                    <span class="text-xs font-bold bg-[#111111] text-white px-2.5 py-1 rounded-full">+ 9 SQM FREE NEXT YEAR</span>
                                </div>
                                <p class="text-xs text-neutral-700 mt-2 leading-relaxed">
                                    Book 36 sqm at Founding Partner special rates and get <strong class="text-[#0A0A0A]">next year 9 sqm free</strong>, plus featured Podcast, Business Magazine profile, and VIP Speaker/Award Hamper branding.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-4 border-t border-white/10 flex items-center justify-between">
                        <span class="text-xs text-neutral-400">Help Center: <strong class="text-white">999-185-6776</strong></span>
                        <a href="#wedding-gift-exhibitor-booking" class="text-xs font-bold uppercase tracking-wider text-[#FF5500] hover:text-white transition">
                            Request Floorplan & Tariff →
                        </a>
                    </div>
                </div>

            </div>

            <!-- 5. Wedding Gift Expo Exhibitor Booking Form -->
            <div id="wedding-gift-exhibitor-booking" class="p-8 sm:p-12 lg:p-16">
                <div class="max-w-5xl mx-auto bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] p-8 sm:p-12">
                    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-black/10">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">WEDDING GIFT EXPO 2027 • EXHIBITOR DESK</span>
                            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1">
                                Book Your Gifting Stall Or Corner Pavilion
                            </h2>
                            <p class="text-xs sm:text-sm text-neutral-600 mt-1">
                                Share your hamper studio, silverware brand, or packaging company details—our team will send available corner stalls, floorplan maps, and Founding Partner rates.
                            </p>
                        </div>
                        <span class="bg-[#111111] text-white text-xs font-bold px-4 py-2 rounded-full">
                            Helpline: 999-185-6776
                        </span>
                    </div>
                    <div>
                        @if ($submitted)
                            <div class="mt-8 border-t-4 border-[#FF5500] bg-neutral-100 p-6 sm:p-8">
                                <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">
                                    Inquiry Confirmed • Wedding India Expo 2027
                                </span>
                                <h3 class="text-xl sm:text-2xl font-bold text-[#0A0A0A] mt-2">
                                    Thank You — Your Stall & Floorplan Request Is In
                                </h3>
                                <p class="text-sm text-neutral-700 mt-2">
                                    Our exhibitor desk has received your details and will share available stall options, floorplan layouts, and Founding Partner rates for <strong>02 – 04 July 2027 at Yashobhoomi (IICC), Dwarka, New Delhi</strong>.
                                </p>
                                <p class="text-xs text-neutral-600 mt-3">
                                    Need immediate assistance? Call or WhatsApp <strong>999-185-6776</strong> or email <strong>team@weddingindiaexpo.com</strong>.
                                </p>
                                <button
                                    type="button"
                                    wire:click="$set('submitted', false)"
                                    class="mt-6 inline-flex items-center justify-center bg-[#111111] hover:bg-[#FF5500] text-white px-6 py-3 text-xs font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer"
                                >
                                    Submit Another Inquiry
                                </button>
                            </div>
                        @else
                            <form wire:submit.prevent="subBmitweddinggiftexpo('wedding-gift-expo')" class="mt-8 space-y-6">
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">check | Contact Person Name *</label>
                                        <input type="text" name="name" wire:model.lazy="name" placeholder="Enter your full name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                        @error ('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Gifting Brand / Studio Name *</label>
                                        <input type="text" name="company" wire:model.lazy="company" placeholder="Your gifting, hamper, or silverware brand" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                        @error ('company') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Phone / WhatsApp *</label>
                                        <input type="tel" name="phone" wire:model.lazy="phone" placeholder="+91 999-185-6776" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                        @error ('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Business Email *</label>
                                        <input type="email" name="email" wire:model.lazy="email" placeholder="you@brand.com" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                        @error ('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Gifting / Product Category *</label>
                                        <select name="category" wire:model.lazy="category" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                            <option value="Luxury Gift Hampers & Trousseau Packaging">Luxury Gift Hampers & Trousseau Packaging</option>
                                            <option value="Silverware, Brassware & Heritage Artifacts">Silverware, Brassware & Heritage Artifacts</option>
                                            <option value="Artisanal Mithai, Chocolates & Dry-Fruit Chests">Artisanal Mithai, Chocolates & Dry-Fruit Chests</option>
                                            <option value="Perfumes, Candles & Luxury Wellness Favors">Perfumes, Candles & Luxury Wellness Favors</option>
                                            <option value="Bespoke Invitations, Keepsakes & Return Favors">Bespoke Invitations, Keepsakes & Return Favors</option>
                                            <option value="Corporate & Hospitality Gifting Manufacturer">Corporate & Hospitality Gifting Manufacturer</option>
                                        </select>
                                        @error ('category') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Preferred Space Option *</label>
                                        <select name="booth_size" wire:model.lazy="booth_size" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                            <option value="Turnkey Booth (Starting ₹65,000)">Turnkey Booth (Starting ₹65,000)</option>
                                            <option value="15 sqm Two-Side Open Showcase Booth">15 sqm Two-Side Open Showcase Booth</option>
                                            <option value="24 sqm Corner Hamper Gallery">24 sqm Corner Hamper Gallery</option>
                                            <option value="36 sqm Founding Partner + 9 sqm Free Next Year">36 sqm Founding Partner + 9 sqm Free Next Year</option>
                                            <option value="Send Floorplan & Brochure First">Send Floorplan & Brochure First</option>
                                        </select>
                                    @error ('booth_size') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    
                                </div>

                            

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">
                                        City, Product Range Or Official VIP Hamper Partner Interest
                                    </label>
                                    <textarea rows="3" name="notes" wire:model.lazy="notes" placeholder="Share your city, signature gift collections, minimum order quantities, or interest in sponsoring official VIP/Speaker welcome hampers..." class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]"></textarea>
                                    @error ('notes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-black/10">
                                    <span class="text-xs text-neutral-600">
                                        02 – 04 July 2027 • Yashobhoomi (IICC), Dwarka, New Delhi • team@weddingindiaexpo.com
                                    </span>
                                    <button type="submit"  class="inline-flex items-center justify-center gap-3 bg-[#111111] hover:bg-[#FF5500] text-white px-8 py-4 text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer">
                                        <span>Request Stall Availability & Floorplan →</span>
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

        </section>
    @endif
</main>

  @php

    $startDateIso = !empty($showdetails?->start_date)
        ? $showdetails->start_date->toIso8601String()
        : '2027-07-02T09:00:00+05:30';

    $endDateIso = !empty($showdetails?->end_date)
        ? $showdetails->end_date->toIso8601String()
        : '2027-07-04T19:00:00+05:30';

    $venueName = $showdetails?->venue_name ?: 'Yashobhoomi (India International Convention & Expo Centre - IICC)';
    $venueCity = $showdetails?->city ?: 'New Delhi';
    $venueRegion = 'Delhi';
    $venueCountry = $showdetails?->country ?: 'IN';

    $expoSchemas = [
        'saree-india-expo' => [
            'name' => 'Saree India Expo 2027',
            'alternateName' => 'Wedding Saree India Expo 2027',
            'url' => url('/saree-india-expo'),
            'logo' => asset('images/saree-india-expo-logo.png'),
            'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=1200&q=80',
            'description' => 'Saree India Expo 2027 (02–04 July 2027 at Yashobhoomi IICC, Dwarka, New Delhi), co-located with Wedding India Expo 2027 for master weavers, handloom clusters, bridal saree houses, and textile buyers.',
        ],
        'photography-videography-india-expo' => [
            'name' => 'Photography & Videography India Expo 2027',
            'alternateName' => 'Wedding Photography & Videography India Expo 2027',
            'url' => url('/photography-videography-india-expo'),
            'logo' => asset('images/photography-videography-india-expo-logo.png'),
            'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1200&q=80',
            'description' => 'Photography & Videography India Expo 2027 (02–04 July 2027 at Yashobhoomi IICC, Dwarka, New Delhi), co-located with Wedding India Expo 2027 for camera gear brands, wedding film studios, album labs, and imaging tech.',
        ],
        'sweets-catering-india-expo' => [
            'name' => 'Sweets & Catering India Expo 2027',
            'alternateName' => 'Wedding Sweets & Catering India Expo 2027',
            'url' => url('/sweets-catering-india-expo'),
            'logo' => asset('images/sweets-catering-india-expo-logo.png'),
            'image' => 'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1200&q=80',
            'description' => 'Sweets & Catering India Expo 2027 (02–04 July 2027 at Yashobhoomi IICC, Dwarka, New Delhi), co-located with Wedding India Expo 2027 for luxury wedding caterers, artisanal mithai makers, and culinary pavilions.',
        ],
        'bartender-india-expo' => [
            'name' => 'Bartender India Expo 2027',
            'alternateName' => 'Wedding Bartender & Wine Experience Expo 2027',
            'url' => url('/bartender-india-expo'),
            'logo' => asset('images/bartender-india-expo-logo.png'),
            'image' => 'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=1200&q=80',
            'description' => 'Bartender India Expo 2027 (02–04 July 2027 at Yashobhoomi IICC, Dwarka, New Delhi), co-located with Wedding India Expo 2027 for luxury wedding bar operators, mixologists, wine showcases, and beverage brands.',
        ],
        'customize-india-expo' => [
            'name' => 'Customize India Expo 2027',
            'alternateName' => 'Wedding Customization & Bespoke Gifting Expo 2027',
            'url' => url('/customize-india-expo'),
            'logo' => asset('images/customize-india-expo-logo.png'),
            'image' => 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1200&q=80',
            'description' => 'Customize India Expo 2027 (02–04 July 2027 at Yashobhoomi IICC, Dwarka, New Delhi), co-located with Wedding India Expo 2027 for bespoke wedding invitations, custom gift hampers, props, and personalization studios.',
        ],
        'wedding-gift-expo' => [
            'name' => 'Wedding Gift Expo 2027',
            'alternateName' => 'Luxury Wedding Gifting & Trousseau Expo 2027',
            'url' => url('/wedding-gift-expo'),
            'logo' => asset('images/wedding-gift-expo-logo.png'),
            'image' => 'https://images.unsplash.com/photo-1513201099705-a9746e1e201f?auto=format&fit=crop&w=1200&q=80',
            'description' => 'Wedding Gift Expo 2027 (02–04 July 2027 at Yashobhoomi IICC, Dwarka, New Delhi), co-located with Wedding India Expo 2027 for wedding hampers, silverware, favors, and luxury trousseau gifting.',
        ],
    ];

    $activeExpo = $expoSchemas[$board] ?? [
        'name' => 'Wedding India Expo 2027',
        'alternateName' => 'Destination Wedding India Expo',
        'url' => url('/'),
        'logo' => asset('images/wedding-india-expo-logo.png'),
        'image' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&q=80',
        'description' => 'Wedding India Expo 2027 (02–04 July 2027 at Yashobhoomi IICC, Dwarka, New Delhi), India’s premier international destination wedding, hospitality, and tourism exhibition.',
    ];

    $organizationLdJson = [
        '@@context' => 'https://schema.org',
        '@@type' => 'Organization',
        'name' => $activeExpo['name'],
        'alternateName' => $activeExpo['alternateName'],
        'url' => $activeExpo['url'],
        'logo' => $activeExpo['logo'],
        'description' => $activeExpo['description'],
        'email' => 'team@weddingindiaexpo.com',
        'telephone' => '+91-9991856776',
        'foundingLocation' => [
            '@@type' => 'Place',
            'name' => 'New Delhi, India',
        ],
        'address' => [
            '@@type' => 'PostalAddress',
            'addressLocality' => $venueCity,
            'addressRegion' => $venueRegion,
            'addressCountry' => $venueCountry,
        ],
        'contactPoint' => [
            [
                '@@type' => 'ContactPoint',
                'telephone' => '+91-9991856776',
                'email' => 'team@weddingindiaexpo.com',
                'contactType' => 'customer service',
                'areaServed' => ['IN', 'AE', 'TH', 'LK', 'GB', 'US'],
                'availableLanguage' => ['English', 'Hindi'],
            ],
        ],
        'sameAs' => [
            'https://www.youtube.com/@WeddingIndiaTV',
            'https://www.instagram.com/weddingindiaexpo',
            'https://www.linkedin.com/company/weddingindiaexpo',
        ],
    ];

    $eventLdJson = [
        '@@context' => 'https://schema.org',
        '@@type' => 'Event',
        'name' => $activeExpo['name'],
        'description' => $activeExpo['description'],
        'startDate' => $startDateIso,
        'endDate' => $endDateIso,
        'eventStatus' => 'https://schema.org/EventScheduled',
        'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
        'image' => [$activeExpo['image']],
        'location' => [
            '@@type' => 'Place',
            'name' => $venueName,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Sector 25, Dwarka',
                'addressLocality' => $venueCity,
                'addressRegion' => $venueRegion,
                'addressCountry' => $venueCountry,
            ],
        ],
        'organizer' => [
            '@@type' => 'Organization',
            'name' => 'The Exhibition Network',
            'url' => 'https://exhibition.org.in',
        ],
    ];
@endphp