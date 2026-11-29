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

    // Contact & Lead Fields
    public string $name = '';
    public string $country_code = '+91';
    public string $phone = '';
    public string $email = '';

    // Step 2 / Exhibition Fields
    public string $intent = ''; // 'exhibit' or 'visit'
    public string $company = '';
    public string $category = 'stall';
    public string $booth_size = 'Turnkey Booth (Starting ₹65,000)';
    public ?string $notes = null;

    public bool $submitted = false;

    // Thank You Screen: Instagram / LinkedIn + Share Post for 10 B2B Meetings & 2-Year Expertise Listing
    public string $social_link = '';
    public string $social_platform = 'instagram'; // 'instagram' or 'linkedin'
    public string $expertise_area = '';
    public string $selected_benefit = '10-b2b-meetings-and-2yr-expertise';
    public bool $shared_post_confirmed = false;
    public bool $social_submitted = false;

    public function mount($board = null): void
    {
        $this->board = $board;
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

    // Step 1: Name, Phone, Email
    public function saveStepOne(string $sourcePage = 'first-step-inquiry'): void
    {
        $this->validate([
            'name' => $this->rules()['name'],
            'phone' => $this->rules()['phone'],
            'email' => $this->rules()['email'],
        ]);

        $resolvedFormat = $sourcePage ?: ($this->board ?? 'first-step-inquiry');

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

    // Step 2: Exhibit vs Visit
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
                $lead->intent = trim($this->intent);
                $lead->notes = $this->notes ? trim($this->notes) : null;
                $lead->save();
            }
        }

        $this->submitted = true;
    }

    // Thank You Action: Save Instagram/LinkedIn Link + WIE Share + 10 B2B Meetings & 2-Year Expertise Listing
    public function saveSocialConnect(): void
    {
        $this->validate([
            'social_platform' => ['required', Rule::in(['instagram', 'linkedin'])],
            'social_link' => ['required', 'string', 'min:3', 'max:255'],
            'expertise_area' => ['nullable', 'string', 'max:200'],
            'selected_benefit' => ['required', Rule::in([
                '10-b2b-meetings-and-2yr-expertise',
                '10-b2b-meetings',
                '2yr-expertise-listing',
            ])],
            'shared_post_confirmed' => ['accepted'],
        ], [
            'social_link.required' => 'Please share your Instagram or LinkedIn profile link.',
            'shared_post_confirmed.accepted' => 'Please confirm you are sharing a post about Wedding India Expo 2027.',
        ]);

        if ($this->leadId) {
            $lead = Lead::find($this->leadId);
            if ($lead) {
                $benefitLabels = [
                    '10-b2b-meetings-and-2yr-expertise' => '10 B2B Meetings + Expertise Listing (Next 2 Years)',
                    '10-b2b-meetings' => '10 B2B Meetings',
                    '2yr-expertise-listing' => 'Listing Your Expertise (Next 2 Years)',
                ];

                $summary = array_filter([
                    'Social (' . strtoupper($this->social_platform) . '): ' . trim($this->social_link),
                    'Benefit: ' . ($benefitLabels[$this->selected_benefit] ?? $this->selected_benefit),
                    $this->expertise_area ? 'Expertise: ' . trim($this->expertise_area) : null,
                    'WIE Share: Confirmed',
                ]);

                $existingNotes = $lead->notes ? $lead->notes . "\n---\n" : '';
                $lead->notes = $existingNotes . implode(' | ', $summary);
                $lead->save();
            }
        }

        $this->social_submitted = true;
    }

    // Legacy Single-Step Submit (Preserved for Other Expo Pages)
    public function subBmitweddinggiftexpo(?string $format = null): void
    {
        $this->validate();

        $resolvedFormat = $format ?: ($this->board ?? 'wedding-gift-expo');

        $getdetails = new Lead();
        $getdetails->formato = $resolvedFormat;
        $getdetails->name = trim($this->name);
        $getdetails->company_name = trim($this->company);
        $getdetails->phone = $this->formatInternationalPhone();
        $getdetails->email = strtolower(trim($this->email));
        $getdetails->category = trim($this->category);
        $getdetails->booth_size = trim($this->booth_size);
        $getdetails->notes = $this->notes ? trim($this->notes) : null;
        $getdetails->save();

        $this->reset(['name', 'company', 'phone', 'email', 'notes']);
        $this->country_code = '+91';
        $this->category = 'Luxury Gift Hampers & Trousseau Packaging';
        $this->booth_size = 'Turnkey Booth (Starting ₹65,000)';
        $this->submitted = true;
    }

    public function resetForm(): void
    {
        $this->reset([
            'name', 'phone', 'email', 'intent', 'company', 'notes',
            'leadId', 'submitted', 'social_link', 'expertise_area',
            'shared_post_confirmed', 'social_submitted',
        ]);
        $this->country_code = '+91';
        $this->category = 'stall';
        $this->social_platform = 'instagram';
        $this->selected_benefit = '10-b2b-meetings-and-2yr-expertise';
        $this->step = 1;
    }

    public function render()
    {
        return view('livewire.business-form')->layout('layouts.front');
    }
}