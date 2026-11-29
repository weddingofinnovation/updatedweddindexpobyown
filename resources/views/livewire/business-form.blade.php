<main class="pb-28 lg:pb-0">
    <!-- Connect Brand Desk -->
    <div id="connect-brand-desk" class="p-0 sm:p-12 lg:p-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 bg-white text-[#0A0A0A] border-t-4 border-[#FF5500]">

            <!-- Mobile-Only Compact Header (Zero Scroll to Form) -->
            <div class="lg:hidden bg-neutral-100 px-4 py-4 border-b border-black/10">
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-block bg-[#FF5500] text-white text-[9px] font-bold uppercase tracking-widest px-2.5 py-0.5">
                        STEP {{ $submitted ? 'DONE' : $step . ' OF 2' }} • WIE 2027
                    </span>
                    <a href="tel:+919991856776" class="text-[11px] font-bold text-[#0A0A0A] underline">
                        Call: 999-185-6776
                    </a>
                </div>
                <h1 class="text-lg font-bold tracking-tight text-[#0A0A0A] mt-2 leading-snug">
                    Thinking About Promoting Your Business? Let’s Talk.
                </h1>
                <p class="text-xs text-neutral-600 mt-1 leading-relaxed">
                    Enter your contact details below—then tell us if you'd like to exhibit or visit.
                </p>
            </div>

            <!-- Left 5 Columns: Exact Desktop Version -->
            <div class="hidden lg:flex lg:col-span-5 p-8 sm:p-12 bg-neutral-100 border-b lg:border-b-0 lg:border-r border-black/10 flex-col justify-between">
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

            <!-- Right 7 Columns: 2-Step Quick Connect Form -->
            <div class="lg:col-span-7 p-4 sm:p-8 lg:p-12 flex flex-col justify-center">
                @if ($submitted)
                    <!-- Final Confirmation -->
                    <div class="border-t-4 border-[#FF5500] bg-neutral-100 p-5 sm:p-8">
                        <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">
                            {{ $intent === 'exhibit' ? 'Exhibitor Desk' : 'Visitor Pass Desk' }} • Wedding India Expo 2027
                        </span>
                        <h3 class="text-lg sm:text-2xl font-bold text-[#0A0A0A] mt-2">
                            Thank You, {{ $name }} — Your Request Is Confirmed
                        </h3>
                        <p class="text-xs sm:text-sm text-neutral-700 mt-2 leading-relaxed">
                            @if ($intent === 'exhibit')
                                Our exhibitor advisor has received your inquiry and will share stall layouts, brochure tariffs, and Founding Partner options for <strong>05 – 07 March 2027 at Yashobhoomi (IICC), Dwarka, New Delhi</strong>.
                            @else
                                Our visitor desk has logged your registration interest for <strong>05 – 07 March 2027 at Yashobhoomi (IICC), Dwarka, New Delhi</strong> and will send pass &amp; Hosted Buyer details shortly.
                            @endif
                        </p>
                        <p class="text-xs text-neutral-600 mt-3">
                            Need immediate assistance? Call or WhatsApp <a href="tel:+919991856776" class="font-bold text-black underline">999-185-6776</a> or email <a href="mailto:team@weddingindiaexpo.com" class="font-bold text-black underline">team@weddingindiaexpo.com</a>.
                        </p>
                        <button
                            type="button"
                            wire:click="resetForm"
                            class="mt-5 w-full sm:w-auto inline-flex items-center justify-center bg-[#111111] hover:bg-[#FF5500] text-white px-6 py-3.5 text-xs font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer"
                        >
                            Submit Another Inquiry
                        </button>
                    </div>

                        @if ($social_submitted)
                            <!-- Connected & Unlocked Confirmation -->
                            <div class="bg-white border-l-4 border-[#9E1B1B] p-4 sm:p-5 space-y-2.5">
                                <span class="text-[10px] font-black uppercase tracking-widest text-[#9E1B1B]">
                                    Connected &amp; Unlocked • Wedding India Expo 2027
                                </span>
                                <h4 class="text-base sm:text-lg font-bold text-[#0A0A0A]">
                                    10 B2B Meetings &amp; 2-Year Expertise Listing Registered!
                                </h4>
                                <p class="text-xs sm:text-sm text-neutral-700 leading-relaxed">
                                    We have saved your <strong>{{ ucfirst($social_platform) }}</strong> profile (<strong>{{ $social_link }}</strong>). Share your post about <strong>Wedding India Expo 2027</strong> tagging <strong>@weddingindiaexpo</strong> (<code>#WeddingIndiaExpo2027</code>) to activate your <strong>10 B2B Meetings</strong> and <strong>2-Year Expertise Listing</strong>.
                                </p>
                                <div class="pt-2 flex flex-wrap gap-2">
                                    <a
                                        href="https://www.instagram.com/"
                                        target="_blank"
                                        rel="noopener"
                                        class="inline-flex items-center justify-center bg-[#9E1B1B] hover:bg-black text-white px-4 py-2 text-xs font-bold uppercase tracking-wider transition-colors"
                                    >
                                        Share on Instagram &amp; Connect ↗
                                    </a>
                                    <a
                                        href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode('https://weddingindiaexpo.com') }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="inline-flex items-center justify-center bg-[#111111] hover:bg-[#FF5500] text-white px-4 py-2 text-xs font-bold uppercase tracking-wider transition-colors"
                                    >
                                        Share on LinkedIn &amp; Connect ↗
                                    </a>
                                </div>
                            </div>
                        @else
                            <!-- Share Instagram/LinkedIn + Post About WIE 2027 -> 10 B2B Meetings | Expertise Listing Next 2 Years | Connect -->
                            <form wire:submit.prevent="saveSocialConnect" class="bg-white border border-black/15 p-4 sm:p-6 space-y-4">
                                <div>
                                    <span class="inline-block bg-[#FF5500] text-white text-[9px] font-black uppercase tracking-widest px-2.5 py-0.5">
                                        10 B2B MEETINGS | EXPERTISE LISTING (NEXT 2 YEARS) | CONNECT
                                    </span>
                                    <h4 class="text-base sm:text-lg font-bold text-[#0A0A0A] mt-1.5 leading-snug">
                                        Share Your Instagram or LinkedIn &amp; Post About Wedding India Expo
                                    </h4>
                                    <p class="text-xs text-neutral-600 mt-1 leading-relaxed">
                                        Share your profile link and post about <strong>Wedding India Expo 2027</strong> (<code>#WeddingIndiaExpo2027</code>) to get <strong>10 B2B Meetings</strong> and <strong>list your expertise with us for the next 2 years</strong>.
                                    </p>
                                </div>

                                <!-- Platform Toggle: Instagram or LinkedIn -->
                                <div class="grid grid-cols-2 gap-2.5">
                                    <button
                                        type="button"
                                        wire:click="$set('social_platform', 'instagram')"
                                        class="py-2.5 px-3 border-2 text-xs font-black uppercase tracking-wider transition-all cursor-pointer {{ $social_platform === 'instagram' ? 'border-[#FF5500] bg-[#FF5500]/5 text-[#0A0A0A]' : 'border-black/15 bg-neutral-50 text-neutral-600' }}"
                                    >
                                        Instagram Link
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="$set('social_platform', 'linkedin')"
                                        class="py-2.5 px-3 border-2 text-xs font-black uppercase tracking-wider transition-all cursor-pointer {{ $social_platform === 'linkedin' ? 'border-[#FF5500] bg-[#FF5500]/5 text-[#0A0A0A]' : 'border-black/15 bg-neutral-50 text-neutral-600' }}"
                                    >
                                        LinkedIn Link
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                    <div>
                                        <label class="!m-0 !mb-1 block text-[11px] font-bold uppercase tracking-wider text-neutral-700">
                                            {{ $social_platform === 'instagram' ? 'Instagram Profile / @Handle *' : 'LinkedIn Profile Link *' }}
                                        </label>
                                        <input
                                            type="text"
                                            wire:model.lazy="social_link"
                                            placeholder="{{ $social_platform === 'instagram' ? 'instagram.com/yourhandle or @yourhandle' : 'linkedin.com/in/yourprofile' }}"
                                            class="w-full bg-neutral-100 border border-black/15 px-3 py-2.5 text-base sm:text-sm text-[#0A0A0A] placeholder:!text-neutral-400 focus:outline-none focus:border-[#FF5500]"
                                            required
                                        />
                                        @error('social_link') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <label class="!m-0 !mb-1 block text-[11px] font-bold uppercase tracking-wider text-neutral-700">
                                            Your Expertise (Next 2 Years Listing)
                                        </label>
                                        <input
                                            type="text"
                                            wire:model.lazy="expertise_area"
                                            placeholder="e.g. Destination Weddings, Bridal Couture, Catering"
                                            class="w-full bg-neutral-100 border border-black/15 px-3 py-2.5 text-base sm:text-sm text-[#0A0A0A] placeholder:!text-neutral-400 focus:outline-none focus:border-[#FF5500]"
                                        />
                                    </div>
                                </div>

                                <!-- Benefit Choice -->
                                <div>
                                    <label class="!m-0 !mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-neutral-700">
                                        What Would You Like to Unlock? *
                                    </label>
                                    <select wire:model.live="selected_benefit" class="w-full bg-neutral-100 border border-black/15 px-3 py-2.5 text-base sm:text-xs font-semibold text-[#0A0A0A] focus:outline-none focus:border-[#FF5500]">
                                        <option value="10-b2b-meetings-and-2yr-expertise">10 B2B Meetings + Expertise Listing (Next 2 Years)</option>
                                        <option value="10-b2b-meetings">10 B2B Meetings</option>
                                        <option value="2yr-expertise-listing">Listing Your Expertise With Us (Next 2 Years)</option>
                                    </select>
                                </div>

                                <!-- Share Post Confirmation Checkbox -->
                                <div class="bg-neutral-100 border border-black/10 p-3">
                                    <label class="!m-0 flex items-start gap-2.5 cursor-pointer">
                                        <input
                                            type="checkbox"
                                            wire:model.live="shared_post_confirmed"
                                            class="mt-0.5 shrink-0"
                                            required
                                        />
                                        <span class="text-xs font-semibold text-[#0A0A0A] leading-snug">
                                            I will share a post about <strong>Wedding India Expo 2027</strong> on {{ ucfirst($social_platform) }} tagging <strong>@weddingindiaexpo</strong> and connect with the team.
                                        </span>
                                    </label>
                                    @error('shared_post_confirmed') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <!-- Submit & Direct Connect -->
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                                    <div class="flex items-center gap-3 text-xs font-bold">
                                        <a href="https://www.instagram.com/" target="_blank" rel="noopener" class="text-[#9E1B1B] hover:underline">
                                            Instagram ↗
                                        </a>
                                        <span class="text-neutral-300">|</span>
                                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode('https://weddingindiaexpo.com') }}" target="_blank" rel="noopener" class="text-[#0A0A0A] hover:underline">
                                            LinkedIn ↗
                                        </a>
                                    </div>

                                    <button
                                        type="submit"
                                        wire:loading.attr="disabled"
                                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#111111] hover:bg-[#FF5500] text-white px-6 py-3.5 text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer"
                                    >
                                        <span wire:loading.remove wire:target="saveSocialConnect">Connect &amp; Claim Benefits</span>
                                        <span wire:loading wire:target="saveSocialConnect">Saving...</span>
                                    </button>
                                </div>
                            </form>
                        @endif

                        @if ($social_submitted)
    <!-- Connected & Unlocked Confirmation -->
    <div class="bg-white border-l-4 border-[#9E1B1B] border-y border-r border-black/15 p-4 sm:p-6 space-y-3 rounded-none shadow-sm">
        <span class="inline-block bg-[#0A0A0A] text-[#D4AF37] text-[10px] font-black uppercase tracking-widest px-3 py-1">
            Connected &amp; Unlocked • Wedding India Expo 2027
        </span>
        <h4 class="text-base sm:text-xl font-black text-[#0A0A0A]">
            10 B2B Meetings &amp; 2-Year Expertise Listing Registered!
        </h4>
        <p class="text-xs sm:text-sm text-neutral-700 leading-relaxed">
            We have saved your <strong>{{ ucfirst($social_platform) }}</strong> profile (<strong>{{ $social_link }}</strong>). Share your post about <strong>Wedding India Expo 2027</strong> tagging <strong>@weddingindiaexpo</strong> (<code>#WeddingIndiaExpo2027</code>) to activate your <strong>10 B2B Meetings</strong> and <strong>2-Year Expertise Listing</strong>.
        </p>
        <div class="pt-2 flex flex-wrap gap-3">
            <a
                href="https://www.instagram.com/"
                target="_blank"
                rel="noopener"
                class="inline-flex items-center justify-center gap-2 !bg-[#9E1B1B] hover:!bg-[#0A0A0A] !text-white px-5 py-3 text-xs font-black uppercase tracking-wider transition-colors rounded-none"
            >
                <i class="fa-brands fa-instagram text-sm"></i>
                <span>Share on Instagram &amp; Connect ↗</span>
            </a>
            <a
                href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode('https://weddingindiaexpo.com') }}"
                target="_blank"
                rel="noopener"
                class="inline-flex items-center justify-center gap-2 !bg-[#0A0A0A] hover:!bg-[#9E1B1B] !text-[#D4AF37] hover:!text-white px-5 py-3 text-xs font-black uppercase tracking-wider transition-colors rounded-none"
            >
                <i class="fa-brands fa-linkedin text-sm"></i>
                <span>Share on LinkedIn &amp; Connect ↗</span>
            </a>
        </div>
    </div>
