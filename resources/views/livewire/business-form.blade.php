<main>
   
    <!-- new-from -->
      <div id="connect-brand-desk" class="p-0 sm:p-12 lg:p-16">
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
                                    Our exhibitor desk has received your details and will share available stall options, floorplan layouts, and Founding Partner rates for <strong>05 – 07 March 2027 at Yashobhoomi (IICC), Dwarka, New Delhi</strong>.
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
                                        <label class="m-0 block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Your Name *</label>
                                        <input type="text" wire:model.lazy="name" placeholder="Enter your full name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="m-0 block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Brand / Company Name *</label>
                                        <input type="text" wire:model.lazy="company" placeholder="Your business name" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    @error('company') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div>
                                        <label class="m-0 block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">WhatsApp / Phone *</label>
                                        <input type="tel" wire:model.lazy="phone" placeholder="+91 123-000-0776" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="m-0 block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">email *</label>
                                        <input type="text" wire:model.lazy="email" placeholder="share your email" class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]" required />
                                    @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div>
                                    <label class="m-0 block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">What Would You Like To Promote? *</label>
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
                                    <label class="m-0 block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-2">Tell Us Briefly About Your Products Or Services</label>
                                    <textarea wire:model.lazy="notes" rows="3" placeholder="Share your category, target buyers, or any questions you have..." class="w-full bg-neutral-100 border border-black/15 px-4 py-3 text-sm focus:outline-none focus:border-[#FF5500]"></textarea>
                                    @error('notes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <span class="text-xs text-neutral-500">
                                        March 5–7, 2027 • Yashobhoomi (IICC), Dwarka, New Delhi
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
</main>
