<?php

namespace App\Livewire;

use App\Models\Lead;
use Illuminate\Validation\Rule;
use Livewire\Component;

class BusinessForm extends Component
{
    public $board = null;
    public int $step = 1;
    public ?int $leadId = null;

    // Step 1: Contact & Lead Fields
    public string $name = '';
    public string $country_code = '+91';
    public string $phone = '';
    public string $email = '';

    // Step 2: Exhibit vs Visit
    public string $intent = ''; // 'exhibit' or 'visit'
    public string $company = '';
    public string $category = 'stall';
    public string $booth_size = 'Turnkey Booth (Starting ₹65,000)';
    public ?string $notes = null;

    public bool $submitted = false;

    // Step 3 (Thank You): Founding Membership, Coupon & Razorpay-Ready Checkout
    public string $membership_tier = 'free_first_100'; // 'free_first_100' or 'paid_founding'
    public int $free_limit = 100;
    public int $free_claimed_count = 0;

    public string $coupon_code = '';
    public ?string $applied_coupon = null;
    public ?string $coupon_message = null;
    public bool $coupon_valid = false;

    public int $base_amount = 3500; // ₹3,500 Founding Membership (All Benefits)
    public int $discount_amount = 0;
    public int $payable_amount = 0;

    // Social & Influencer Fields
    public string $linkedin_url = '';
    public string $instagram_url = '';
    public string $selected_perk = 'founding-membership-all';
    public bool $is_influencer = false;
    public string $influencer_niche = '';

    // Razorpay & Confirmation State
    public bool $social_saved = false;
    public bool $ready_for_razorpay = false;
    public ?string $razorpay_payment_id = null;

    public function mount($board = null): void
    {
        $this->board = $board;
        $this->refreshFreeSpots();
    }

    protected function refreshFreeSpots(): void
    {
        $this->free_claimed_count = Lead::where('category', 'like', '%founding-member-free%')->count();

        if ($this->free_claimed_count >= $this->free_limit) {
            $this->membership_tier = 'paid_founding';
        } else {
            $this->membership_tier = 'free_first_100';
        }

        $this->recalculatePricing();
    }

