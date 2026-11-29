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
    <div class="border-t-4 border-[#FF5500] bg-neutral-100 p-4 sm:p-7 space-y-5">
        <!-- Confirmation Banner -->
        <div class="border-b border-black/10 pb-4">
            <span class="inline-block bg-black text-white text-[10px] font-bold uppercase tracking-widest px-2.5 py-0.5">
                {{ $intent === 'exhibit' ? 'Exhibitor Desk' : 'Visitor Pass Desk' }} • Confirmed
            </span>
            <h3 class="text-lg sm:text-2xl font-bold text-[#0A0A0A] mt-2 leading-snug">
                Thank You, {{ $name }}! Your Request Is In.
            </h3>
            <p class="text-xs sm:text-sm text-neutral-700 mt-1.5 leading-relaxed">
                Our team will connect with you shortly for <strong>Wedding India Expo 2027 (05–07 March 2027, Yashobhoomi, New Delhi)</strong>.
            </p>
        </div>

        @if ($social_saved)
            <!-- Final Unlocked Confirmation -->
            <div class="bg-white border-l-4 border-[#9E1B1B] p-4 sm:p-5 space-y-2.5">
                <span class="text-[10px] font-black uppercase tracking-widest text-[#9E1B1B]">
                    {{ $razorpay_payment_id ? 'Payment & Founding Membership Confirmed' : 'Complimentary Founding Membership Activated' }}
                </span>
                <h4 class="text-base sm:text-lg font-bold text-[#0A0A0A]">
                    Welcome to Founding Membership (All Benefits Included)!
                </h4>
                <p class="text-xs sm:text-sm text-neutral-700 leading-relaxed">
                    Your <strong>Founding Membership (Next 2 Years)</strong> with <strong>Complimentary Business Listing, B2B Delegate Meetings, Business Coupons &amp; 2-Category Award Nomination</strong> is locked in. Post about <strong>Wedding India Expo 2027</strong> and tag <strong>@weddingindiaexpo</strong> (<code>#WeddingIndiaExpo2027</code>) to complete your social feature.
                </p>
                @if ($razorpay_payment_id)
                    <p class="text-[11px] font-mono text-neutral-600">
                        Razorpay Ref: {{ $razorpay_payment_id }}
                    </p>
                @endif
                <div class="pt-2 flex flex-wrap gap-2">
                    <a
                        href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode('https://weddingindiaexpo.com') }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center justify-center bg-[#0A66C2] text-white px-4 py-2 text-xs font-bold uppercase tracking-wider"
                    >
                        Post on LinkedIn ↗
                    </a>
                    <a
                        href="https://www.instagram.com/"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center justify-center bg-[#9E1B1B] text-white px-4 py-2 text-xs font-bold uppercase tracking-wider"
                    >
                        Share on Instagram ↗
                    </a>
                </div>
            </div>

        @else
            <!-- Founding Membership (First 100 Free / Coupon / Razorpay Ready) + Social & Influencer -->
            <form wire:submit.prevent="saveSocialReward" class="bg-white border border-black/15 p-4 sm:p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="inline-block bg-[#FF5500] text-white text-[9px] font-black uppercase tracking-widest px-2.5 py-0.5">
                        FOUNDING MEMBERSHIP • ALL BENEFITS ACCESS
                    </span>
                    <span class="text-[11px] font-black uppercase tracking-wider text-[#9E1B1B]">
                        {{ $this->remainingFreeSpots > 0 ? $this->remainingFreeSpots . ' of 100 Free Spots Left' : 'First 100 Free Spots Filled' }}
                    </span>
                </div>

                <div>
                    <h4 class="text-base sm:text-lg font-bold text-[#0A0A0A] leading-snug">
                        Get Founding Membership (Next 2 Years) — Access All Benefits
                    </h4>
                    <p class="text-xs text-neutral-600 mt-1 leading-relaxed">
                        Includes <strong>Complimentary Business Listing, 1-on-1 B2B Delegate Meetings, Business Coupons, Regional Roadshow Access &amp; Award Nomination (2 Categories)</strong>. Share your LinkedIn/Instagram &amp; post about <strong>#WeddingIndiaExpo2027</strong>.
                    </p>
                </div>

                <!-- Membership Option Selector: First 100 Free vs Paid / Coupon -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @if ($this->remainingFreeSpots > 0)
                        <button
                            type="button"
                            wire:click="selectMembershipTier('free_first_100')"
                            class="text-left p-3 border-2 transition-all cursor-pointer {{ $membership_tier === 'free_first_100' ? 'border-[#FF5500] bg-[#FF5500]/5' : 'border-black/15 bg-neutral-50' }}"
                        >
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-black uppercase tracking-wider text-[#FF5500]">First 100 Offer</span>
                                <span class="text-xs font-black text-green-700 bg-green-100 px-2 py-0.5">FREE (₹0)</span>
                            </div>
                            <p class="text-xs font-bold text-[#0A0A0A] mt-1">Claim Free Founding Pass</p>
                            <p class="text-[10px] text-neutral-600 mt-0.5">All benefits unlocked on social post</p>
                        </button>
                    @endif

                    <button
                        type="button"
                        wire:click="selectMembershipTier('paid_founding')"
                        class="text-left p-3 border-2 transition-all cursor-pointer {{ $membership_tier === 'paid_founding' ? 'border-[#FF5500] bg-[#FF5500]/5' : 'border-black/15 bg-neutral-50' }}"
                    >
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-black uppercase tracking-wider text-[#0A0A0A]">Instant Priority Pass</span>
                            <span class="text-xs font-black text-[#0A0A0A]">₹{{ number_format($base_amount) }}</span>
                        </div>
                        <p class="text-xs font-bold text-[#0A0A0A] mt-1">Founding Membership + Razorpay</p>
                        <p class="text-[10px] text-neutral-600 mt-0.5">Apply coupon code below if available</p>
                    </button>
                </div>

                <!-- Coupon Code Box -->
                <div class="bg-neutral-100 border border-black/10 p-3 space-y-2">
                    <label class="!m-0 block text-[10px] font-bold uppercase tracking-wider text-neutral-700">
                        Have a Coupon Code?
                    </label>
                    <div class="flex gap-2">
                        <input
                            type="text"
                            wire:model.defer="coupon_code"
                            placeholder="Enter code (e.g. WIE100FREE)"
                            class="flex-1 bg-white border border-black/15 px-3 py-2 text-base sm:text-xs uppercase font-mono text-[#0A0A0A] placeholder:!text-neutral-400 focus:outline-none focus:border-[#FF5500]"
                        />
                        @if ($applied_coupon)
                            <button
                                type="button"
                                wire:click="removeCoupon"
                                class="bg-neutral-300 hover:bg-neutral-400 text-black px-4 py-2 text-xs font-bold uppercase tracking-wider cursor-pointer"
                            >
                                Remove
                            </button>
                        @else
                            <button
                                type="button"
                                wire:click="applyCoupon"
                                class="bg-black hover:bg-[#FF5500] text-white px-4 py-2 text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer"
                            >
                                Apply
                            </button>
                        @endif
                    </div>

                    @if ($coupon_message)
                        <p class="text-[11px] font-semibold {{ $coupon_valid ? 'text-green-700' : 'text-red-600' }}">
                            {{ $coupon_message }}
                        </p>
                    @endif

                    <!-- Payable Summary Strip -->
                    <div class="flex items-center justify-between pt-2 border-t border-black/10 text-xs">
                        <span class="font-semibold text-neutral-700">Total Payable Today:</span>
                        <span class="font-black text-sm text-[#0A0A0A]">
                            @if ($payable_amount === 0)
                                <span class="text-green-700">₹0 (FREE)</span>
                            @else
                                ₹{{ number_format($payable_amount) }} <span class="text-[10px] font-normal text-neutral-500">(via Razorpay)</span>
                            @endif
                        </span>
                    </div>
                </div>

                <!-- LinkedIn & Instagram Inputs -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="!m-0 !mb-1 block text-[11px] font-bold uppercase tracking-wider text-neutral-700">
                            LinkedIn Profile Link *
                        </label>
                        <input
                            type="text"
                            wire:model.lazy="linkedin_url"
                            placeholder="linkedin.com/in/yourprofile"
                            class="w-full bg-neutral-100 border border-black/15 px-3 py-2.5 text-base sm:text-sm text-[#0A0A0A] placeholder:!text-neutral-400 focus:outline-none focus:border-[#FF5500]"
                        />
                        @error('linkedin_url') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="!m-0 !mb-1 block text-[11px] font-bold uppercase tracking-wider text-neutral-700">
                            Instagram Profile / @Handle *
                        </label>
                        <input
                            type="text"
                            wire:model.lazy="instagram_url"
                            placeholder="@yourbrand or instagram.com/..."
                            class="w-full bg-neutral-100 border border-black/15 px-3 py-2.5 text-base sm:text-sm text-[#0A0A0A] placeholder:!text-neutral-400 focus:outline-none focus:border-[#FF5500]"
                        />
                        @error('instagram_url') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Primary Benefit Focus -->
                <div>
                    <label class="!m-0 !mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-[#0A0A0A]">
                        Select Primary Benefit to Activate First *
                    </label>
                    <select wire:model.live="selected_perk" class="w-full bg-neutral-100 border border-black/15 px-3 py-2.5 text-base sm:text-xs font-semibold text-[#0A0A0A] focus:outline-none focus:border-[#FF5500]">
                        <option value="founding-membership-all">Founding Membership (Next 2 Years — Access All Benefits)</option>
                        <option value="business-listing">Complimentary Business Listing (Official Directory)</option>
                        <option value="b2b-delegate-meeting">1-on-1 B2B Delegate Meeting Access</option>
                        <option value="business-coupons">Business Coupons &amp; Partner Vouchers</option>
                        <option value="award-nomination-2cat">Award Nomination (2 Categories)</option>
                    </select>
                </div>

                <!-- Associated Influencer Opt-In -->
                <div class="bg-neutral-100 border border-black/10 p-3 space-y-2.5">
                    <label class="!m-0 flex items-center gap-2.5 cursor-pointer">
                        <input
                            type="checkbox"
                            wire:model.live="is_influencer"
                            class="shrink-0"
                        />
                        <span class="text-xs font-bold text-[#0A0A0A]">
                            I am an Influencer — Share Profile to Become an Associated Influencer
                        </span>
                    </label>

                    @if ($is_influencer)
                        <div>
                            <input
                                type="text"
                                wire:model.lazy="influencer_niche"
                                placeholder="Your niche & follower reach (e.g. Bridal Couture, 85K Instagram)"
                                class="w-full bg-white border border-black/15 px-3 py-2 text-base sm:text-xs text-[#0A0A0A] placeholder:!text-neutral-400 focus:outline-none focus:border-[#FF5500]"
                            />
                        </div>
                    @endif
                </div>

                <!-- Action CTA: Free Claim vs Proceed to Razorpay -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                    <span class="text-[11px] text-neutral-500">
                        Tag <strong>@weddingindiaexpo</strong> when posting
                    </span>

                    @if ($payable_amount === 0)
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#111111] hover:bg-[#FF5500] text-white px-6 py-3.5 text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer"
                        >
                            <span wire:loading.remove wire:target="saveSocialReward">Claim Free Founding Membership</span>
                            <span wire:loading wire:target="saveSocialReward">Activating...</span>
                        </button>
                    @else
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#072654] hover:bg-[#FF5500] text-white px-6 py-3.5 text-xs font-bold uppercase tracking-wider transition-colors cursor-pointer"
                        >
                            <span wire:loading.remove wire:target="saveSocialReward">Pay ₹{{ number_format($payable_amount) }} via Razorpay</span>
                            <span wire:loading wire:target="saveSocialReward">Preparing Razorpay...</span>
                        </button>
                    @endif
                </div>

                @if ($ready_for_razorpay)
                    <div class="p-3 bg-blue-50 border border-blue-200 text-xs text-blue-950 flex flex-wrap items-center justify-between gap-2">
                        <span>
                            Razorpay Checkout ready for <strong>₹{{ number_format($payable_amount) }}</strong> (Lead #{{ $leadId }}).
                        </span>
                        <span class="font-mono text-[10px] text-blue-700">Event: open-razorpay-checkout</span>
                    </div>
                @endif
            </form>
        @endif

        <!-- Bottom Helpline & Reset -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 border-t border-black/10 text-xs text-neutral-600">
            <span>
                Urgent query? Call/WhatsApp <a href="tel:+919991856776" class="font-bold text-black underline">999-185-6776</a>
            </span>
            <button
                type="button"
                wire:click="resetForm"
                class="text-left sm:text-right font-bold uppercase tracking-wider text-neutral-700 hover:text-[#FF5500] underline cursor-pointer"
            >
                Submit Another Inquiry
            </button>
        </div>
    </div>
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