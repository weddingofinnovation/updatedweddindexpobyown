<main>    
    
    <div>
        @if($board == 'about')
           <x-whatis />
        @elseif($board == 'exhibitor_list')
            <div class="container">
               <div class="border-b py-4">
                 <div class="flex flex-col md:flex-row items-center">
                
                        <!-- Left -->
                        <div class="w-full md:w-1/3">
                            <a href="#" class="font-semibold text-lg hover:text-indigo-600">
                                2540
                            </a>
                            <p class="text-sm text-gray-500">India</p>
                        </div>
                
                        <!-- Center -->
                        <div class="w-full md:w-1/3 flex justify-center py-4 md:py-0">
                            <img src="" alt="Logo" class="h-16 object-contain">
                        </div>
                
                        <!-- Right -->
                        <div class="w-full md:w-1/3 text-left md:text-right">
                            <p class="text-sm text-gray-600">📍 Location</p>
                            <a href="#" class="text-sm text-indigo-600 hover:underline">
                                ⭐ Favorites
                            </a>
                        </div>
                
                    </div>
                </div>
                <div class="border-b py-4">
                 <div class="flex flex-col md:flex-row items-center">
                
                        <!-- Left -->
                        <div class="w-full md:w-1/3">
                            <a href="#" class="font-semibold text-lg hover:text-indigo-600">
                                2540
                            </a>
                            <p class="text-sm text-gray-500">India</p>
                        </div>
                
                        <!-- Center -->
                        <div class="w-full md:w-1/3 flex justify-center py-4 md:py-0">
                            <img src="" alt="Logo" class="h-16 object-contain">
                        </div>
                
                        <!-- Right -->
                        <div class="w-full md:w-1/3 text-left md:text-right">
                            <p class="text-sm text-gray-600">📍 Location</p>
                            <a href="#" class="text-sm text-indigo-600 hover:underline">
                                ⭐ Favorites
                            </a>
                        </div>
                
                    </div>
                </div>
            </div>
        @elseif($board == 'areas-sectors-of-interest')
            <section class="bg-[#f5f5f5] py-20">
                <div class="max-w-[1280px] mx-auto px-4">
    
                    <!-- Heading -->
                    <div class="text-center mb-10">
    
                        <h2 class="text-[18px] md:text-[58px]
                            leading-[1.1] font-black text-black mb-6">
    
                            India's Biggest Showcase of Destination Weddings, Luxury Celebrations & Wedding Innovations
    
                        </h2>
    
                        <p class="max-w-[1180px] mx-auto
                            text-[18px] leading-[1.7] text-gray-700">
    
                        <strong>Wedding India Expo 2027</strong> brings together the complete wedding ecosystem under one roof, creating India's most comprehensive platform for destination weddings, luxury hospitality, bridal fashion, wedding planning, tourism, décor, catering, entertainment, photography, gifting, honeymoon travel, and premium wedding services. From renowned wedding planners and luxury hotels to international tourism boards, bridal designers, jewellery brands, caterers, decorators, and innovative wedding solution providers, the expo showcases everything needed to create unforgettable celebrations. Visitors can discover the latest wedding trends, explore destination wedding venues, connect directly with industry experts, compare products and services, build valuable business partnerships, and experience the future of India's rapidly growing wedding industry—all under one roof at <strong>Yashobhoomi (IICC), New Delhi</strong>.
                        </p>
    
                    </div>
    
                    <!-- Main Grid -->
                    <div class="grid lg:grid-cols-[320px_1fr] gap-12 items-center">
    
                        <!-- Left Title -->
                        <div>
    
                            <h3 class="text-[42px] md:text-[56px]
                                font-black text-red-600 leading-[1.1]">
    
                                Segments
    
                            </h3>
    
                        </div>
    
                        <x-areaa />
                      
    
                    </div>
    
                </div>
            </section>
        @elseif($board == 'sponsors')
            <section class="py-16">
                    <h2 class="text-[40px] leading-[1.1] font-black text-black mb-8 text-center">Sponsor</h2>
                    
                    <!-- Description -->
                    <p class="text-[24px] text-gray-700 leading-relaxed max-w-[950px] mx-auto mb-6">
                        Wedding India Expo (WIE) is proud to recognise the support of our official sponsors, whose partnership plays a vital role in the continued success of the event. Their continued support enables us to deliver an impactful platform that connects, inspires, and advances the food and hospitality industry.
            
                    </p>
        

                    <div class="container">
                            <!-- Right Icons -->
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-10">
        
                                <!-- Item -->
                                <div class="text-center group">
        
                                    <div class="w-[120px] h-[120px] mx-auto
                                        bg-[#0077c8]
                                        clip-hexagon
                                        flex items-center justify-center
                                        transition-transform duration-300
                                        group-hover:scale-105">
        
                                        <img src="/images/icons/beverage.png"
                                            class="w-14"
                                            alt="Beverage">
        
                                    </div>
        
                                    <h4 class="mt-4 text-[18px]
                                        font-black uppercase text-[#000]">
        
                                        National International Destination
        
                                    </h4>
        
                                </div>
        
                                <!-- Item -->
                                <div class="text-center group">
        
                                    <div class="w-[120px] h-[120px] mx-auto
                                        bg-[#2f005f]
                                        clip-hexagon
                                        flex items-center justify-center
                                        transition-transform duration-300
                                        group-hover:scale-105">
        
                                        <img src="/images/icons/convenience-food.png"
                                            class="w-14"
                                            alt="Convenience Food">
        
                                    </div>
        
                                    <h4 class="mt-4 text-[18px]
                                        font-black uppercase text-[#2f005f]">
        
                                        Luxury Resorts & Hotels 
                                    </h4>
        
                                </div>
        
                                <!-- Item -->
                                <div class="text-center group">
        
                                    <div class="w-[120px] h-[120px] mx-auto
                                        bg-[#f39c12]
                                        clip-hexagon
                                        flex items-center justify-center
                                        transition-transform duration-300
                                        group-hover:scale-105">
        
                                        <img src="/images/icons/dairy.png"
                                            class="w-14"
                                            alt="Dairy">
        
                                    </div>
        
                                    <h4 class="mt-4 text-[18px]
                                        font-black uppercase text-[#f39c12]">
        
                                        Wedding Cuisine & Catering, Sweets
        
                                    </h4>
        
                                </div>
        
                                <!-- Item -->
                                <div class="text-center group">
        
                                    <div class="w-[120px] h-[120px] mx-auto
                                        bg-[#6c9e3f]
                                        clip-hexagon
                                        flex items-center justify-center
                                        transition-transform duration-300
                                        group-hover:scale-105">
        
                                        <img src="/images/icons/fine-food.png"
                                            class="w-14"
                                            alt="Fine Food">
        
                                    </div>
        
                                    <h4 class="mt-4 text-[18px]
                                        font-black uppercase text-[#6c9e3f]">
        
                                        Wedding Ethnic & Honeymoon
        
                                    </h4>
        
                                </div>
        
                                <!-- Item -->
                                <div class="text-center group">
        
                                    <div class="w-[120px] h-[120px] mx-auto
                                        bg-[#8bc53f]
                                        clip-hexagon
                                        flex items-center justify-center
                                        transition-transform duration-300
                                        group-hover:scale-105">
        
                                        <img src="/images/icons/fresh-produce.png"
                                            class="w-14"
                                            alt="Fresh Produce">
        
                                    </div>
        
                                    <h4 class="mt-4 text-[18px]
                                        font-black uppercase text-[#8bc53f]">
        
                                        Wedding Gifting & Service
        
                                    </h4>
        
                                </div>
        
                                <!-- Item -->
                                <div class="text-center group">
        
                                    <div class="w-[120px] h-[120px] mx-auto
                                        bg-[#007a33]
                                        clip-hexagon
                                        flex items-center justify-center
                                        transition-transform duration-300
                                        group-hover:scale-105">
        
                                        <img src="/images/icons/halal.png"
                                            class="w-14"
                                            alt="Halal">
        
                                    </div>
        
                                    <h4 class="mt-4 text-[18px]
                                        font-black uppercase text-[#007a33]">
        
                                        Wedding Decor & Hospitality
        
                                    </h4>
        
                                </div>
        
                                <!-- Item -->
                                <div class="text-center group">
        
                                    <div class="w-[120px] h-[120px] mx-auto
                                        bg-[#0077c8]
                                        clip-hexagon
                                        flex items-center justify-center
                                        transition-transform duration-300
                                        group-hover:scale-105">
        
                                        <img src="/images/icons/beverage.png"
                                            class="w-14"
                                            alt="Beverage">
        
                                    </div>
        
                                    <h4 class="mt-4 text-[18px]
                                        font-black uppercase text-[#0077c8]">
        
                                        National International Destination
        
                                    </h4>
        
                                </div>
        
                                <!-- Item -->
                                <div class="text-center group">
        
                                    <div class="w-[120px] h-[120px] mx-auto
                                        bg-[#2f005f]
                                        clip-hexagon
                                        flex items-center justify-center
                                        transition-transform duration-300
                                        group-hover:scale-105">
        
                                        <img src="/images/icons/convenience-food.png"
                                            class="w-14"
                                            alt="Convenience Food">
        
                                    </div>
        
                                    <h4 class="mt-4 text-[18px]
                                        font-black uppercase text-[#2f005f]">
        
                                        Luxury Resorts & Hotels 
                                    </h4>
        
                                </div>
        
                                <!-- Item -->
                                <div class="text-center group">
        
                                    <div class="w-[120px] h-[120px] mx-auto
                                        bg-[#f39c12]
                                        clip-hexagon
                                        flex items-center justify-center
                                        transition-transform duration-300
                                        group-hover:scale-105">
        
                                        <img src="/images/icons/dairy.png"
                                            class="w-14"
                                            alt="Dairy">
        
                                    </div>
        
                                    <h4 class="mt-4 text-[18px]
                                        font-black uppercase text-[#f39c12]">
        
                                        Wedding Cuisine & Catering, Sweets
        
                                    </h4>
        
                                </div>
        
                                <!-- Item -->
                                <div class="text-center group">
        
                                    <div class="w-[120px] h-[120px] mx-auto
                                        bg-[#6c9e3f]
                                        clip-hexagon
                                        flex items-center justify-center
                                        transition-transform duration-300
                                        group-hover:scale-105">
        
                                        <img src="/images/icons/fine-food.png"
                                            class="w-14"
                                            alt="Fine Food">
        
                                    </div>
        
                                    <h4 class="mt-4 text-[18px]
                                        font-black uppercase text-[#6c9e3f]">
        
                                        Wedding Ethnic & Honeymoon
        
                                    </h4>
        
                                </div>
        
                                <!-- Item -->
                                <div class="text-center group">
        
                                    <div class="w-[120px] h-[120px] mx-auto
                                        bg-[#8bc53f]
                                        clip-hexagon
                                        flex items-center justify-center
                                        transition-transform duration-300
                                        group-hover:scale-105">
        
                                        <img src="/images/icons/fresh-produce.png"
                                            class="w-14"
                                            alt="Fresh Produce">
        
                                    </div>
        
                                    <h4 class="mt-4 text-[18px]
                                        font-black uppercase text-[#8bc53f]">
        
                                        Wedding Gifting & Service
        
                                    </h4>
        
                                </div>
        
                                <!-- Item -->
                                <div class="text-center group">
        
                                    <div class="w-[120px] h-[120px] mx-auto
                                        bg-[#007a33]
                                        clip-hexagon
                                        flex items-center justify-center
                                        transition-transform duration-300
                                        group-hover:scale-105">
        
                                        <img src="/images/icons/halal.png"
                                            class="w-14"
                                            alt="Halal">
        
                                    </div>
        
                                    <h4 class="mt-4 text-[18px]
                                        font-black uppercase text-[#007a33]">
        
                                        Wedding Decor & Hospitality
        
                                    </h4>
        
                                </div>
        
                            </div>
                    </div>
            </section>
        @elseif($board == 'supporting_organisation')
            <section class="py-16">
            
                <!-- Description -->
                <p class="text-[24px] text-gray-700 leading-relaxed max-w-[950px] mx-auto mb-6">
                    Wedding India Expo (WIE) is proud to be supported by a network of esteemed industry associations and organisations. Their collaboration helps to strengthen industry ties and support the growth and development of the regional food and hospitality sectors. 
                </p>
    
                <h2 class="text-[40px] leading-[1.1] font-black text-black mb-8 text-center">
                    Supporting Organisations
                </h2>
    
            </section>
        @elseif($board == 'media_knowledge_partners')
            <section class="py-16">
            
                <!-- Description -->
                <p class="text-[24px] text-gray-700 leading-relaxed max-w-[950px] mx-auto mb-6">
                    Wedding India Expo (WIE) is proud to collaborate with a valued network of media and knowledge partners. Their support helps amplify industry conversations, strengthen the depth of thought leadership, and extend the reach of Wedding India Expo (WIE) across the global food and hospitality community. 
                </p>
    
                <h2 class="text-[40px] leading-[1.1] font-black text-black mb-8 text-center">
                    Media Partners
                </h2>
    
            </section>
        @elseif($board == 'faq')
           @livewire('faq-component')
        @elseif($board == 'contact')
            <x-contact />
        @elseif($board == 'wedding_india_tv')
            <section id="wedding-india-tv-page" class="w-full max-w-[1280px] mx-auto bg-[#111111] text-white border-t border-white/15">

                <!-- 1. Split-Horizon Hero Banner: Wedding India TV (YouTube Channel & Documentary Series) -->
                <div class="relative bg-[#111111] border-b border-white/15 overflow-hidden">
                    <!-- Top White Horizon Band -->
                    <div class="hidden lg:block absolute top-0 inset-x-0 h-[112px] bg-white z-0"></div>

                    <!-- Subtle Warm Amber-Orange Radial Glow -->
                    <div class="absolute top-24 right-10 w-[540px] h-[360px] rounded-full bg-gradient-to-tr from-[#FF5500]/25 via-amber-500/10 to-transparent blur-[120px] pointer-events-none z-0"></div>

                    <div class="relative z-10 p-8 sm:p-12 lg:pt-7 lg:px-16 lg:pb-14">
                        <!-- Top Broadcast & Expo Strip -->
                        <div class="flex flex-wrap items-center justify-between gap-4 mb-8 lg:mb-12">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="bg-[#FF5500] text-white text-[11px] font-semibold tracking-widest uppercase px-5 py-2 rounded-full shadow-md">
                                    WEDDING INDIA TV • OFFICIAL YOUTUBE CHANNEL
                                </span>
                                <span class="bg-[#161616] lg:bg-neutral-100 text-white lg:text-[#0A0A0A] border border-white/15 lg:border-black/15 text-[10px] font-bold tracking-widest uppercase px-3.5 py-2 rounded-full">
                                    ● ORIGINAL B2B DOCUMENTARY & PODCAST SERIES
                                </span>
                            </div>
                            <span class="text-xs font-semibold uppercase tracking-widest text-neutral-400 lg:text-[#0A0A0A]">
                                2–4 JULY 2027 • YASHOBHOOMI (IICC), NEW DELHI
                            </span>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                            <div class="lg:col-span-8">
                                <h1 class="text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.04]">
                                    <span class="block text-white lg:text-[#0A0A0A]">How India Is Becoming</span>
                                    <span class="block text-white mt-1">The World’s #1 Destination For ₹100 Cr Weddings.</span>
                                </h1>
                                <p class="text-sm sm:text-base text-neutral-300 mt-6 max-w-2xl leading-relaxed">
                                    From heritage palace buyouts in Rajasthan and Himalayan riverfront resorts to multi-cuisine artisanal catering and bespoke bridal couture—inside the B2B ecosystem powering <strong class="text-white">Wedding India Expo 2027</strong> at <strong class="text-white">Yashobhoomi, New Delhi</strong>.
                                </p>
                            </div>

                            <!-- High-Contrast YouTube Channel & Feature Card -->
                            <div class="lg:col-span-4 bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] overflow-hidden">
                                <div class="relative h-40 overflow-hidden bg-neutral-900">
                                    <img
                                        src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=900&q=80"
                                        alt="Royal Palace Destination Wedding In India"
                                        class="w-full h-full object-cover object-center"
                                    />
                                    <div class="absolute inset-0 bg-black/35 flex items-center justify-center">
                                        <span class="w-12 h-12 rounded-full bg-[#FF5500] text-white flex items-center justify-center shadow-lg">
                                            <svg class="w-5 h-5 ml-0.5" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M8 5v14l11-7z"/>
                                            </svg>
                                        </span>
                                    </div>
                                    <span class="absolute bottom-3 left-3 bg-[#111111]/90 text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">
                                        WATCH ON YOUTUBE • 4K EPISODES
                                    </span>
                                </div>

                                <div class="p-6 sm:p-7">
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">
                                        SUBSCRIBE & FEATURE YOUR BRAND
                                    </span>
                                    <h2 class="text-xl font-bold tracking-tight mt-1">
                                        Wedding India TV Network
                                    </h2>
                                    <p class="text-xs text-neutral-600 mt-2 leading-relaxed">
                                        Executive interviews, venue walkthroughs, ₹100 Cr culinary breakdowns, and Smart Business Talk Shows leading up to Yashobhoomi 2027.
                                    </p>
                                    <div class="mt-5 space-y-2.5">
                                        <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer" class="group flex items-center justify-between w-full bg-[#111111] hover:bg-[#FF5500] text-white px-5 py-3 transition-colors duration-300">
                                            <span class="text-xs font-bold uppercase tracking-wider">Watch & Subscribe On YouTube</span>
                                            <span class="text-[#FF5500] group-hover:text-white font-bold">↗</span>
                                        </a>
                                        <a href="#wedding-tv-feature-form" class="group flex items-center justify-between w-full border border-black/20 hover:border-[#FF5500] text-[#0A0A0A] px-5 py-3 transition-colors duration-300">
                                            <span class="text-xs font-bold uppercase tracking-wider">Book Podcast / TV Episode</span>
                                            <span class="text-[#FF5500] font-bold">→</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Featured Flagship Video Player Showcase -->
                <div class="p-8 sm:p-12 lg:p-16 border-b border-white/15 bg-[#141414]">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <!-- Left 7 Columns: Widescreen Feature Frame -->
                        <div class="lg:col-span-7">
                            <div class="relative aspect-video bg-black border border-white/15 overflow-hidden group">
                                <img
                                    src="https://images.unsplash.com/photo-1583391733956-6c78276477e2?auto=format&fit=crop&w=1200&q=80"
                                    alt="Inside India's ₹100 Cr Destination Wedding Ecosystem"
                                    class="w-full h-full object-cover opacity-85 group-hover:scale-105 transition-transform duration-500"
                                />
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>

                                <!-- Top Live/Series Pill -->
                                <div class="absolute top-4 left-4 right-4 flex items-center justify-between">
                                    <span class="px-3.5 py-1 rounded-full bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-widest">
                                        FEATURE FILM • EPISODE 01
                                    </span>
                                    <span class="px-3 py-1 bg-black/80 text-neutral-300 text-[10px] font-mono uppercase">
                                        18:42 MIN • HINDI & ENGLISH
                                    </span>
                                </div>

                                <!-- Center Play Trigger -->
                                <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer" aria-label="Play Feature Episode on YouTube" class="absolute inset-0 flex items-center justify-center">
                                    <span class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-[#FF5500] hover:bg-white text-white hover:text-[#0A0A0A] flex items-center justify-center shadow-2xl transition-colors duration-300">
                                        <svg class="w-7 h-7 ml-1" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                    </span>
                                </a>

                                <!-- Bottom Overlay Caption -->
                                <div class="absolute bottom-4 left-5 right-5">
                                    <p class="text-xs font-mono text-[#FF5500] uppercase tracking-wider">WEDDING INDIA TV SPECIAL REPORT</p>
                                    <h2 class="text-lg sm:text-2xl font-semibold text-white mt-0.5">
                                        Inside The ₹100 Cr Wedding Economy: Venues, Couture, Culinary & Production
                                    </h2>
                                </div>
                            </div>
                        </div>

                        <!-- Right 5 Columns: Editorial Breakdown -->
                        <div class="lg:col-span-5 space-y-5">
                            <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">
                                THE B2B STORY BEHIND THE SPECTACLE
                            </span>
                            <h3 class="text-2xl sm:text-3xl font-medium tracking-tight leading-snug">
                                Why Global Families & Planners Are Choosing India Over Europe & The Middle East
                            </h3>
                            <p class="text-sm text-neutral-300 leading-relaxed">
                                On <strong class="text-white">Wedding India TV</strong>, we go behind the scenes with India’s top destination wedding planners, palace hoteliers, master chefs, and bridal couturiers to decode how multi-day luxury celebrations are engineered at scale.
                            </p>

                            <div class="grid grid-cols-2 gap-4 pt-2 border-t border-white/10">
                                <div>
                                    <p class="text-2xl font-bold text-[#FF5500]">20+ Countries</p>
                                    <p class="text-xs text-neutral-400 uppercase tracking-wider mt-0.5">Global Buyer & NRI Reach</p>
                                </div>
                                <div>
                                    <p class="text-2xl font-bold text-white">3,000+ Planners</p>
                                    <p class="text-xs text-neutral-400 uppercase tracking-wider mt-0.5">& 2,000+ Caterers Connected</p>
                                </div>
                            </div>

                            <div class="pt-2">
                                <a href="#wedding-tv-feature-form" class="inline-flex items-center gap-3 bg-white text-[#0A0A0A] hover:bg-[#FF5500] hover:text-white px-6 py-3.5 text-xs font-bold uppercase tracking-wider transition-colors duration-300">
                                    <span>Pitch Your Brand Story For Episode 02 →</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Four Pillars Powering India's ₹100 Cr Wedding Ecosystem (Series Playlist) -->
                <div class="p-8 sm:p-12 lg:p-16 border-b border-white/15">
                    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">YouTube Channel Playlists</span>
                            <h2 class="text-2xl sm:text-4xl font-medium tracking-tight mt-1">Four Pillars Of India’s ₹100 Cr Weddings</h2>
                        </div>
                        <span class="text-xs uppercase tracking-widest text-neutral-400">Filmed Across India & Yashobhoomi 2027</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                        <!-- Episode / Pillar 1: Heritage Palaces & Himalayan Resorts -->
                        <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                            <div>
                                <div class="relative h-44 overflow-hidden">
                                    <img
                                        src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=800&q=80"
                                        alt="Heritage Palace Buyouts in Rajasthan & Himalayan Resorts"
                                        class="w-full h-full object-cover"
                                    />
                                    <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">
                                        SERIES 01 • VENUES
                                    </span>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold leading-snug">Rajasthan Palaces & Himalayan Riverfront Resorts</h3>
                                    <p class="text-xs sm:text-sm text-neutral-400 mt-3 leading-relaxed">
                                        Exclusive property walkthroughs covering full-palace buyouts, chartered guest logistics, spiritual temple circuits, and luxury resort hospitality.
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10 flex items-center justify-between">
                                <span class="text-[11px] font-mono text-neutral-400">VENUE SPOTLIGHT</span>
                                <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer" class="text-xs font-bold uppercase tracking-wider text-white hover:text-[#FF5500] transition">Watch ↗</a>
                            </div>
                        </div>

                        <!-- Episode / Pillar 2: Multi-Cuisine Artisanal Catering -->
                        <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                            <div>
                                <div class="relative h-44 overflow-hidden">
                                    <img
                                        src="https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=800&q=80"
                                        alt="Multi-Cuisine Artisanal Wedding Catering & Craft Mixology"
                                        class="w-full h-full object-cover"
                                    />
                                    <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">
                                        SERIES 02 • CULINARY
                                    </span>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold leading-snug">Multi-Cuisine Artisanal Catering & Craft Bars</h3>
                                    <p class="text-xs sm:text-sm text-neutral-400 mt-3 leading-relaxed">
                                        Inside 500-chef royal kitchens, Michelin-inspired tasting menus, heritage mithai artistry, and molecular mixology experiences.
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10 flex items-center justify-between">
                                <span class="text-[11px] font-mono text-neutral-400">₹100 CR FOOD LAB</span>
                                <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer" class="text-xs font-bold uppercase tracking-wider text-white hover:text-[#FF5500] transition">Watch ↗</a>
                            </div>
                        </div>

                        <!-- Episode / Pillar 3: Bespoke Bridal Couture & Handlooms -->
                        <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                            <div>
                                <div class="relative h-44 overflow-hidden">
                                    <img
                                        src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=800&q=80"
                                        alt="Bespoke Bridal Couture & Handwoven Silk Sarees"
                                        class="w-full h-full object-cover"
                                    />
                                    <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">
                                        SERIES 03 • COUTURE
                                    </span>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold leading-snug">Bespoke Bridal Couture & Heritage Handlooms</h3>
                                    <p class="text-xs sm:text-sm text-neutral-400 mt-3 leading-relaxed">
                                        From Banarasi and Kanchipuram master weavers to custom zardozi ateliers and NRI bridal trousseau styling featured at Saree & Ethnic India Expo.
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10 flex items-center justify-between">
                                <span class="text-[11px] font-mono text-neutral-400">COUTURE & SAREE</span>
                                <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer" class="text-xs font-bold uppercase tracking-wider text-white hover:text-[#FF5500] transition">Watch ↗</a>
                            </div>
                        </div>

                        <!-- Episode / Pillar 4: B2B Ecosystem at Yashobhoomi -->
                        <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                            <div>
                                <div class="relative h-44 overflow-hidden">
                                    <img
                                        src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=800&q=80"
                                        alt="Wedding India Expo 2027 B2B Ecosystem at Yashobhoomi"
                                        class="w-full h-full object-cover"
                                    />
                                    <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">
                                        SERIES 04 • B2B EXPO
                                    </span>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold leading-snug">Smart Business Talk Show & Yashobhoomi 2027</h3>
                                    <p class="text-xs sm:text-sm text-neutral-400 mt-3 leading-relaxed">
                                        Founder podcasts, GTTC India diplomatic dialogues, and B2B matchmaking insights powering Wedding India Expo 2027 (2–4 July, New Delhi).
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10 flex items-center justify-between">
                                <span class="text-[11px] font-mono text-neutral-400">FOUNDER PODCAST</span>
                                <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer" class="text-xs font-bold uppercase tracking-wider text-white hover:text-[#FF5500] transition">Watch ↗</a>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- 4. Get Featured On Wedding India TV (Podcast, Brand Documentary & Expo Collaborations) -->
                <div id="wedding-tv-feature-form" class="p-8 sm:p-12 lg:p-16">
                    <div class="max-w-5xl mx-auto bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] p-8 sm:p-12">
                        <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-black/10">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">WEDDING INDIA TV • CREATOR & BRAND STUDIO</span>
                                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1">
                                    Feature Your Brand On Wedding India TV & Expo 2027
                                </h2>
                                <p class="text-xs sm:text-sm text-neutral-600 mt-1">
                                    Book a YouTube founder podcast, venue documentary, or exhibitor showcase for Wedding India Expo 2027 (2–4 July, Yashobhoomi, New Delhi).
                                </p>
                            </div>
                            <span class="bg-[#111111] text-white text-xs font-bold px-4 py-2 rounded-full">
                                Help Center: 999-185-6776
                            </span>
                        </div>

                        <form method="POST" action="#" class="mt-8 space-y-6">
                            @csrf
                            <input type="hidden" name="source_page" value="wedding-india-tv" />

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Your Full Name *</label>
                                    <input type="text" name="name" placeholder="Enter your full name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Brand / Hotel / Studio Name *</label>
                                    <input type="text" name="company" placeholder="Your organization name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Phone / WhatsApp *</label>
                                    <input type="tel" name="phone" placeholder="+91 999-185-6776" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Business Email *</label>
                                    <input type="email" name="email" placeholder="you@brand.com" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Industry Segment *</label>
                                    <select name="category" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                        <option value="Heritage Palaces, Resorts & Destination Venues">Heritage Palaces, Resorts & Destination Venues</option>
                                        <option value="Destination Wedding Planner & Designer">Destination Wedding Planner & Designer</option>
                                        <option value="Royal Wedding Caterer & Craft Mixology">Royal Wedding Caterer & Craft Mixology</option>
                                        <option value="Bridal Couture, Sarees & Heritage Jewelry">Bridal Couture, Sarees & Heritage Jewelry</option>
                                        <option value="Luxury Decor, Production & Photography">Luxury Decor, Production & Photography</option>
                                        <option value="Tourism Board / International Association">Tourism Board / International Association</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">How Would You Like To Collaborate? *</label>
                                    <select name="collaboration_type" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                        <option value="Smart Business Talk Show / Podcast Episode">Smart Business Talk Show / Podcast Episode</option>
                                        <option value="Venue / Property Documentary Feature">Venue / Property Documentary Feature</option>
                                        <option value="Exhibitor Stall + YouTube Video Package">Exhibitor Stall + YouTube Video Package</option>
                                        <option value="Founding Partner (36 sqm + Media Suite)">Founding Partner (36 sqm + Media Suite)</option>
                                        <option value="Visitor / Planner Pass For Yashobhoomi 2027">Visitor / Planner Pass For Yashobhoomi 2027</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">
                                    Story Pitch, City Or Episode Topic
                                </label>
                                <textarea rows="3" name="notes" placeholder="Tell us about your venue, signature ₹100 Cr wedding project, or the story you want to share with our YouTube & B2B audience..." class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]"></textarea>
                            </div>

                            <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-black/10">
                                <span class="text-xs text-neutral-600">
                                    Wedding India Expo 2027 • 2–4 July 2027 • Yashobhoomi (IICC), Dwarka, New Delhi • team@weddingindiaexpo.com
                                </span>
                                <button type="submit" class="inline-flex items-center justify-center gap-3 bg-[#111111] hover:bg-[#FF5500] text-white px-8 py-4 text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer">
                                    <span>Submit Wedding India TV Request →</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </section>
        @elseif($board == 'wedding_insider_talk')
            <section id="wedding-insider-talk-page" class="w-full max-w-[1280px] mx-auto bg-[#111111] text-white border-t border-white/15">

                <!-- 1. Split-Horizon Hero Banner: Wedding Insider Talk (Podcast, Executive Roundtables & Industry Panels) -->
                <div class="relative bg-[#111111] border-b border-white/15 overflow-hidden">
                    <!-- Top White Horizon Band -->
                    <div class="hidden lg:block absolute top-0 inset-x-0 h-[112px] bg-white z-0"></div>

                    <!-- Subtle Warm Amber-Orange Radial Glow -->
                    <div class="absolute top-24 right-10 w-[540px] h-[360px] rounded-full bg-gradient-to-tr from-[#FF5500]/25 via-amber-500/10 to-transparent blur-[120px] pointer-events-none z-0"></div>

                    <div class="relative z-10 p-8 sm:p-12 lg:pt-7 lg:px-16 lg:pb-14">
                        <!-- Top Broadcast & Expo Strip -->
                        <div class="flex flex-wrap items-center justify-between gap-4 mb-8 lg:mb-12">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="bg-[#FF5500] text-white text-[11px] font-semibold tracking-widest uppercase px-5 py-2 rounded-full shadow-md">
                                    WEDDING INSIDER TALK • B2B PODCAST & EXECUTIVE DIALOGUES
                                </span>
                                <span class="bg-[#161616] lg:bg-neutral-100 text-white lg:text-[#0A0A0A] border border-white/15 lg:border-black/15 text-[10px] font-bold tracking-widest uppercase px-3.5 py-2 rounded-full">
                                    ● POWERED BY WEDDING INDIA TV & EXPO 2027
                                </span>
                            </div>
                            <span class="text-xs font-semibold uppercase tracking-widest text-neutral-400 lg:text-[#0A0A0A]">
                                2–4 JULY 2027 • YASHOBHOOMI (IICC), NEW DELHI
                            </span>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                            <div class="lg:col-span-8">
                                <h1 class="text-4xl sm:text-6xl font-medium tracking-[-0.035em] leading-[1.04]">
                                    <span class="block text-white lg:text-[#0A0A0A]">Wedding Insider</span>
                                    <span class="block text-white mt-1">Talk & Founder Podcast.</span>
                                </h1>
                                <p class="text-sm sm:text-base text-neutral-300 mt-6 max-w-2xl leading-relaxed">
                                    Unfiltered B2B conversations with India’s top <strong class="text-white">Destination Wedding Planners, Palace Hoteliers, Royal Caterers, Bridal Couturiers, and Tourism Board Leaders</strong>—decoding the deals, budgets, and strategies behind ₹100 Cr weddings leading up to <strong class="text-white">Wedding India Expo 2027</strong> at <strong class="text-white">Yashobhoomi, Dwarka, New Delhi</strong>.
                                </p>
                            </div>

                            <!-- High-Contrast Podcast Guest & Speaker Card -->
                            <div class="lg:col-span-4 bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] overflow-hidden">
                                <div class="relative h-40 overflow-hidden bg-neutral-900">
                                    <img
                                        src="https://images.unsplash.com/photo-1590602847861-f357a9332bbc?auto=format&fit=crop&w=900&q=80"
                                        alt="Wedding Insider Talk Studio Podcast Microphone"
                                        class="w-full h-full object-cover object-center"
                                    />
                                    <div class="absolute inset-0 bg-black/35 flex items-center justify-center">
                                        <span class="w-12 h-12 rounded-full bg-[#FF5500] text-white flex items-center justify-center shadow-lg">
                                            <svg class="w-5 h-5 ml-0.5" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M8 5v14l11-7z"/>
                                            </svg>
                                        </span>
                                    </div>
                                    <span class="absolute bottom-3 left-3 bg-[#111111]/90 text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full">
                                        STUDIO + LIVE STAGE SESSIONS
                                    </span>
                                </div>

                                <div class="p-6 sm:p-7">
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF5500]">
                                        JOIN AS PODCAST GUEST OR PANELIST
                                    </span>
                                    <h2 class="text-xl font-bold tracking-tight mt-1">
                                        Share Your Industry Playbook
                                    </h2>
                                    <p class="text-xs text-neutral-600 mt-2 leading-relaxed">
                                        Featured across <strong class="text-[#0A0A0A]">Wedding India TV (YouTube)</strong>, <strong class="text-[#0A0A0A]">Wedding India Magazine</strong>, and live conference stages at Yashobhoomi 2027.
                                    </p>
                                    <div class="mt-5 space-y-2.5">
                                        <a href="#insider-talk-apply-form" class="group flex items-center justify-between w-full bg-[#111111] hover:bg-[#FF5500] text-white px-5 py-3 transition-colors duration-300">
                                            <span class="text-xs font-bold uppercase tracking-wider">Apply For Podcast / Talk Show</span>
                                            <span class="text-[#FF5500] group-hover:text-white font-bold">→</span>
                                        </a>
                                        <a href="#insider-episodes-grid" class="group flex items-center justify-between w-full border border-black/20 hover:border-[#FF5500] text-[#0A0A0A] px-5 py-3 transition-colors duration-300">
                                            <span class="text-xs font-bold uppercase tracking-wider">Explore Talk Formats & Topics</span>
                                            <span class="text-[#FF5500] font-bold">↓</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Featured Roundtable Spotlight -->
                <div class="p-8 sm:p-12 lg:p-16 border-b border-white/15 bg-[#141414]">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <!-- Left 7 Columns: Widescreen Studio Preview -->
                        <div class="lg:col-span-7">
                            <div class="relative aspect-video bg-black border border-white/15 overflow-hidden group">
                                <img
                                    src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1200&q=80"
                                    alt="Wedding Insider Talk Executive Roundtable"
                                    class="w-full h-full object-cover opacity-85 group-hover:scale-105 transition-transform duration-500"
                                />
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>

                                <div class="absolute top-4 left-4 right-4 flex items-center justify-between">
                                    <span class="px-3.5 py-1 rounded-full bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-widest">
                                        SEASON 01 • INSIDER ROUNDTABLE
                                    </span>
                                    <span class="px-3 py-1 bg-black/80 text-neutral-300 text-[10px] font-mono uppercase">
                                        4K MULTI-CAM • B2B SERIES
                                    </span>
                                </div>

                                <a href="#insider-talk-apply-form" aria-label="Book Your Seat on Wedding Insider Talk" class="absolute inset-0 flex items-center justify-center">
                                    <span class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-[#FF5500] hover:bg-white text-white hover:text-[#0A0A0A] flex items-center justify-center shadow-2xl transition-colors duration-300">
                                        <svg class="w-7 h-7 ml-1" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                    </span>
                                </a>

                                <div class="absolute bottom-4 left-5 right-5">
                                    <p class="text-xs font-mono text-[#FF5500] uppercase tracking-wider">THE BUSINESS OF DESTINATION WEDDINGS</p>
                                    <h2 class="text-lg sm:text-2xl font-semibold text-white mt-0.5">
                                        How Planners, Hotels & Caterers Scale For ₹100 Cr Destination Weddings
                                    </h2>
                                </div>
                            </div>
                        </div>

                        <!-- Right 5 Columns: Why Leaders Join Wedding Insider Talk -->
                        <div class="lg:col-span-5 space-y-5">
                            <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">
                                AUTHORITY • VISIBILITY • B2B TRUST
                            </span>
                            <h3 class="text-2xl sm:text-3xl font-medium tracking-tight leading-snug">
                                Real Numbers, Venue Logistics & Partnership Playbooks—No Fluff
                            </h3>
                            <p class="text-sm text-neutral-300 leading-relaxed">
                                <strong class="text-white">Wedding Insider Talk</strong> puts founders, hospitality GMs, master chefs, and bridal couturiers in front of 3,000+ wedding planners, 2,000+ caterers, and international buyer delegations from 20+ countries.
                            </p>

                            <ul class="space-y-2.5 pt-2 border-t border-white/10 text-xs sm:text-sm text-neutral-300">
                                <li class="flex items-center gap-2.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#FF5500]"></span>
                                    <span>Full 4K studio episode on <strong class="text-white">Wedding India TV</strong> + short-form reels</span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#FF5500]"></span>
                                    <span>Print & digital editorial feature in <strong class="text-white">Wedding India Magazine</strong></span>
                                </li>
                                <li class="flex items-center gap-2.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#FF5500]"></span>
                                    <span>Priority speaker & panelist slot at <strong class="text-white">Yashobhoomi (2–4 July 2027)</strong></span>
                                </li>
                            </ul>

                            <div class="pt-2">
                                <a href="#insider-talk-apply-form" class="inline-flex items-center gap-3 bg-white text-[#0A0A0A] hover:bg-[#FF5500] hover:text-white px-6 py-3.5 text-xs font-bold uppercase tracking-wider transition-colors duration-300">
                                    <span>Nominate Yourself As Guest →</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Four Insider Talk Tracks & Discussion Themes -->
                <div id="insider-episodes-grid" class="p-8 sm:p-12 lg:p-16 border-b border-white/15">
                    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-widest text-[#FF5500]">Curated Talk Formats</span>
                            <h2 class="text-2xl sm:text-4xl font-medium tracking-tight mt-1">Four Tracks On Wedding Insider Talk</h2>
                        </div>
                        <span class="text-xs uppercase tracking-widest text-neutral-400">Studio Podcasts • Expo Keynotes • Regional Roadshows</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                        <!-- Track 1 -->
                        <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                            <div>
                                <div class="relative h-44 overflow-hidden">
                                    <img
                                        src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=800&q=80"
                                        alt="Palace Buyouts & Destination Hospitality Track"
                                        class="w-full h-full object-cover"
                                    />
                                    <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">
                                        TRACK 01 • VENUES & TOURISM
                                    </span>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold leading-snug">Palace Buyouts & Global Wedding Tourism</h3>
                                    <p class="text-xs sm:text-sm text-neutral-400 mt-3 leading-relaxed">
                                        Conversations with luxury hotel chains, heritage palace owners, and tourism boards on attracting international NRI and outbound weddings to India.
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10 text-[11px] font-mono text-neutral-400">
                                HOTEL GMs • TOURISM BOARDS
                            </div>
                        </div>

                        <!-- Track 2 -->
                        <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                            <div>
                                <div class="relative h-44 overflow-hidden">
                                    <img
                                        src="https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=800&q=80"
                                        alt="₹100 Cr Catering, Mithai & Bar Mixology Track"
                                        class="w-full h-full object-cover"
                                    />
                                    <span class="absolute top-3 left-3 px-3 py-1 bg-[#FF5500] text-white text-[10px] font-bold uppercase tracking-wider rounded-full">
                                        TRACK 02 • ₹100 CR CULINARY
                                    </span>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold leading-snug">Royal Catering, Mithai & Craft Bar Economics</h3>
                                    <p class="text-xs sm:text-sm text-neutral-400 mt-3 leading-relaxed">
                                        Master chefs, heritage mithai houses, and bar mixologists break down multi-day menu engineering, guest logistics, and high-margin F&B experiences.
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10 text-[11px] font-mono text-neutral-400">
                                CATERERS • CHEFS • MIXOLOGISTS
                            </div>
                        </div>

                        <!-- Track 3 -->
                        <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                            <div>
                                <div class="relative h-44 overflow-hidden">
                                    <img
                                        src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=800&q=80"
                                        alt="Bridal Couture, Sarees & Trousseau Track"
                                        class="w-full h-full object-cover"
                                    />
                                    <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">
                                        TRACK 03 • COUTURE & GIFTING
                                    </span>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold leading-snug">Bridal Couture, Handlooms & Luxury Trousseau</h3>
                                    <p class="text-xs sm:text-sm text-neutral-400 mt-3 leading-relaxed">
                                        Insights from saree houses, bridal couturiers, jewelers, and bespoke gifting creators on wholesale expansion and international bridal buyers.
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10 text-[11px] font-mono text-neutral-400">
                                DESIGNERS • WEAVERS • GIFTING
                            </div>
                        </div>

                        <!-- Track 4 -->
                        <div class="bg-[#161616] border border-white/15 hover:border-[#FF5500] transition-colors flex flex-col justify-between overflow-hidden">
                            <div>
                                <div class="relative h-44 overflow-hidden">
                                    <img
                                        src="https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=800&q=80"
                                        alt="Women in Wedding Business & Planner Scale Track"
                                        class="w-full h-full object-cover"
                                    />
                                    <span class="absolute top-3 left-3 px-3 py-1 bg-white text-[#0A0A0A] text-[10px] font-bold uppercase tracking-wider rounded-full">
                                        TRACK 04 • FOUNDER LEADERSHIP
                                    </span>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-lg font-semibold leading-snug">Women In Wedding Business & Agency Scale</h3>
                                    <p class="text-xs sm:text-sm text-neutral-400 mt-3 leading-relaxed">
                                        Candid founder stories on building multi-city wedding planning agencies, production technology, cross-border vendor teams, and brand recognition.
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-3.5 bg-[#111111] border-t border-white/10 text-[11px] font-mono text-neutral-400">
                                PLANNERS • PRODUCERS • FOUNDERS
                            </div>
                        </div>

                    </div>
                </div>

                <!-- 4. Apply For Wedding Insider Talk (Podcast / Keynote Speaker / Panelist Form) -->
                <div id="insider-talk-apply-form" class="p-8 sm:p-12 lg:p-16">
                    <div class="max-w-5xl mx-auto bg-white text-[#0A0A0A] border-t-4 border-[#FF5500] p-8 sm:p-12">
                        <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-black/10">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">WEDDING INSIDER TALK • SPEAKER & GUEST DESK</span>
                                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1">
                                    Apply To Join Wedding Insider Talk As Guest Or Speaker
                                </h2>
                                <p class="text-xs sm:text-sm text-neutral-600 mt-1">
                                    Pitch your podcast episode, conference keynote topic, or brand interview for Wedding India TV & Wedding India Expo 2027 (2–4 July, Yashobhoomi, New Delhi).
                                </p>
                            </div>
                            <span class="bg-[#111111] text-white text-xs font-bold px-4 py-2 rounded-full">
                                Help Center: 999-185-6776
                            </span>
                        </div>

                        <form method="POST" action="#" class="mt-8 space-y-6">
                            @csrf
                            <input type="hidden" name="source_page" value="wedding_insider_talk" />

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Speaker / Founder Name *</label>
                                    <input type="text" name="name" placeholder="Enter your full name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Company / Brand / Hotel Name *</label>
                                    <input type="text" name="company" placeholder="Your organization name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Phone / WhatsApp *</label>
                                    <input type="tel" name="phone" placeholder="+91 999-185-6776" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Business Email *</label>
                                    <input type="email" name="email" placeholder="you@brand.com" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Talk Track / Domain *</label>
                                    <select name="category" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                        <option value="Palace Buyouts, Resorts & Wedding Tourism">Palace Buyouts, Resorts & Wedding Tourism</option>
                                        <option value="Destination Wedding Planning & Production">Destination Wedding Planning & Production</option>
                                        <option value="₹100 Cr Catering, Mithai & Craft Bar Mixology">₹100 Cr Catering, Mithai & Craft Bar Mixology</option>
                                        <option value="Bridal Couture, Sarees & Luxury Gifting">Bridal Couture, Sarees & Luxury Gifting</option>
                                        <option value="Women In Wedding Business & Leadership">Women In Wedding Business & Leadership</option>
                                        <option value="Photography, Cinema & Wedding Technology">Photography, Cinema & Wedding Technology</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Preferred Format *</label>
                                    <select name="format" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm font-medium focus:outline-none focus:border-[#FF5500]">
                                        <option value="1-on-1 Studio Podcast (Wedding India TV)">1-on-1 Studio Podcast (Wedding India TV)</option>
                                        <option value="Live Panelist / Speaker At Yashobhoomi 2027">Live Panelist / Speaker At Yashobhoomi 2027</option>
                                        <option value="Podcast + Magazine Feature + Expo Stall">Podcast + Magazine Feature + Expo Stall</option>
                                        <option value="Founding Partner (36 sqm + Full Media Suite)">Founding Partner (36 sqm + Full Media Suite)</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">
                                    Proposed Talk Topic, Key Insights Or Website / Instagram Link
                                </label>
                                <textarea rows="3" name="notes" placeholder="Share your proposed discussion topic, notable luxury weddings/projects, and your website or social handle..." class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]"></textarea>
                            </div>

                            <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-black/10">
                                <span class="text-xs text-neutral-600">
                                    Wedding India Expo 2027 • 2–4 July 2027 • Yashobhoomi (IICC), Dwarka, New Delhi • team@weddingindiaexpo.com
                                </span>
                                <button type="submit" class="inline-flex items-center justify-center gap-3 bg-[#111111] hover:bg-[#FF5500] text-white px-8 py-4 text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer">
                                    <span>Submit Insider Talk Application →</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </section>
        @else
        @endif
    </div>
    
</main>