    public function getRemainingFreeSpotsProperty(): int
    {
        return max(0, $this->free_limit - $this->free_claimed_count);
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\.\-\']+$/u'],
            'company' => ['required', 'string', 'min:2', 'max:150'],
            'country_code' => ['required', 'string', 'regex:/^\+[0-9]{1,4}$/'],
            'phone' => [
                'required',
                'string',
                'min:6',
                'max:20',
                'regex:/^\+?[0-9\s\-\(\)]{6,20}$/',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $digits = preg_replace('/\D/', '', $this->formatInternationalPhone());
                    if (strlen($digits) < 7 || strlen($digits) > 15) {
                        $fail('Phone / WhatsApp must contain between 7 and 15 digits.');
                    }
                    if (preg_match('/^(\d)\1{6,}$/', $digits)) {
                        $fail('Please enter a valid working mobile or WhatsApp number.');
                    }
                },
            ],
            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                'not_regex:/@(mailinator|tempmail|10minutemail|guerrillamail|yopmail|sharklasers)\./i',
            ],
            'notes' => ['nullable', 'string', 'max:1000', 'not_regex:/(https?:\/\/|www\.)/i'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.regex' => 'Please enter a valid contact name using letters only.',
            'phone.regex' => 'Enter a valid mobile or WhatsApp number.',
            'email.email' => 'Please enter a valid email address with an active domain.',
            'email.not_regex' => 'Disposable email addresses are not accepted.',
            'notes.not_regex' => 'Please remove website URLs from the notes field.',
        ];
    }

    protected function formatInternationalPhone(): string
    {
        $rawPhone = preg_replace('/[^\d+]/', '', trim((string) $this->phone));
        if (str_starts_with($rawPhone, '+')) {
            return $rawPhone;
        }

        $code = '+' . preg_replace('/\D/', '', trim((string) $this->country_code));
        $number = ltrim(preg_replace('/\D/', '', trim((string) $this->phone)), '0');

        return $code . $number;
    }

    public function updated($propertyName): void
    {
        if (array_key_exists($propertyName, $this->rules())) {
            $this->validateOnly($propertyName);
        }
    }

    // Step 1: Capture Name, Phone, Email immediately
    public function saveStepOne(string $sourcePage = 'advertising-sponsorship'): void
    {
        $this->validate([
            'name' => $this->rules()['name'],
            'phone' => $this->rules()['phone'],
            'email' => $this->rules()['email'],
        ]);

        $resolvedFormat = $sourcePage ?: ($this->board ?? 'advertising-sponsorship');

        $lead = new Lead();
        $lead->formato = $resolvedFormat;
        $lead->name = trim($this->name);
        $lead->phone = $this->formatInternationalPhone();
        $lead->email = strtolower(trim($this->email));
        $lead->save();

        $this->leadId = $lead->id;
        $this->step = 2;
    }

    public function selectIntent(string $choice): void
    {
        if (in_array($choice, ['exhibit', 'visit'], true)) {
            $this->intent = $choice;
            $this->category = $choice === 'exhibit' ? 'stall' : 'visitor-pass';
        }
    }

    // Step 2: Capture Exhibit vs Visit Intent
    public function saveStepTwo(): void
    {
        $this->validate([
            'intent' => ['required', Rule::in(['exhibit', 'visit'])],
            'company' => ['nullable', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:100'],
            'notes' => $this->rules()['notes'],
        ]);

        if ($this->leadId) {
            $lead = Lead::find($this->leadId);
            if ($lead) {
                $lead->company_name = $this->company ? trim($this->company) : null;
                $lead->category = trim($this->intent . ' - ' . $this->category);
                $lead->notes = $this->notes ? trim($this->notes) : null;
                $lead->save();
            }
        }

        $this->refreshFreeSpots();
        $this->submitted = true;
    }

    public function selectMembershipTier(string $tier): void
    {
        if ($tier === 'free_first_100' && $this->remainingFreeSpots <= 0) {
            $this->membership_tier = 'paid_founding';
        } else {
            $this->membership_tier = $tier;
        }

        $this->recalculatePricing();
    }

    public function applyCoupon(): void
    {
        $code = strtoupper(trim($this->coupon_code));

        // Define active promo codes (adjust percentages/flat discounts as needed)
        $coupons = [
            'WIE100FREE' => ['type' => 'percent', 'value' => 100, 'label' => '100% Off — Complimentary Founding Pass'],
            'FIRST100'   => ['type' => 'percent', 'value' => 100, 'label' => '100% Off — First 100 Early-Bird Pass'],
            'FOUNDER50'  => ['type' => 'percent', 'value' => 50,  'label' => '50% Off Founding Membership'],
            'WIE2027'    => ['type' => 'flat',    'value' => 1000,'label' => '₹1,000 Instant Partner Discount'],
        ];

        if ($code === '') {
            $this->applied_coupon = null;
            $this->coupon_valid = false;
            $this->coupon_message = 'Enter a promo code to apply discount.';
            $this->recalculatePricing();
            return;
        }

        if (!isset($coupons[$code])) {
            $this->applied_coupon = null;
            $this->coupon_valid = false;
            $this->coupon_message = 'Invalid or expired coupon code.';
            $this->recalculatePricing();
            return;
        }

        $this->applied_coupon = $code;
        $this->coupon_valid = true;
        $this->coupon_message = 'Applied: ' . $coupons[$code]['label'];
        $this->recalculatePricing();
    }

    public function removeCoupon(): void
    {
        $this->reset(['coupon_code', 'applied_coupon', 'coupon_message', 'coupon_valid']);
        $this->recalculatePricing();
    }

    protected function recalculatePricing(): void
    {
        if ($this->membership_tier === 'free_first_100' && $this->remainingFreeSpots > 0) {
            $this->discount_amount = $this->base_amount;
            $this->payable_amount = 0;
            return;
        }

        $discount = 0;
        if ($this->applied_coupon) {
            $coupons = [
                'WIE100FREE' => ['type' => 'percent', 'value' => 100],
                'FIRST100'   => ['type' => 'percent', 'value' => 100],
                'FOUNDER50'  => ['type' => 'percent', 'value' => 50],
                'WIE2027'    => ['type' => 'flat',    'value' => 1000],
            ];

            if (isset($coupons[$this->applied_coupon])) {
                $rule = $coupons[$this->applied_coupon];
                $discount = $rule['type'] === 'percent'
                    ? (int) round(($this->base_amount * $rule['value']) / 100)
                    : (int) $rule['value'];
            }
        }

        $this->discount_amount = min($this->base_amount, max(0, $discount));
        $this->payable_amount = max(0, $this->base_amount - $this->discount_amount);
    }

    // Step 3: Save LinkedIn/Instagram + Founding Membership (Free First 100 or Razorpay Ready)
    public function saveSocialReward(): void
    {
        $this->recalculatePricing();

        $this->validate([
            'linkedin_url' => ['nullable', 'string', 'max:255'],
            'instagram_url' => ['nullable', 'string', 'max:255'],
            'selected_perk' => ['required', Rule::in([
                'founding-membership-all',
                'business-listing',
                'b2b-delegate-meeting',
                'business-coupons',
                'award-nomination-2cat',
            ])],
            'is_influencer' => ['boolean'],
            'influencer_niche' => ['nullable', 'string', 'max:200'],
        ]);

        if (blank($this->linkedin_url) && blank($this->instagram_url)) {
            $this->addError('linkedin_url', 'Please enter at least your LinkedIn or Instagram profile link.');
            return;
        }

        $isFreeClaim = ($this->payable_amount === 0);

        if ($this->leadId) {
            $lead = Lead::find($this->leadId);
            if ($lead) {
                $perkLabels = [
                    'founding-membership-all' => 'Founding Membership (Next 2 Years — All Benefits)',
                    'business-listing' => 'Complimentary Business Listing',
                    'b2b-delegate-meeting' => 'B2B Delegate Meeting Access',
                    'business-coupons' => 'Business Coupons Bundle',
                    'award-nomination-2cat' => 'Award Nomination (2 Categories)',
                ];

                if ($isFreeClaim && $this->membership_tier === 'free_first_100') {
                    $lead->category = 'founding-member-free (' . $this->intent . ')';
                } elseif (!$isFreeClaim) {
                    $lead->category = 'founding-member-razorpay-pending (' . $this->intent . ')';
                }

                $socialSummary = array_filter([
                    'Membership: ' . ($isFreeClaim ? 'FREE (First 100 / 100% Coupon)' : '₹' . $this->payable_amount . ' (Razorpay Pending)'),
                    'Benefit: ' . ($perkLabels[$this->selected_perk] ?? $this->selected_perk),
                    $this->applied_coupon ? 'Coupon: ' . $this->applied_coupon : null,
                    $this->linkedin_url ? 'LinkedIn: ' . trim($this->linkedin_url) : null,
                    $this->instagram_url ? 'Instagram: ' . trim($this->instagram_url) : null,
                    $this->is_influencer ? 'Associated Influencer: YES' . ($this->influencer_niche ? ' (' . trim($this->influencer_niche) . ')' : '') : null,
                ]);

                $existingNotes = $lead->notes ? $lead->notes . "\n---\n" : '';
                $lead->notes = $existingNotes . implode(' | ', $socialSummary);
                $lead->save();
            }
        }

        if ($isFreeClaim) {
            $this->refreshFreeSpots();
            $this->social_saved = true;
            $this->ready_for_razorpay = false;
        } else {
            // Ready for Razorpay Checkout Modal (amount in paise: $this->payable_amount * 100)
            $this->ready_for_razorpay = true;
            $this->dispatch('open-razorpay-checkout', [
                'amount' => $this->payable_amount * 100,
                'currency' => 'INR',
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'lead_id' => $this->leadId,
            ]);
        }
    }

    // Hook to call after Razorpay handler returns razorpay_payment_id
    public function confirmRazorpayPayment(string $paymentId): void
    {
        $this->razorpay_payment_id = $paymentId;

        if ($this->leadId) {
            $lead = Lead::find($this->leadId);
            if ($lead) {
                $lead->category = 'founding-member-paid (' . $this->intent . ')';
                $lead->notes = ($lead->notes ? $lead->notes . "\n" : '') . 'Razorpay Payment ID: ' . $paymentId . ' | Paid: ₹' . $this->payable_amount;
                $lead->save();
            }
        }

        $this->ready_for_razorpay = false;
        $this->social_saved = true;
    }

    public function resetForm(): void
    {
        $this->reset([
            'name', 'phone', 'email', 'intent', 'company', 'notes',
            'leadId', 'submitted', 'linkedin_url', 'instagram_url',
            'is_influencer', 'influencer_niche', 'social_saved',
            'ready_for_razorpay', 'razorpay_payment_id',
            'coupon_code', 'applied_coupon', 'coupon_message', 'coupon_valid',
        ]);
        $this->country_code = '+91';
        $this->category = 'stall';
        $this->selected_perk = 'founding-membership-all';
        $this->step = 1;
        $this->refreshFreeSpots();
    }

    public function render()
    {
        return view('livewire.business-form')->layout('layouts.front');
    }
}