@else
    <!-- Share Instagram/LinkedIn + Post About WIE 2027 -> 10 B2B Meetings | Expertise Listing Next 2 Years | Connect -->
    <form wire:submit.prevent="saveSocialConnect" class="bg-white border border-black/15 p-4 sm:p-6 space-y-5 rounded-none">
        <div class="border-b border-black/10 pb-3.5">
            <span class="inline-block bg-[#0A0A0A] text-[#D4AF37] border border-[#D4AF37]/40 text-[9px] sm:text-[10px] font-black uppercase tracking-widest px-3 py-1">
                10 B2B MEETINGS | EXPERTISE LISTING (NEXT 2 YEARS) | CONNECT
            </span>
            <h4 class="text-base sm:text-xl font-black text-[#0A0A0A] mt-2.5 leading-snug">
                Share Your Instagram or LinkedIn &amp; Post About Wedding India Expo
            </h4>
            <p class="text-xs text-neutral-600 mt-1 leading-relaxed">
                Share your profile link and post about <strong>Wedding India Expo 2027</strong> (<code class="text-[#9E1B1B] font-bold">#WeddingIndiaExpo2027</code>) to get <strong>10 B2B Meetings</strong> and <strong>list your expertise with us for the next 2 years</strong>.
            </p>
        </div>

        <!-- Highlighted Platform Toggle Buttons: Instagram vs LinkedIn -->
        <div>
            <span class="block text-[10px] font-black uppercase tracking-widest text-neutral-500 mb-2">
                1. Choose Your Social Platform *
            </span>
            <div class="grid grid-cols-2 gap-3">
                <button
                    type="button"
                    wire:click="$set('social_platform', 'instagram')"
                    class="py-3 px-4 !border-2 text-xs font-black uppercase tracking-wider transition-all cursor-pointer rounded-none flex items-center justify-center gap-2 {{ $social_platform === 'instagram' ? '!bg-[#9E1B1B] !border-[#9E1B1B] !text-white shadow-md' : '!bg-neutral-100 !border-black/20 !text-[#0A0A0A] hover:!border-black' }}"
                >
                    <i class="fa-brands fa-instagram text-sm"></i>
                    <span>Instagram Link</span>
                </button>

                <button
                    type="button"
                    wire:click="$set('social_platform', 'linkedin')"
                    class="py-3 px-4 !border-2 text-xs font-black uppercase tracking-wider transition-all cursor-pointer rounded-none flex items-center justify-center gap-2 {{ $social_platform === 'linkedin' ? '!bg-[#0A0A0A] !border-[#0A0A0A] !text-[#D4AF37] shadow-md' : '!bg-neutral-100 !border-black/20 !text-[#0A0A0A] hover:!border-black' }}"
                >
                    <i class="fa-brands fa-linkedin text-sm"></i>
                    <span>LinkedIn Link</span>
                </button>
            </div>
        </div>

        <!-- Profile Link & Expertise Inputs -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="!m-0 !mb-1.5 block text-[11px] font-black uppercase tracking-wider text-[#0A0A0A]">
                    {{ $social_platform === 'instagram' ? 'Instagram Profile / @Handle *' : 'LinkedIn Profile Link *' }}
                </label>
                <input
                    type="text"
                    wire:model.lazy="social_link"
                    placeholder="{{ $social_platform === 'instagram' ? 'instagram.com/yourhandle or @yourhandle' : 'linkedin.com/in/yourprofile' }}"
                    class="w-full !bg-neutral-50 !border !border-black/20 px-3.5 py-2.5 text-base sm:text-sm text-[#0A0A0A] placeholder:!text-neutral-400 focus:outline-none focus:!border-[#9E1B1B]"
                    required
                />
                @error('social_link') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="!m-0 !mb-1.5 block text-[11px] font-black uppercase tracking-wider text-[#0A0A0A]">
                    Your Expertise (Next 2 Years Listing)
                </label>
                <input
                    type="text"
                    wire:model.lazy="expertise_area"
                    placeholder="e.g. Destination Weddings, Bridal Couture, Catering"
                    class="w-full !bg-neutral-50 !border !border-black/20 px-3.5 py-2.5 text-base sm:text-sm text-[#0A0A0A] placeholder:!text-neutral-400 focus:outline-none focus:!border-[#9E1B1B]"
                />
            </div>
        </div>

        <!-- Highlighted Benefit Cards -->
        <div>
            <label class="!m-0 !mb-2 block text-[11px] font-black uppercase tracking-wider text-[#0A0A0A]">
                2. What Would You Like to Unlock? *
            </label>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                <button
                    type="button"
                    wire:click="$set('selected_benefit', '10-b2b-meetings-and-2yr-expertise')"
                    class="text-left p-3 !border-2 transition-all cursor-pointer rounded-none flex flex-col justify-between {{ $selected_benefit === '10-b2b-meetings-and-2yr-expertise' ? '!bg-[#0A0A0A] !border-[#0A0A0A] !text-white shadow-md' : '!bg-neutral-50 !border-black/15 !text-[#0A0A0A] hover:!border-black' }}"
                >
                    <span class="inline-block w-fit text-[9px] font-black uppercase tracking-widest px-2 py-0.5 mb-1.5 {{ $selected_benefit === '10-b2b-meetings-and-2yr-expertise' ? 'bg-[#D4AF37] text-[#0A0A0A]' : 'bg-[#9E1B1B]/10 text-[#9E1B1B]' }}">
                        ALL ACCESS
                    </span>
                    <span class="block text-xs font-black leading-snug">
                        10 B2B Meetings + 2-Yr Expertise
                    </span>
                </button>

                <button
                    type="button"
                    wire:click="$set('selected_benefit', '10-b2b-meetings')"
                    class="text-left p-3 !border-2 transition-all cursor-pointer rounded-none flex flex-col justify-between {{ $selected_benefit === '10-b2b-meetings' ? '!bg-[#0A0A0A] !border-[#0A0A0A] !text-white shadow-md' : '!bg-neutral-50 !border-black/15 !text-[#0A0A0A] hover:!border-black' }}"
                >
                    <span class="inline-block w-fit text-[9px] font-black uppercase tracking-widest px-2 py-0.5 mb-1.5 {{ $selected_benefit === '10-b2b-meetings' ? 'bg-[#D4AF37] text-[#0A0A0A]' : 'bg-[#9E1B1B]/10 text-[#9E1B1B]' }}">
                        BUYER DESK
                    </span>
                    <span class="block text-xs font-black leading-snug">
                        10 B2B Meetings
                    </span>
                </button>

                <button
                    type="button"
                    wire:click="$set('selected_benefit', '2yr-expertise-listing')"
                    class="text-left p-3 !border-2 transition-all cursor-pointer rounded-none flex flex-col justify-between {{ $selected_benefit === '2yr-expertise-listing' ? '!bg-[#0A0A0A] !border-[#0A0A0A] !text-white shadow-md' : '!bg-neutral-50 !border-black/15 !text-[#0A0A0A] hover:!border-black' }}"
                >
                    <span class="inline-block w-fit text-[9px] font-black uppercase tracking-widest px-2 py-0.5 mb-1.5 {{ $selected_benefit === '2yr-expertise-listing' ? 'bg-[#D4AF37] text-[#0A0A0A]' : 'bg-[#9E1B1B]/10 text-[#9E1B1B]' }}">
                        DIRECTORY
                    </span>
                    <span class="block text-xs font-black leading-snug">
                        Expertise Listing (Next 2 Years)
                    </span>
                </button>
            </div>
        </div>

        <!-- Compact Share Post Confirmation Box -->
        <div class="bg-neutral-100 border-l-4 border-[#9E1B1B] px-3.5 py-3">
            <label class="!m-0 flex items-center gap-2.5 cursor-pointer">
                <input
                    type="checkbox"
                    wire:model.live="shared_post_confirmed"
                    class="shrink-0"
                    required
                />
                <span class="text-xs font-semibold text-[#0A0A0A] leading-snug">
                    I will share a post about <strong>Wedding India Expo 2027</strong> on {{ ucfirst($social_platform) }} tagging <strong>@weddingindiaexpo</strong> and connect with the team.
                </span>
            </label>
            @error('shared_post_confirmed') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Direct Connect Buttons + Primary Highlighted CTA -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 border-t border-black/10">
            <div class="flex items-center gap-2">
                <a
                    href="https://www.instagram.com/"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center gap-1.5 px-3 py-2 border border-[#9E1B1B] text-[#9E1B1B] hover:bg-[#9E1B1B] hover:text-white text-[11px] font-black uppercase tracking-wider transition-colors"
                >
                    <i class="fa-brands fa-instagram"></i>
                    <span>Instagram ↗</span>
                </a>
                <a
                    href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode('https://weddingindiaexpo.com') }}"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center gap-1.5 px-3 py-2 border border-[#0A0A0A] text-[#0A0A0A] hover:bg-[#0A0A0A] hover:text-white text-[11px] font-black uppercase tracking-wider transition-colors"
                >
                    <i class="fa-brands fa-linkedin"></i>
                    <span>LinkedIn ↗</span>
                </a>
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 !bg-[#9E1B1B] hover:!bg-[#0A0A0A] !text-white hover:!text-[#D4AF37] !border-2 !border-[#9E1B1B] hover:!border-[#0A0A0A] px-7 py-3.5 text-xs font-black uppercase tracking-wider transition-all shadow-md cursor-pointer rounded-none"
            >
                <span wire:loading.remove wire:target="saveSocialConnect">Connect &amp; Claim Benefits</span>
                <span wire:loading wire:target="saveSocialConnect">Saving...</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
        </div>
    </form>
@endif

                @elseif ($step === 1)
                    <!-- STEP 1: Name, Phone, Email -->
                    <div class="mb-4 sm:mb-6 flex items-center justify-between border-b border-black/10 pb-3">
                        <span class="text-xs font-bold uppercase tracking-widest text-[#0A0A0A]">
                            Step 1 of 2 • Your Contact Details
                        </span>
                        <span class="text-[11px] font-semibold text-neutral-500">Takes 15 seconds</span>
                    </div>

                    <form wire:submit.prevent="saveStepOne('first-step-inquiry')" class="space-y-4 sm:space-y-5">
                        <div>
                            <label class="!m-0 !mb-1.5 block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-neutral-700">Your Name *</label>
                            <input
                                type="text"
                                wire:model.lazy="name"
                                autocomplete="name"
                                placeholder="Enter your full name"
                                class="w-full bg-neutral-100 border border-black/15 px-3.5 py-3 text-base sm:text-sm text-[#0A0A0A] placeholder:!text-neutral-400 focus:outline-none focus:border-[#FF5500]"
                                required
                            />
                            @error('name') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                            <div>
                                <label class="!m-0 !mb-1.5 block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-neutral-700">WhatsApp / Phone *</label>
                                <input
                                    type="tel"
                                    inputmode="tel"
                                    wire:model.lazy="phone"
                                    autocomplete="tel"
                                    placeholder="+91 99918 56776"
                                    class="w-full bg-neutral-100 border border-black/15 px-3.5 py-3 text-base sm:text-sm text-[#0A0A0A] placeholder:!text-neutral-400 focus:outline-none focus:border-[#FF5500]"
                                    required
                                />
                                @error('phone') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="!m-0 !mb-1.5 block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-neutral-700">Email *</label>
                                <input
                                    type="email"
                                    inputmode="email"
                                    wire:model.lazy="email"
                                    autocomplete="email"
                                    placeholder="you@company.com"
                                    class="w-full bg-neutral-100 border border-black/15 px-3.5 py-3 text-base sm:text-sm text-[#0A0A0A] placeholder:!text-neutral-400 focus:outline-none focus:border-[#FF5500]"
                                    required
                                />
                                @error('email') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <span class="text-[11px] sm:text-xs text-neutral-500 text-center sm:text-left">
                                March 5–7, 2027 • Yashobhoomi (IICC), Dwarka, New Delhi
                            </span>
                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-3 bg-[#111111] hover:bg-[#FF5500] disabled:opacity-60 text-white px-8 py-4 text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer"
                            >
                                <span wire:loading.remove wire:target="saveStepOne">Continue</span>
                                <span wire:loading wire:target="saveStepOne">Saving...</span>
                                <svg class="w-4 h-4 text-[#FF5500] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                    </form>

                @elseif ($step === 2)
                    <!-- STEP 2: Would You Like To Exhibit or Visit? -->
                    <div class="mb-4 sm:mb-6 flex items-center justify-between border-b border-black/10 pb-3">
                        <span class="text-xs font-bold uppercase tracking-widest text-[#FF5500]">
                            Step 2 of 2 • How Would You Like to Join?
                        </span>
                        <button type="button" wire:click="$set('step', 1)" class="text-xs font-bold text-neutral-600 hover:text-black underline cursor-pointer">
                            ← Edit Contact
                        </button>
                    </div>

                    <form wire:submit.prevent="saveStepTwo('businessinquiry')" class="space-y-4 sm:space-y-5">
                        <div>
                            <label class="!m-0 !mb-2.5 block text-xs sm:text-sm font-bold uppercase tracking-wider text-[#0A0A0A]">
                                Hi {{ $name }}, would you like to Exhibit or Visit? *
                            </label>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <!-- Option A: Exhibit -->
                                <button
                                    type="button"
                                    wire:click="selectIntent('exhibit')"
                                    class="text-left p-4 border-2 transition-all cursor-pointer {{ $intent === 'exhibit' ? 'border-[#FF5500] bg-[#FF5500]/5' : 'border-black/15 bg-neutral-100 hover:border-black' }}"
                                >
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-black uppercase tracking-wider text-[#FF5500]">Exhibitor / Sponsor</span>
                                        <span class="w-4 h-4 border border-black/40 flex items-center justify-center {{ $intent === 'exhibit' ? 'bg-[#FF5500] border-[#FF5500]' : 'bg-white' }}">
                                            @if($intent === 'exhibit')
                                                <span class="w-2 h-2 bg-white"></span>
                                            @endif
                                        </span>
                                    </div>
                                    <p class="text-base font-bold text-[#0A0A0A] mt-1">I Want to Exhibit</p>
                                    <p class="text-xs text-neutral-600 mt-1">Book a stall, tasting pod, sponsorship, or request rate card.</p>
                                </button>

                                <!-- Option B: Visit -->
                                <button
                                    type="button"
                                    wire:click="selectIntent('visit')"
                                    class="text-left p-4 border-2 transition-all cursor-pointer {{ $intent === 'visit' ? 'border-[#FF5500] bg-[#FF5500]/5' : 'border-black/15 bg-neutral-100 hover:border-black' }}"
                                >
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-black uppercase tracking-wider text-[#0A0A0A]">Trade Buyer / Planner</span>
                                        <span class="w-4 h-4 border border-black/40 flex items-center justify-center {{ $intent === 'visit' ? 'bg-[#FF5500] border-[#FF5500]' : 'bg-white' }}">
                                            @if($intent === 'visit')
                                                <span class="w-2 h-2 bg-white"></span>
                                            @endif
                                        </span>
                                    </div>
                                    <p class="text-base font-bold text-[#0A0A0A] mt-1">I Want to Visit</p>
                                    <p class="text-xs text-neutral-600 mt-1">Attend the expo, source suppliers, or join Hosted Buyer meetings.</p>
                                </button>
                            </div>
                            @error('intent') <span class="text-red-600 text-xs mt-1.5 block">Please select either Exhibit or Visit.</span> @enderror
                        </div>

                        @if ($intent)
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                                <div>
                                    <label class="!m-0 !mb-1.5 block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-neutral-700">
                                        Brand / Company Name
                                    </label>
                                    <input
                                        type="text"
                                        wire:model.lazy="company"
                                        placeholder="Your company or agency name"
                                        class="w-full bg-neutral-100 border border-black/15 px-3.5 py-2.5 text-base sm:text-sm text-[#0A0A0A] placeholder:!text-neutral-400 focus:outline-none focus:border-[#FF5500]"
                                    />
                                </div>

                                <div>
                                    <label class="!m-0 !mb-1.5 block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-neutral-700">
                                        {{ $intent === 'exhibit' ? 'Exhibitor Option' : 'Visitor Pass Type' }}
                                    </label>
                                    @if ($intent === 'exhibit')
                                        <select wire:model.lazy="category" class="w-full bg-neutral-100 border border-black/15 px-3.5 py-2.5 text-base sm:text-sm font-medium text-[#0A0A0A] focus:outline-none focus:border-[#FF5500]">
                                            <option value="stall">Exhibition Stall (From ₹65,000)</option>
                                            <option value="catering-bar">Culinary Tasting Pod / Catering &amp; Bar</option>
                                            <option value="founding-member">Founding Partner / Roadshows</option>
                                            <option value="brand-sponsorship">Brand Sponsorship / Wedding India TV</option>
                                            <option value="explore">Send Brochure &amp; Floorplan</option>
                                        </select>
                                    @else
                                        <select wire:model.lazy="category" class="w-full bg-neutral-100 border border-black/15 px-3.5 py-2.5 text-base sm:text-sm font-medium text-[#0A0A0A] focus:outline-none focus:border-[#FF5500]">
                                            <option value="visitor-pass">Trade Visitor Pass (₹1,500)</option>
                                            <option value="food-zone-pass">Food &amp; Tasting Zone Pass (₹2,500)</option>
                                            <option value="hosted-buyer">Hosted Buyer / 10 B2B Meetings</option>
                                            <option value="planner-privilege">Wedding Planner &amp; Designer Privilege</option>
                                        </select>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <span class="text-[11px] sm:text-xs text-neutral-500">
                                Saved: {{ $phone }} • {{ $email }}
                            </span>
                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-3 bg-[#111111] hover:bg-[#FF5500] disabled:opacity-60 text-white px-8 py-4 text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors duration-300 cursor-pointer"
                            >
                                <span wire:loading.remove wire:target="saveStepTwo">Complete Request</span>
                                <span wire:loading wire:target="saveStepTwo">Completing...</span>
                                <svg class="w-4 h-4 text-[#FF5500] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 7L7 17M17 17H7V7"/>
                                </svg>
                            </button>
                        </div>
                    </form>
                @endif

                <!-- Mobile-Only Direct Helpline Footer Below Form -->
                <div class="lg:hidden mt-5 pt-4 border-t border-black/10 flex items-center justify-between text-xs text-neutral-600">
                    <a href="tel:+919991856776" class="font-bold text-[#0A0A0A] hover:text-[#FF5500]">
                        📞 +91 999-185-6776
                    </a>
                    <a href="mailto:team@weddingindiaexpo.com" class="font-semibold text-neutral-700 hover:text-[#FF5500]">
                        ✉️ team@weddingindiaexpo.com
                    </a>
                </div>
            </div>

        </div>
    </div>
</main>