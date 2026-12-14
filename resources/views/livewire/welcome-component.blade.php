<main>

    <x-topheader />

    <section class="relative overflow-hidden bg-white mb-[100px] lg:mb-[200px]">
        <div class="absolute inset-0 h-[300px]" style="clip-path: polygon(0 0, 100% 0, 100% 68%, 0 100%); background:linear-gradient(135deg, #1B06C0 0%, #2208EB 50%, #2A15F5 100%);"></div>

        <div class="relative z-10 max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-[88px] pt-50 sm:pt-14 lg:pt-16 text-center">
            <span class="text-white inline-block border border-[#D4AF37]/50 bg-black px-3.5 py-1 text-[10px] sm:text-xs font-white uppercase tracking-[0.2em] text-[#D4AF37]">
                The Inspiration That Drives Your Business
            </span>
            <h2 class="mt-3 text-2xl sm:text-3xl lg:text-4xl font-black tracking-tight text-white leading-tight max-w-3xl mx-auto">
                How India Is Becoming <br>
                The World’s #1 Destination For ₹100 Cr Weddings.
            </h2>
        </div>

        <!-- 4-Card Responsive Grid -->
        <div class="relative z-10 max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-[88px] mt-8 sm:mt-10 lg:mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-7">

            <!-- Card 1: Exhibit -->
            <a
                href="{{ route('exhibitor.service', ['board' => 'exhibit-with-us']) }}"
                class="group relative flex flex-col justify-between bg-black border-t-4 border-[#D4AF37] border-x border-b border-white/10 p-6 sm:p-7 lg:p-8 text-white shadow-xl transition-all duration-300 hover:-translate-y-1.5 hover:border-[#9E1B1B] hover:bg-[#121212] rounded-none">
                <div>
                    <div class="flex items-center justify-between">
                        <div class="relative flex h-14 w-14 items-center justify-center border border-[#D4AF37]/50 bg-gradient-to-br from-[#D4AF37]/20 via-[#9E1B1B]/15 to-transparent text-[#D4AF37] shadow-inner transition-all duration-300 group-hover:border-[#D4AF37] group-hover:bg-[#D4AF37] group-hover:text-[#0A0A0A]">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M4 21V8l8-5 8 5v13" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 21v-6h6v6M9 11h6" />
                            </svg>
                            <span class="absolute -bottom-1 -right-1 h-2.5 w-2.5 bg-[#9E1B1B] border border-[#D4AF37]"></span>
                        </div>
                        <span class="text-[10px] font-mono uppercase tracking-widest text-neutral-400">01 / BOOTH</span>
                    </div>

                    <h3 class="mt-6 text-lg sm:text-xl font-black leading-snug tracking-tight text-white group-hover:text-[#D4AF37] transition-colors">
                        I Want to Exhibit at Wedding India Expo 2027
                    </h3>
                    <p class="mt-2.5 text-xs sm:text-sm text-neutral-400 leading-relaxed">
                        Book 18–36 sqm turnkey or bare exhibition space and meet 500+ destination wedding buyers.
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between">
                    <span class="text-[11px] font-black uppercase tracking-wider text-[#D4AF37]">Book a Stand</span>
                    <span class="flex h-9 w-9 items-center justify-center bg-white text-[#0A0A0A] group-hover:bg-[#9E1B1B] group-hover:text-white transition-all duration-300 rounded-none">
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7" />
                        </svg>
                    </span>
                </div>
            </a>

            <!-- Card 2: What is Wedding India Expo 2027? -->
            <a
                href="{{ route('event.intro', ['board' => 'about']) }}"
                class="group relative flex flex-col justify-between bg-[#0A0A0A] border-t-4 border-[#9E1B1B] border-x border-b border-white/10 p-6 sm:p-7 lg:p-8 text-white shadow-xl transition-all duration-300 hover:-translate-y-1.5 hover:border-[#D4AF37] hover:bg-[#121212] rounded-none"
            >
                <div>
                    <div class="flex items-center justify-between">
                        <div class="relative flex h-14 w-14 items-center justify-center border border-[#D4AF37]/50 bg-gradient-to-br from-[#9E1B1B]/30 via-[#D4AF37]/10 to-transparent text-[#D4AF37] shadow-inner transition-all duration-300 group-hover:border-[#D4AF37] group-hover:bg-[#D4AF37] group-hover:text-[#0A0A0A]">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l2.6 5.4L20.5 9.3l-4.25 4.14 1 5.86L12 16.5l-5.25 2.8 1-5.86L3.5 9.3l5.9-.9L12 3z" />
                                <circle cx="12" cy="11.5" r="1.5" fill="currentColor" />
                            </svg>
                            <span class="absolute -bottom-1 -right-1 h-2.5 w-2.5 bg-[#D4AF37] border border-[#0A0A0A]"></span>
                        </div>
                        <span class="text-[10px] font-mono uppercase tracking-widest text-neutral-400">02 / OVERVIEW</span>
                    </div>

                    <h3 class="mt-6 text-lg sm:text-xl font-black leading-snug tracking-tight text-white group-hover:text-[#D4AF37] transition-colors">
                        What is Wedding India Expo 2027?
                    </h3>
                    <p class="mt-2.5 text-xs sm:text-sm text-neutral-400 leading-relaxed">
                        Explore 6 co-located pavilions covering couture, ₹100 Cr catering, gifting, cinema, bar &amp; venues.
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between">
                    <span class="text-[11px] font-black uppercase tracking-wider text-[#D4AF37]">Explore Show</span>
                    <span class="flex h-9 w-9 items-center justify-center bg-white text-[#0A0A0A] group-hover:bg-[#9E1B1B] group-hover:text-white transition-all duration-300 rounded-none">
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7" />
                        </svg>
                    </span>
                </div>
            </a>

            <!-- Card 3: Sponsor -->
            <a
                href="{{ route('exhibitor.service', ['board' => 'advertising-sponsorship']) }}"
                class="group relative flex flex-col justify-between bg-[#0A0A0A] border-t-4 border-[#D4AF37] border-x border-b border-white/10 p-6 sm:p-7 lg:p-8 text-white shadow-xl transition-all duration-300 hover:-translate-y-1.5 hover:border-[#9E1B1B] hover:bg-[#121212] rounded-none"
            >
                <div>
                    <div class="flex items-center justify-between">
                        <div class="relative flex h-14 w-14 items-center justify-center border border-[#D4AF37]/50 bg-gradient-to-br from-[#D4AF37]/20 via-[#9E1B1B]/15 to-transparent text-[#D4AF37] shadow-inner transition-all duration-300 group-hover:border-[#D4AF37] group-hover:bg-[#D4AF37] group-hover:text-[#0A0A0A]">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.5 7.5l1.5-1M20.5 18.5l1.5 1" />
                            </svg>
                            <span class="absolute -bottom-1 -right-1 h-2.5 w-2.5 bg-[#9E1B1B] border border-[#D4AF37]"></span>
                        </div>
                        <span class="text-[10px] font-mono uppercase tracking-widest text-neutral-400">03 / BRANDING</span>
                    </div>

                    <h3 class="mt-6 text-lg sm:text-xl font-black leading-snug tracking-tight text-white group-hover:text-[#D4AF37] transition-colors">
                        Sponsor Wedding India Expo 2027
                    </h3>
                    <p class="mt-2.5 text-xs sm:text-sm text-neutral-400 leading-relaxed">
                        Amplify visibility with Title Sponsorships, Wedding India TV podcasts, Awards &amp; VIP branding.
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between">
                    <span class="text-[11px] font-black uppercase tracking-wider text-[#D4AF37]">View Packages</span>
                    <span class="flex h-9 w-9 items-center justify-center bg-white text-[#0A0A0A] group-hover:bg-[#9E1B1B] group-hover:text-white transition-all duration-300 rounded-none">
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7" />
                        </svg>
                    </span>
                </div>
            </a>

            <!-- Card 4: Attend -->
            <a
                href="{{ route('visitor.details', ['board' => 'tickets-registration']) }}"
                class="group relative flex flex-col justify-between bg-[#0A0A0A] border-t-4 border-[#9E1B1B] border-x border-b border-white/10 p-6 sm:p-7 lg:p-8 text-white shadow-xl transition-all duration-300 hover:-translate-y-1.5 hover:border-[#D4AF37] hover:bg-[#121212] rounded-none"
            >
                <div>
                    <div class="flex items-center justify-between">
                        <div class="relative flex h-14 w-14 items-center justify-center border border-[#D4AF37]/50 bg-gradient-to-br from-[#9E1B1B]/30 via-[#D4AF37]/10 to-transparent text-[#D4AF37] shadow-inner transition-all duration-300 group-hover:border-[#D4AF37] group-hover:bg-[#D4AF37] group-hover:text-[#0A0A0A]">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7a2 2 0 012-2h12a2 2 0 012 2v2a2 2 0 100 4v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2a2 2 0 100-4V7z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8M9 11h6" />
                            </svg>
                            <span class="absolute -bottom-1 -right-1 h-2.5 w-2.5 bg-[#D4AF37] border border-[#0A0A0A]"></span>
                        </div>
                        <span class="text-[10px] font-mono uppercase tracking-widest text-neutral-400">04 / PASSES</span>
                    </div>

                    <h3 class="mt-6 text-lg sm:text-xl font-black leading-snug tracking-tight text-white group-hover:text-[#D4AF37] transition-colors">
                        Attend Wedding India Expo 2027
                    </h3>
                    <p class="mt-2.5 text-xs sm:text-sm text-neutral-400 leading-relaxed">
                        Register for Trade Passes, Hosted Buyer 1-on-1 meetings, and exclusive planner privileges.
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between">
                    <span class="text-[11px] font-black uppercase tracking-wider text-[#D4AF37]">Register Now</span>
                    <span class="flex h-9 w-9 items-center justify-center bg-white text-[#0A0A0A] group-hover:bg-[#9E1B1B] group-hover:text-white transition-all duration-300 rounded-none">
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7" />
                        </svg>
                    </span>
                </div>
            </a>

        </div>
    </section>

    <x-gastronomicleader />

    <section class="lg:px-[88px] px-6 max-w-[1440px] mx-auto lg:pt-[40px] lg:pb-[46px] py-10 relative theme-container overflow-hidden">
        <div class="mx-auto flex lg:flex-row flex-col items-start justify-center bg-white box-border gap-[20px]">
            <div class="lg:w-[298px]">
                <p class="text-black font-firaSansSemiBold text-[20px] font-semibold leading-[20px] mt-0">Theme of Wedding India Expo 2027</p>
                <h2 class="text-[#2208eb] font-montserratBold tracking-[-0.8px] xl:text-[48px] text-3xl font-bold leading-[110%] py-2 lg:py-4 m-0">
                    The Future of Weddings</h2>
                <p class="text-[#555] font-firaSansRegular text-[16px] leading-[24px] mt-2">Connecting destinations, luxury, creativity and global opportunities to shape the future of weddings.</p>
                <div class="my-[17px]"><a class="font-montserratRegular mt-10 underline text-[1rem]" href="/theme">Know more</a></div>
            </div>
            <div style="background:linear-gradient(135deg, #1B06C0 0%, #2208EB 50%, #2A15F5 100%)" class="lg:w-[23%] w-full min-h-[340px] relative flex flex-col items-start p-[34px] pb-[90px] max-[1282px]:p-[30px] max-[1282px]:pb-[90px] box-border ai-card">
                <p class="text-white font-montserratBold text-[20px] font-bold leading-[28px] mb-[10px] max-w-[180px]">Destination Weddings</p>
                <p class="text-white font-montserratRegular text-[13px] leading-[22px] mb-[16px] opacity-80">Discover India and the world's most sought-after wedding destinations, venues and experiences — bringing couples, planners and destinations together.</p>
                <div class="w-[48px] h-[48px] absolute bottom-[34px] left-[34px]"><svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="10" y="12" width="28" height="24" rx="6" stroke="white" stroke-width="2"></rect>
                        <rect x="17" y="20" width="4" height="5" rx="1.5" fill="white"></rect>
                        <rect x="27" y="20" width="4" height="5" rx="1.5" fill="white"></rect>
                        <path d="M19 29c1.5 2 9.5 2 11 0" stroke="white" stroke-width="1.8" stroke-linecap="round" fill="none"></path>
                        <line x1="24" y1="12" x2="24" y2="6" stroke="white" stroke-width="2" stroke-linecap="round"></line>
                        <circle cx="24" cy="5" r="2.5" fill="white"></circle>
                        <path d="M37 32l1.5 3.5L42 37l-3.5 1.5L37 42l-1.5-3.5L32 37l3.5-1.5L37 32z" fill="white"></path>
                    </svg></div>
            </div>
            
            <div style="background:linear-gradient(135deg, #1B06C0 0%, #2208EB 50%, #2A15F5 100%)" class="lg:w-[23%] w-full min-h-[340px] relative flex flex-col items-start p-[34px] pb-[90px] max-[1282px]:p-[30px] max-[1282px]:pb-[90px] box-border innovation-card">
                <p class="text-white font-montserratBold text-[20px] font-bold leading-[28px] mb-[10px] max-w-[180px]">Luxury & Experiences</p>
                <p class="text-white font-montserratRegular text-[13px] leading-[22px] mb-[16px] opacity-80">From hospitality and décor to fashion, jewellery and curated celebrations — discover the brands shaping extraordinary wedding experiences.</p>
                <div class="w-[48px] h-[48px] absolute bottom-[34px] left-[34px]"><svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="10" y="10" width="28" height="28" rx="4" stroke="white" stroke-width="1.8"></rect>
                        <circle cx="24" cy="24" r="8" stroke="white" stroke-width="1.8"></circle>
                        <rect x="20" y="20" width="8" height="8" rx="1.5" stroke="white" stroke-width="1.6"></rect>
                        <circle cx="24" cy="24" r="2" fill="white"></circle>
                        <line x1="24" y1="10" x2="24" y2="4" stroke="white" stroke-width="1.8" stroke-linecap="round"></line>
                        <circle cx="24" cy="3" r="2.5" fill="white"></circle>
                        <line x1="38" y1="24" x2="44" y2="24" stroke="white" stroke-width="1.8" stroke-linecap="round"></line>
                        <circle cx="45" cy="24" r="2.5" fill="white"></circle>
                        <line x1="24" y1="38" x2="24" y2="44" stroke="white" stroke-width="1.8" stroke-linecap="round"></line>
                        <circle cx="24" cy="45" r="2.5" fill="white"></circle>
                        <line x1="10" y1="24" x2="4" y2="24" stroke="white" stroke-width="1.8" stroke-linecap="round"></line>
                        <circle cx="3" cy="24" r="2.5" fill="white"></circle>
                    </svg></div>
            </div>
            <div style="background:linear-gradient(135deg, #1B06C0 0%, #2208EB 50%, #2A15F5 100%)" class="lg:w-[23%] w-full min-h-[340px] relative flex flex-col items-start p-[34px] pb-[90px] max-[1282px]:p-[30px] max-[1282px]:pb-[90px] box-border inclusion-card">
                <p class="text-white font-montserratBold text-[20px] font-bold leading-[28px] mb-[10px] max-w-[180px]">Global Wedding Economy</p>
                <p class="text-white font-montserratRegular text-[13px] leading-[22px] mb-[16px] opacity-80">Connecting wedding professionals, tourism boards, hospitality brands and global buyers to unlock new partnerships and business opportunities.</p>
                <div class="w-[48px] h-[48px] absolute bottom-[34px] left-[34px]"><svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="5" y="3" width="38" height="26" rx="3" stroke="white" stroke-width="2.2"></rect>
                        <line x1="9" y1="9" x2="18" y2="9" stroke="white" stroke-width="1.5" stroke-linecap="round"></line>
                        <line x1="9" y1="15" x2="22" y2="15" stroke="white" stroke-width="1.5" stroke-linecap="round"></line>
                        <line x1="9" y1="21" x2="22" y2="21" stroke="white" stroke-width="1.5" stroke-linecap="round"></line>
                        <circle cx="24" cy="21" r="2" stroke="white" stroke-width="1.3"></circle>
                        <line x1="26" y1="21" x2="35" y2="21" stroke="white" stroke-width="1.5" stroke-linecap="round"></line>
                        <circle cx="37" cy="21" r="1.5" fill="white"></circle>
                        <path d="M20 29l-2 6h12l-2-6" stroke="white" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" fill="none"></path>
                        <line x1="15" y1="35" x2="33" y2="35" stroke="white" stroke-width="2.2" stroke-linecap="round"></line>
                        <line x1="15" y1="35" x2="13" y2="38" stroke="white" stroke-width="1.8" stroke-linecap="round"></line>
                        <line x1="33" y1="35" x2="35" y2="38" stroke="white" stroke-width="1.8" stroke-linecap="round"></line>
                    </svg></div>
            </div>
        </div>
    </section>
    
    <x-areaa />

    <style>
        .hide-scrollbar {
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
            /* Chrome, Safari, Opera */
        }
    </style>

    <!-- statics -->
    <section class="relative w-full py-16 md:py-32 bg-[#1b11ec] border-t-[8px] border-[#ff4e00] overflow-hidden">
        <div class="relative z-10 max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 md:gap-x-12 md:gap-y-24">
                <div style="opacity: 1; transform: none;">
                    <div class="flex flex-col items-start text-left">
                        <div class="text-[24px] md:text-[32px] font-bold text-white mb-2 font-['expoSans'] leading-none">10,000+</div>
                        <div class="text-[14px] md:text-[18px] text-white font-medium font-['expoSans'] leading-tight opacity-90">Footfall</div>
                    </div>
                </div>
                <div style="opacity: 1; transform: none;">
                    <div class="flex flex-col items-start text-left">
                        <div class="text-[24px] md:text-[32px] font-bold text-white mb-2 font-['expoSans'] leading-none">40+</div>
                        <div class="text-[14px] md:text-[18px] text-white font-medium font-['expoSans'] leading-tight opacity-90">Participating National & International</div>
                    </div>
                </div>
                <div style="opacity: 1; transform: none;">
                    <div class="flex flex-col items-start text-left">
                        <div class="text-[24px] md:text-[32px] font-bold text-white mb-2 font-['expoSans'] leading-none">50+</div>
                        <div class="text-[14px] md:text-[18px] text-white font-medium font-['expoSans'] leading-tight opacity-90">Speakers</div>
                    </div>
                </div>
                <div style="opacity: 1; transform: none;">
                    <div class="flex flex-col items-start text-left">
                        <div class="text-[24px] md:text-[32px] font-bold text-white mb-2 font-['expoSans'] leading-none">300o+</div>
                        <div class="text-[14px] md:text-[18px] text-white font-medium font-['expoSans'] leading-tight opacity-90">Wedding Planner</div>
                    </div>
                </div>
                <div style="opacity: 1; transform: none;">
                    <div class="flex flex-col items-start text-left">
                        <div class="text-[24px] md:text-[32px] font-bold text-white mb-2 font-['expoSans'] leading-none">150+</div>
                        <div class="text-[14px] md:text-[18px] text-white font-medium font-['expoSans'] leading-tight opacity-90">Exhibitors</div>
                    </div>
                </div>
                <div style="opacity: 1; transform: none;">
                    <div class="flex flex-col items-start text-left">
                        <div class="text-[24px] md:text-[32px] font-bold text-white mb-2 font-['expoSans'] leading-none">20+</div>
                        <div class="text-[14px] md:text-[18px] text-white font-medium font-['expoSans'] leading-tight opacity-90">Sessions</div>
                    </div>
                </div>
                <div style="opacity: 1; transform: none;">
                    <div class="flex flex-col items-start text-left">
                        <div class="text-[24px] md:text-[32px] font-bold text-white mb-2 font-['expoSans'] leading-none">10+</div>
                        <div class="text-[14px] md:text-[18px] text-white font-medium font-['expoSans'] leading-tight opacity-90">Participating Countries</div>
                    </div>
                </div>
                <div style="opacity: 1; transform: none;">
                    <div class="flex flex-col items-start text-left">
                        <div class="text-[24px] md:text-[32px] font-bold text-white mb-2 font-['expoSans'] leading-none">50+</div>
                        <div class="text-[14px] md:text-[18px] text-white font-medium font-['expoSans'] leading-tight opacity-90">Venues Launches &amp; Showcases</div>
                    </div>
                </div>
                <div style="opacity: 1; transform: none;">
                    <div class="flex flex-col items-start text-left">
                        <div class="text-[24px] md:text-[32px] font-bold text-white mb-2 font-['expoSans'] leading-none">40+</div>
                        <div class="text-[14px] md:text-[18px] text-white font-medium font-['expoSans'] leading-tight opacity-90">Workshops, Masterclasses</div>
                    </div>
                </div>
                <div style="opacity: 1; transform: none;">
                    <div class="flex flex-col items-start text-left">
                        <div class="text-[24px] md:text-[32px] font-bold text-white mb-2 font-['expoSans'] leading-none">40+</div>
                        <div class="text-[14px] md:text-[18px] text-white font-medium font-['expoSans'] leading-tight opacity-90">Networking Sessions</div>
                    </div>
                </div>
                <div style="opacity: 1; transform: none;">
                    <div class="flex flex-col items-start text-left">
                        <div class="text-[24px] md:text-[32px] font-bold text-white mb-2 font-['expoSans'] leading-none">25+</div>
                        <div class="text-[14px] md:text-[18px] text-white font-medium font-['expoSans'] leading-tight opacity-90">Closed Room Sessions</div>
                    </div>
                </div>
                <div style="opacity: 1; transform: none;">
                    <div class="flex flex-col items-start text-left">
                        <div class="text-[24px] md:text-[32px] font-bold text-white mb-2 font-['expoSans'] leading-none">30+</div>
                        <div class="text-[14px] md:text-[18px] text-white font-medium font-['expoSans'] leading-tight opacity-90">Report Launches</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

     <!--speaker-->
    <div class="bg overflow-hidden">
        <div class="lg:py-[100px] lg:px-[88px] px-5 py-10 speakers-bg relative">
            <div class="max-w-[1440px] mx-auto my-0">
                <h2 class="lg:text-[2.5rem] text-2xl font-[700] font-montserratBold leading-[1.2] text-black m-0 mb-2">2027 Speakers</h2>
                <p class="text-[1.125rem] text-black leading-[150%] max-w-[591px] tracking-[-0.36px] m-0 font-firaSansRegular">Wedding India Expo 2027 brought together the most influential leaders, innovators, and brands shaping the future of the wedding industry.</p>
                <section class="max-w-[1440px] mx-auto my-0">
                    <div class="flex sm:flex-row flex-wrap mt-8 flex-col h-full gap-4 lg:gap-x-6 lg:gap-y-[54px]">

                        @php
                        $speakers = DB::table('speakers')->where('status','1')->get();
                        @endphp

                        @foreach($speakers as $speaker)
                        <div class="bg-white pb-0 box-border mobile:w-[calc(50%-10px)] lg:w-[calc(25%-18px)] w-full flex flex-col justify-between relative overflow-hidden parent-content transition-all duration-300 cursor-pointer group"
                            style="opacity: 1; transform: none">
                            <div class="absolute top-0 right-0 z-0 w-[160px] h-[140px] overflow-hidden pointer-events-none select-none">

                                <img alt="accent lines" class="absolute top-0 right-0 w-full h-full object-contain object-right-top transition-transform duration-500 ease-in-out group-hover:scale-110"
                                    src="https://www.globalfintechfest.com/images/speaker-bg04.webp" />

                            </div>

                            <div class="flex flex-col px-[34px] pt-[34px] z-10 relative">
                                <h2 class="m-0 text-black font-montserrat text-[22px] not-italic font-[900] leading-[1.1] max-w-[200px] w-full">
                                    <div class="whitespace-nowrap">{{$speaker -> name}}</div>

                                </h2>
                                <p class="text-[#1A1A1A] font-fira-sans text-[15px] not-italic font-[400] leading-[1.3] m-0 mt-4 max-w-[210px]">
                                    {{$speaker->designation}}
                                </p>
                            </div>

                            <div class="relative h-[18rem] -mx-[34px] overflow-hidden z-10">
                                <img alt="{{$speaker->designation}}" class="w-full h-full object-contain filter grayscale group-hover:grayscale-0 transition-all duration-500 ease-in-out transform group-hover:scale-105" src="https://weddingindiaexpo.com/uploads/speakers/a7drdYVFjJuan5arTh8WDQoOVeZUoaXJoEFG4psv.jpg" />
                            </div>
                        </div>
                        @endforeach

                    </div>
                </section>

            </div>
        </div>
    </div>

   

    <section class="bg-white py-12 md:py-20 px-4 md:px-6">
        <div class="max-w-7xl mx-auto overflow-hidden rounded-sm shadow-sm flex flex-col md:flex-row bg-[#F8F8F8]">
            <div class="w-full md:w-1/2 p-8 md:p-16 flex flex-col justify-center">
                <h2 class="text-[24px] md:text-[36px] font-bold text-black mb-6 md:mb-8 font-['expoSans'] leading-tight"><span class="heading-underline">Beyond the Expo:</span> <br class="hidden md:block">Shaping the Future of Destination Weddings</h2>
                <p class="text-[15px] md:text-[18px] text-black/80 text-justify font-normal font-['expoSans'] leading-relaxed">Wedding India Expo is not just a two-day exhibition — it is a platform designed to build long-term value for the destination wedding industry. As the industry evolves globally, the expo creates an ecosystem where venues, planners, designers, and service providers continue to connect, collaborate, and grow beyond the event itself. From international partnerships to new business opportunities, Wedding India Expo is where the future of luxury weddings begins.</p>
            </div>
            <div class="w-full md:w-1/2 relative min-h-[350px] md:min-h-full overflow-hidden bg-gray-200">wedding_india_platform.jpg
                <img alt="Wedding india Community" class="absolute inset-0 w-full h-full object-cover" src="{{ asset('public/wedding_india_platform.jpg') }}">
            </div>
        </div>
    </section>

    <section class="w-full px-10 flex flex-col md:flex-row min-h-[600px] overflow-hidden">
        <div class="w-full md:w-1/2 flex flex-col">
            <div class="flex-1 p-10 md:p-24 relative overflow-hidden flex flex-col justify-center min-h-[400px] md:min-h-[450px]" style="background: url(https://www.expo2020dubai.com/-/media/css-and-js/visitorportal/images/Logo-Pattern.svg;) center center / 150% no-repeat fixed, linear-gradient(135deg, rgb(249, 208, 52) 0%, rgb(245, 174, 43) 100%) 0% 0% / 100% 100% scroll;">
                <div class="relative z-10 max-w-lg p-5">
                    <h2 class="text-[32px] md:text-[48px] font-bold text-black mb-6 font-['expoSans'] leading-tight">Connect and Collaborate</h2>
                    <p class="text-[16px] md:text-[20px] text-black/95 font-['expoSans'] font-medium leading-relaxed">Bringing together wedding planners, global venues, designers, and luxury brands to create meaningful partnerships and business opportunities. </p>
                </div>
            </div>
            
            <div class="flex-1 relative group overflow-hidden min-h-[400px] md:min-h-[450px]">
                <img alt="Explore our Programme for People and Planet" class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105" src="{{ asset('public/national_flags_fluttering.mp4') }}">
                
                <video
    autoplay
    muted
    loop
    playsinline
    class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105"
