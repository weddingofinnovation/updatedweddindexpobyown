    <section class="relative h-[calc(100vh-140px)] w-full overflow-hidden bg-black">
        
        {{-- Background Image --}}
    <div class="absolute inset-0 z-0">
        <img
            src="{{ asset('public/bg.jpg') }}"
            alt="Luxury destination wedding venue"
            class="w-full h-full object-cover object-center"
        />
    </div>
    
        <div class="c-video-intro__overlay"></div>
        
        <div class="relative z-10 h-full max-w-7xl mx-auto px-6 flex flex-col justify-center">
            <div class="max-w-xl animate-in fade-in slide-in-from-left duration-1000">
                <h2 class="text-[16px] md:text-[22px] font-normal text-white mb-1 font-['expoSans'] opacity-90">5-7 March 2027 | Yashobhoomi, IICC, New Delhi</h2>
                <h1 class="text-[24px] md:text-[42px] font-bold text-white mb-10 font-['expoSans'] leading-tight">India’s First International Destination Wedding Exhibition</h1>
                <a href="#" class="inline-flex items-center gap-3 text-white text-[15px] md:text-[16px] font-bold hover:underline group pointer-events-auto">Where the World of Destination Weddings Meets India</a>
            </div>
            {{-- BUTTONS --}}
            <div class="flex flex-wrap items-center gap-3 mt-8">
    
                <a
                    href="{{route('WeddingIndiaAward.promo', ['board' => 'destination-showcase-presentations'])}}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center
                           min-h-[54px]
                           px-3 md:px-6
                           border border-white/50
                           text-white
                           hover:bg-white hover:text-gray-900
                           text-sm
                           font-montserratSemiBold
                           leading-none
                           whitespace-nowrap
                           transition-all duration-300"
                >
                    Global Wedding Awards
                </a>
    
                <a
                    href="https://register.globalfintechfest.com"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center
                           min-h-[54px]
                           px-6 md:px-8
                           bg-[#ED8B00]
                           <!-- hover:bg-[#CD4827] -->
                           hover:bg-white hover:text-gray-900
                           text-white
                           text-lg
                           font-montserratBold
                           leading-none
                           whitespace-nowrap
                           transition-all duration-300"
                >
                    I Want to Exhibit
                </a>
    
                
    
            </div>
                        
        </div>
        
        <div class="absolute bottom-8 left-6 md:bottom-12 md:left-6 z-10 flex flex-col items-start gap-4 animate-in fade-in slide-in-from-bottom duration-1000 delay-500">
            <div class="w-px h-10 md:h-12 bg-white/30 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-full bg-[--gold] animate-scroll-line"></div>
            </div><span class="text-white text-[10px] md:text-[12px] font-bold tracking-[0.2em] uppercase">Scroll</span>
        </div>
    </section>
