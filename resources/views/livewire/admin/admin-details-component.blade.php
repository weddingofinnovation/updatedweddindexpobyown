<main>
    <div class="max-w-5xl mx-auto bg-white border border-black text-black">
        {{-- Top Architectural Header --}}
        <div class="px-6 py-5 bg-black text-white flex flex-wrap items-center justify-between gap-4 border-b border-black">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-neutral-400">
                    THE EXHIBITION NETWORK • DIRECTORY ADMIN
                </span>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight mt-0.5">
                    Add New Exhibition / Event Listing
                </h1>
            </div>
            <span class="border border-white/30 px-3 py-1 text-xs font-mono uppercase">
                Status: {{ strtoupper($status) }}
            </span>
        </div>

        @if ($saved ?? false)
            <div class="m-6 p-4 bg-neutral-100 border-l-4 border-black flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wider">Event Published Successfully</p>
                    <p class="text-xs text-neutral-600 mt-0.5">The exhibition listing has been saved to the directory database.</p>
                </div>
                <button type="button" wire:click="$set('saved', false)" class="bg-black text-white px-4 py-2 text-xs font-bold uppercase tracking-wider hover:bg-neutral-800 cursor-pointer">
                    Dismiss
                </button>
            </div>
        @endif

        <div>
            <form wire:submit.prevent="saveEvent" class="p-6 sm:p-8 space-y-8">
                {{-- SECTION 1: EVENT IDENTITY & TYPE --}}
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-widest border-b border-black pb-2 mb-5">
                        01. Event Identity & Classification
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2">Exhibition / Event Title *</label>
                            <input type="text" wire:model.lazy="title" placeholder="e.g., Wedding India Expo 2027" class="w-full bg-neutral-50 border border-black/30 px-4 py-2.5 text-sm focus:outline-none focus:border-black" required />
                            @error('title') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2">Event Type *</label>
                            <select wire:model.lazy="event_type" class="w-full bg-neutral-50 border border-black/30 px-4 py-2.5 text-sm font-medium focus:outline-none focus:border-black">
                                <option value="B2B Trade Exhibition">B2B Trade Exhibition</option>
                                <option value="Consumer & Trade Expo">Consumer & Trade Expo</option>
                                <option value="Conference & Summit">Conference & Summit</option>
                                <option value="Regional Roadshow">Regional Roadshow</option>
                                <option value="Industry Awards & Gala">Industry Awards & Gala</option>
                                <option value="Buyer-Seller Meet">Buyer-Seller Meet</option>
                            </select>
                            @error('event_type') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2">Industry Sector</label>
                            <input type="text" wire:model.lazy="sector" placeholder="e.g., Wedding, Food & Mithai, Medical, Machinery" class="w-full bg-neutral-50 border border-black/30 px-4 py-2.5 text-sm focus:outline-none focus:border-black" />
                            @error('sector') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2">Start Date *</label>
                            <input type="date" wire:model.lazy="start_date" class="w-full bg-neutral-50 border border-black/30 px-4 py-2.5 text-sm focus:outline-none focus:border-black" required />
                            @error('start_date') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2">End Date *</label>
                            <input type="date" wire:model.lazy="end_date" class="w-full bg-neutral-50 border border-black/30 px-4 py-2.5 text-sm focus:outline-none focus:border-black" required />
                            @error('end_date') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: VENUE & LOCATION --}}
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-widest border-b border-black pb-2 mb-5">
                        02. Venue & Geographic Location
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                        <div class="md:col-span-2 lg:col-span-4">
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2">Exhibition Centre / Venue Name *</label>
                            <input type="text" wire:model.lazy="venue_name" placeholder="e.g., Yashobhoomi (IICC), Dwarka / Bharat Mandapam / Bombay Exhibition Centre" class="w-full bg-neutral-50 border border-black/30 px-4 py-2.5 text-sm focus:outline-none focus:border-black" required />
                            @error('venue_name') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2">City *</label>
                            <input type="text" wire:model.lazy="city" placeholder="e.g., New Delhi" class="w-full bg-neutral-50 border border-black/30 px-4 py-2.5 text-sm focus:outline-none focus:border-black" required />
                            @error('city') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2">State / Province *</label>
                            <input type="text" wire:model.lazy="state" placeholder="e.g., Delhi / Maharashtra / Gujarat" class="w-full bg-neutral-50 border border-black/30 px-4 py-2.5 text-sm focus:outline-none focus:border-black" required />
                            @error('state') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2">Country *</label>
                            <select wire:model.lazy="country" class="w-full bg-neutral-50 border border-black/30 px-4 py-2.5 text-sm font-medium focus:outline-none focus:border-black">
                                <option value="India">India</option>
                                <option value="United Arab Emirates">United Arab Emirates</option>
                                <option value="Thailand">Thailand</option>
                                <option value="Singapore">Singapore</option>
                                <option value="Saudi Arabia">Saudi Arabia</option>
                                <option value="Qatar">Qatar</option>
                                <option value="United Kingdom">United Kingdom</option>
                                <option value="United States">United States</option>
                                <option value="Germany">Germany</option>
                            </select>
                            @error('country') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                {{-- SECTION 3: ORGANIZER CONTACT DETAILS --}}
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-widest border-b border-black pb-2 mb-5">
                        03. Organizer / Exhibitor Desk Contact Details
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2">Contact Person Name *</label>
                            <input type="text" wire:model.lazy="contact_name" placeholder="Full name" class="w-full bg-neutral-50 border border-black/30 px-4 py-2.5 text-sm focus:outline-none focus:border-black" required />
                            @error('contact_name') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2">Phone / WhatsApp Number *</label>
                            <div class="flex">
                                <select wire:model="country_code" class="bg-neutral-200 border border-r-0 border-black/30 px-3 py-2.5 text-sm font-medium focus:outline-none focus:border-black">
                                    <option value="+91">+91</option>
                                    <option value="+971">+971</option>
                                    <option value="+66">+66</option>
                                    <option value="+65">+65</option>
                                    <option value="+44">+44</option>
                                    <option value="+1">+1</option>
                                </select>
                                <input type="tel" wire:model.lazy="contact_phone" placeholder="99918 56776" class="w-full bg-neutral-50 border border-black/30 px-4 py-2.5 text-sm focus:outline-none focus:border-black" required />
                            </div>
                            @error('contact_phone') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2">Official Contact Email *</label>
                            <input type="email" wire:model.lazy="contact_email" placeholder="team@exhibition.org.in" class="w-full bg-neutral-50 border border-black/30 px-4 py-2.5 text-sm focus:outline-none focus:border-black" required />
                            @error('contact_email') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-3">
                            <label class="block text-xs font-bold uppercase tracking-wider mb-2">Official Event Website URL</label>
                            <input type="url" wire:model.lazy="website_url" placeholder="https://weddingindiaexpo.com" class="w-full bg-neutral-50 border border-black/30 px-4 py-2.5 text-sm focus:outline-none focus:border-black" />
                            @error('website_url') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                {{-- SECTION 4: DESCRIPTION & PUBLISHING CONTROLS --}}
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider mb-2">Event Overview & Exhibitor Profile</label>
                        <textarea rows="3" wire:model.lazy="description" placeholder="Brief summary of exhibitor categories, expected buyer footfall, and hall details..." class="w-full bg-neutral-50 border border-black/30 px-4 py-2.5 text-sm focus:outline-none focus:border-black"></textarea>
                        @error('description') <span class="text-red-600 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-black/20">
                        <div class="flex flex-wrap items-center gap-6">
                            <label class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider cursor-pointer">
                                <input type="checkbox" wire:model="is_featured" class="accent-black w-4 h-4" />
                                <span>Mark as Premium / Featured Event</span>
                            </label>

                            <div class="inline-flex items-center gap-2">
                                <span class="text-xs font-bold uppercase tracking-wider">Visibility:</span>
                                <select wire:model="status" class="bg-neutral-50 border border-black/30 px-3 py-1.5 text-xs font-bold uppercase">
                                    <option value="published">Published</option>
                                    <option value="draft">Draft</option>
                                </select>
                            </div>
                        </div>

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="bg-black hover:bg-neutral-800 disabled:opacity-60 text-white px-8 py-3.5 text-xs font-bold uppercase tracking-widest transition-colors cursor-pointer"
                        >
                            <span wire:loading.remove wire:target="saveEvent">Save & Publish Event →</span>
                            <span wire:loading wire:target="saveEvent">Saving Listing...</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>
</main>