>
    <source src="{{ asset('public/national_flags_fluttering.mp4') }}" type="video/mp4">
</video>
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/30 transition-colors duration-300"></div>
                <div class="absolute inset-0 flex flex-col items-center justify-center p-10 md:p-12 text-center text-white">
                    <div class="w-16 h-16 md:w-20 md:h-20 rounded-full border-2 border-white/50 flex items-center justify-center mb-6 md:mb-8 cursor-pointer hover:bg-white hover:text-black hover:border-white transition-all duration-300"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play ml-1 md:w-7 md:h-7">
                            <polygon points="6 3 20 12 6 21 6 3"></polygon>
                        </svg></div>
                    <h3 class="text-[24px] md:text-[32px] font-bold font-['expoSans'] leading-tight max-w-sm">Explore the World of Destination Weddings</h3>
                </div>
            </div>
        </div>
        
        <div class="w-full md:w-1/2 bg-[#191919] text-white p-20 md:p-24 flex flex-col justify-between min-h-[700px] md:min-h-[900px]">
           
            <div class="flex items-center gap-6 md:gap-8 mb-12 md:mb-16">
                <div class="flex gap-4">
                    <button class="border border-white/20 rounded-full p-2 md:p-3 hover:bg-white/10 hover:border-white/40 transition-all cursor-pointer"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left md:w-6 md:h-6">
                            <path d="m15 18-6-6 6-6"></path>
                        </svg></button><button class="border border-white/20 rounded-full p-2 md:p-3 hover:bg-white/10 hover:border-white/40 transition-all cursor-pointer"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right md:w-6 md:h-6">
                            <path d="m9 18 6-6-6-6"></path>
                        </svg></button></div><span class="text-[14px] md:text-[16px] font-medium tracking-[0.2em] text-white/70">01 / 03</span>
            </div>
            
            <div class="max-w-2xl mb-12 p-10 md:mb-20 animate-in fade-in slide-in-from-right-4 duration-500">
                <h2 class="text-[32px] md:text-[64px] font-bold mb-8 md:mb-10 font-['expoSans'] leading-[1.1]">Showcasing the Future of Luxury Weddings</h2>
                <p class="text-[17px] md:text-[22px] text-white/80 font-['expoSans'] leading-relaxed mb-8 md:mb-10 max-w-xl">Discover curated experiences, global wedding trends, and innovative concepts shaping the destination wedding industry.</p><a href="#" class="text-[16px] md:text-[20px] font-bold border-b-2 border-white/50 pb-1 hover:text-[#F9D034] hover:border-[#F9D034] transition-all inline-block uppercase tracking-wider">Explore Luxury Trends</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-auto">
                <div class="border border-white/15 p-10 rounded-sm hover:border-white/40 transition-all cursor-pointer group bg-white/5">
                    <h4 class="text-[22px] font-bold font-['expoSans'] leading-tight group-hover:text-[#F9D034] transition-colors">Bespoke Destination Experiences</h4>
                </div>
                <div class="border border-white/15 p-10 rounded-sm hover:border-white/40 transition-all cursor-pointer group bg-white/5">
                    <h4 class="text-[22px] font-bold font-['expoSans'] leading-tight group-hover:text-[#F9D034] transition-colors">Sustainable Luxury Ceremonies</h4>
                </div>
            </div>
            
        </div>
    </section>



    <section class="bg-white py-20 px-6">
        <div class="max-w-7xl mx-auto text-center">
            <h3 class="text-[14px] font-bold tracking-[0.2em] text-black mb-12 uppercase font-['expoSans']">Official Supporting
            Partners</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-x-12 gap-y-16 items-center place-items-center">
                
                <div class="w-full flex items-center justify-center group cursor-pointer">
                    <img alt="Accenture" class="max-h-40 w-auto grayscale opacity-60 group-hover:grayscale-0 group-hover:opacity-100 transition-all duration-500" 
                    src="public/logo_texprocil.svg">
                </div>
                
                <div class="w-full flex items-center justify-center group cursor-pointer">
                    <img alt="Accenture" class="max-h-40 w-auto grayscale opacity-60 group-hover:grayscale-0 group-hover:opacity-100 transition-all duration-500" 
                    src="public/logo_gtcci.svg">
                </div>
                
                
                
            </div>
            <div class="mt-16"><a class="text-[14px] font-bold border-b border-black/20 pb-1 hover:border-black transition-all font-['expoSans'] uppercase tracking-wider" href="{{ route('event.intro', ['board' => 'about']) }}">View all partners</a></div>
        </div>
    </section>

   

    <section class="bg-white py-20 px-6 border-t border-black/5">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-center gap-10 md:gap-20">
            <div class="w-48 md:w-64"><img alt="Wedding India Expo" class="w-full h-auto opacity-90" src="/logo.png"></div>
            <div class="max-w-xl text-center md:text-left">
                <p class="text-[14px] md:text-[18px] text-black/70 font-['expoSans'] leading-relaxed mb-6">The Wedding India Expo is the nation's most prestigious gathering of luxury wedding professionals, venue partners, and visionary designers. We host over 500+ premium exhibitors, creating a one-stop destination for couples to curate their dream wedding with unparalleled elegance and scale.</p><a class="text-[14px] font-bold border-b-2 border-black/20 pb-1 hover:border-black transition-all font-['expoSans'] uppercase tracking-widest inline-block" href="{{ route('event.intro', ['board' => 'about']) }}">Learn more about Expo</a>
            </div>
        </div>
    </section>

    <x-contact />

    <livewire:faq-component />

    <x-newsletter />

    <div class="relative z-10 p-8 sm:p-12 lg:pt-7 lg:px-16 lg:pb-14 bg-black">
        <x-advertisethought />
    </div>
    


    @php
    $faqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
    [
    '@type' => 'Question',
    'name' => 'What are the dates of Wedding India Expo 2027?',
    'acceptedAnswer' => [
    '@type' => 'Answer',
    'text' => 'Wedding India Expo 2027 will be held from 2–4 July 2027 at Yashobhoomi (IICC), Dwarka, New Delhi.'
    ]
    ],
    [
    '@type' => 'Question',
    'name' => 'Who should exhibit?',
    'acceptedAnswer' => [
    '@type' => 'Answer',
    'text' => 'Wedding planners, jewellery brands, bridal designers, decorators, photographers, caterers, destination venues and hospitality companies.'
    ]
    ]
    ]
    ];
    @endphp

    @push('schema')
        <script type="application/ld+json">
            {
                !!json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!
            }
        </script>

        <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "What is Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Wedding India Expo 2027 is India's premier international B2B and B2C destination wedding and wedding tourism exhibition, uniting wedding planners, caterers, luxury venues, tourism boards, and industry suppliers under one roof."
          }
        },
        {
          "@type": "Question",
          "name": "When will Wedding India Expo 2027 take place?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Wedding India Expo 2027 is scheduled for 2–4 July 2027 (Friday to Sunday)."
          }
        },
        {
          "@type": "Question",
          "name": "Where is the venue for Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The exhibition will be held at Yashobhoomi (India International Convention & Expo Centre – IICC), Sector 25, Dwarka, New Delhi, India."
          }
        },
        {
          "@type": "Question",
          "name": "Who organizes Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Wedding India Expo 2027 is organized by The Exhibition Network (exhibition.org.in), an Indian B2B trade show organizer and exhibition platform."
          }
        },
        {
          "@type": "Question",
          "name": "What is the central theme of Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The overarching theme is 'The Future of Weddings' with a strategic spotlight on 'How India Is Becoming The World’s #1 Destination For ₹100 Cr Weddings.'"
          }
        },
        {
          "@type": "Question",
          "name": "How large is the exhibition floor area at Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The show spans approximately 6,500 square meters of curated exhibition space across premium halls at Yashobhoomi (IICC), New Delhi."
          }
        },
        {
          "@type": "Question",
          "name": "How many exhibitors and visitors are expected at Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The expo expects 120+ domestic and international exhibitors alongside 10,000+ trade and luxury consumer visitors over the three-day showcase."
          }
        },
        {
          "@type": "Question",
          "name": "How many wedding planners are projected to attend Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Approximately 3,000 wedding planners, wedding designers, and event management founders from across India and overseas are projected to attend."
          }
        },
        {
          "@type": "Question",
          "name": "How many caterers and culinary leaders are expected at Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Around 2,000 luxury wedding caterers, culinary directors, hospitality F&B heads, and artisanal mithai brands are expected to participate."
          }
        },
        {
          "@type": "Question",
          "name": "How many countries are represented at Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Exhibitors, tourism boards, destination management companies (DMCs), and hosted buyers from 20+ countries are expected to participate."
          }
        },
        {
          "@type": "Question",
          "name": "Why should wedding planners attend Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Wedding planners gain direct access to 120+ vetted luxury venues, international tourism boards, bespoke decor fabricators, artisanal caterers, and hosted B2B matchmaking sessions in a single venue."
          }
        },
        {
          "@type": "Question",
          "name": "What exclusive privileges are offered to wedding planners at Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Registered wedding planners and designers qualify for dedicated Wedding Planner Privileges, VIP lounge access, pre-scheduled B2B buyer-seller meetings, and priority conference seating."
          }
        },
        {
          "@type": "Question",
          "name": "What is the Wedding Planner Founding Membership at Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The Founding Membership (₹35,000 tier) offers wedding planners and caterers exclusive executive branding, a dedicated podcast feature on Wedding India TV, a 2-year verified directory listing, and VIP expo privileges."
          }
        },
        {
          "@type": "Question",
          "name": "Can wedding planners nominate their agency for industry awards at the expo?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, planners can enter the Wedding India Expo 2027 Global Excellence & Innovation Awards (starting at ₹1,500 per nominee pass) to gain national recognition in front of luxury hospitality and media leaders."
          }
        },
        {
          "@type": "Question",
          "name": "How can destination wedding planners source new international venues at the expo?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Planners can meet official country pavilions, international hotel chains, palace properties, and overseas DMCs directly inside the Destination Wedding, Hotels & Hospitality Pavilion."
          }
        },
        {
          "@type": "Question",
          "name": "Are boutique wedding designers and floral stylists welcome at Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, boutique wedding designers, set fabricators, floral artists, and lighting specialists can both exhibit their installations and network with large-scale wedding planners."
          }
        },
        {
          "@type": "Question",
          "name": "How does Wedding India Expo 2027 support B2B matchmaking for wedding planners?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The organizer runs a structured Hosted Buyer & B2B Matchmaking Program that pre-schedules one-on-one meetings between qualified wedding planners and hospitality or service exhibitors."
          }
        },
        {
          "@type": "Question",
          "name": "Can wedding planners feature in the pre-expo magazine and digital media?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, participating planners and partners can be featured in the official Wedding India Expo Pre-Expo Magazine, Wedding Insider Talk, and Wedding India TV video interviews."
          }
        },
        {
          "@type": "Question",
          "name": "What kind of wedding budgets do buyers at Wedding India Expo 2027 handle?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Attending planners and families manage mid-to-ultra-luxury destination weddings ranging from ₹1 Cr boutique celebrations to ₹100 Cr+ multi-day royal and international weddings."
          }
        },
        {
          "@type": "Question",
          "name": "How do regional roadshows connect wedding planners ahead of July 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The Exhibition Network hosts pre-expo regional roadshows across key Indian wedding hubs to onboard top planners, caterers, and venues ahead of the main Yashobhoomi showcase."
          }
        },
        {
          "@type": "Question",
          "name": "What opportunities exist for caterers at Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Caterers can showcase signature wedding menus, live culinary stations, and luxury banquet capabilities directly to 3,000+ wedding planners, HNI families, and venue directors."
          }
        },
        {
          "@type": "Question",
          "name": "Is there a dedicated pavilion for wedding catering and sweets at Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, the co-located Sweets & Catering India Expo and the Wedding Cuisines, Catering, Sweets & Gifts Pavilion are specifically dedicated to culinary, mithai, and F&B brands."
          }
        },
        {
          "@type": "Question",
          "name": "What is the Dining & Catering Experience at Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The Dining & Catering Experience is a curated gastronomic showcase where premier wedding caterers present tasting menus, thematic food styling, and VIP hospitality dining."
          }
        },
        {
          "@type": "Question",
          "name": "Can artisanal mithai, dry fruit, and luxury wedding hamper brands exhibit?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, artisanal sweet makers, gourmet hamper curators, and customized wedding invitation box suppliers are core exhibitors in the Sweets & Catering India Expo and Wedding Gift Expo."
          }
        },
        {
          "@type": "Question",
          "name": "How does the Bartender India Expo co-located show benefit wedding caterers and beverage brands?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Bartender India Expo spotlights mixology teams, mobile luxury wedding bars, craft beverage brands, and Haldi/Mehendi bar concepts for high-volume wedding hospitality."
          }
        },
        {
          "@type": "Question",
          "name": "Can caterers book live tasting counters at Yashobhoomi?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, F&B exhibitors can opt for customized booth spaces designed for live culinary demonstrations, plated tastings, and beverage pairings subject to Yashobhoomi venue guidelines."
          }
        },
        {
          "@type": "Question",
          "name": "How can catering companies become Founding Partners at Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Leading catering houses can join as Founding Members or Official Culinary Partners to receive VIP buyer introductions, directory placement, and prominent branding across event collateral."
          }
        },
        {
          "@type": "Question",
          "name": "Do international destination venues partner with Indian wedding caterers at the expo?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, overseas hotels and resorts actively meet Indian specialty caterers at the expo to form cross-border culinary partnerships for Indian destination weddings abroad."
          }
        },
        {
          "@type": "Question",
          "name": "What kitchen equipment and F&B supply brands attend Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Commercial banquetware, luxury buffet display manufacturers, tableware brands, and hospitality equipment suppliers participate alongside catering service providers."
          }
        },
        {
          "@type": "Question",
          "name": "Are there awards specifically for wedding caterers and culinary innovation?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, the Global Excellence & Innovation Awards feature dedicated categories recognizing luxury wedding catering, thematic food presentation, and heritage mithai craftsmanship."
          }
        },
        {
          "@type": "Question",
          "name": "Which Indian destination wedding segments are highlighted at Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The expo showcases royal palaces, heritage forts, five-star luxury resorts, beachfront properties, mountain retreats, luxury farmhouses, and spiritual wedding destinations across India."
          }
        },
        {
          "@type": "Question",
          "name": "Which popular Indian destination wedding hubs are represented?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Key domestic hubs include Udaipur, Jaipur, Jodhpur, Jaisalmer, Goa, Kerala, Rishikesh, Mussoorie, Jim Corbett, Agra, Delhi NCR, Mumbai, and Hyderabad."
          }
        },
        {
          "@type": "Question",
          "name": "Are international destination wedding venues featured at Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, international resorts, convention bureaus, and tourism boards from destinations such as the UAE, Thailand, Oman, Bahrain, Vietnam, Indonesia, Turkey, Italy, and Switzerland are targeted participants."
          }
        },
        {
          "@type": "Question",
          "name": "How do state tourism boards and diplomatic councils participate in Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "State tourism boards, export promotion councils such as TEXPROCIL, and diplomatic trade bodies such as GTTCI collaborate as strategic and international partners to promote wedding tourism."
          }
        },
        {
          "@type": "Question",
          "name": "Why is India positioned as the world's #1 destination for ₹100 Cr weddings?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "India combines centuries-old royal palace architecture, world-class luxury hospitality, unmatched artisanal textiles and craftsmanship, large-scale culinary mastery, and modern convention infrastructure."
          }
        },
        {
          "@type": "Question",
          "name": "What co-located expos run alongside Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Co-located spotlights include Saree & Ethnic India Expo, Photography & Videography India Expo, Bartender India Expo, Sweets & Catering India Expo, Customize India Expo, and Wedding Gift Expo."
          }
        },
        {
          "@type": "Question",
          "name": "What is showcased at Saree & Ethnic India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Saree & Ethnic India Expo presents bridal couture, handloom Banarasi and Kanjeevaram weaves, groom sherwanis, and luxury textile houses for wedding trousseaus."
          }
        },
        {
          "@type": "Question",
          "name": "What is showcased at Photography & Videography India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "This pavilion brings together luxury wedding filmmakers, pre-wedding photographers, drone cinematography studios, album printers, and AI guest photo-sharing platforms."
          }
        },
        {
          "@type": "Question",
          "name": "What are the booth sizes and exhibitor rates for Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Standard booth options include 12 SQM Shell Scheme at ₹13,500/SQM, 21+ SQM Shell Scheme at ₹14,000/SQM, and 36+ SQM Bare Space at ₹12,500/SQM (plus 18% GST)."
          }
        },
        {
          "@type": "Question",
          "name": "Does The Exhibition Network provide custom stall design and fabrication?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, The Exhibition Network offers end-to-end 3D stall design, custom fabrication, fascia branding, and on-site execution for bare-space exhibitors at Yashobhoomi."
          }
        },
        {
          "@type": "Question",
          "name": "What sponsorship packages are available at Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Sponsorship tiers range from Title Sponsorship (₹50 Lakh) and Platinum/Gold Partnerships to Lanyard, VIP Lounge, Conference, and Thematic Bar sponsorships."
          }
        },
        {
          "@type": "Question",
          "name": "What is the Wedding India Conference & Wedding Insider Talk?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "It is a high-level knowledge forum featuring keynote panels with celebrity wedding planners, hoteliers, tourism officials, and luxury brand founders on wedding industry growth."
          }
        },
        {
          "@type": "Question",
          "name": "Can engaged couples and HNI families visit Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, Wedding India Expo 2027 welcomes both B2B trade buyers and B2C couples and families planning luxury destination weddings in India or overseas."
          }
        },
        {
          "@type": "Question",
          "name": "How can international visitors and buyers reach Yashobhoomi (IICC), New Delhi?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yashobhoomi in Sector 25, Dwarka is minutes from Indira Gandhi International Airport (DEL) and is directly connected via the Delhi Metro Airport Express Line (Yashobhoomi Dwarka Sector-25 station)."
          }
        },
        {
          "@type": "Question",
          "name": "What are the daily visiting hours for Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The exhibition is typically open from 10:00 AM to 7:00 PM across all three show days from 2–4 July 2027."
          }
        },
        {
          "@type": "Question",
          "name": "Does Wedding India Expo 2027 offer travel and hotel assistance for visiting buyers?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, the Visitor Services team assists domestic and international delegates with partner hotel rates near Dwarka and Aerocity, airport transfers, and visa invitation letters."
          }
        },
        {
          "@type": "Question",
          "name": "How can brands promote their products through bulk campaigns with the organizer?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Exhibitors can leverage The Exhibition Network's targeted bulk email, WhatsApp marketing campaigns, and verified wedding industry database outreach."
          }
        },
        {
          "@type": "Question",
          "name": "What is Customize India Expo & Wedding Gift Expo?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "These co-located pavilions showcase bespoke wedding favors, silver gifts, luxury trousseau trunks, personalized stationery, and guest room hampers."
          }
        },
        {
          "@type": "Question",
          "name": "How do I register as an exhibitor, speaker, or visitor for Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Professionals and visitors can register online, download the event brochure, or submit exhibitor and speaker inquiries directly at https://www.weddingindiaexpo.com/."
          }
        },
        {
          "@type": "Question",
          "name": "What is the official website for Wedding India Expo 2027?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The official portal for booth bookings, visitor passes, conference schedules, and award nominations is https://www.weddingindiaexpo.com/."
          }
        }
      ]
    }
    </script>
    @endpush

</main>