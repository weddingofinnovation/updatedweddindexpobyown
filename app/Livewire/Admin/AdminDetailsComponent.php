<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Event;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminDetailsComponent extends Component
{
    public $board = null;
    public string $title = '';
    public string $event_type = 'B2B Trade Exhibition';
    public string $sector = '';
    public string $start_date = '';
    public string $end_date = '';

    // Venue & Location
    public string $venue_name = '';
    public string $city = '';
    public string $state = '';
    public string $country = 'India';

    // Organizer Contact Details
    public string $contact_name = '';
    public string $country_code = '+91';
    public string $contact_phone = '';
    public string $contact_email = '';
    public string $website_url = '';

    public string $description = '';
    public bool $is_featured = false;
    public string $status = 'published';
    public bool $saved = false;

    public function mount($board)
    {
        $this->board = $board;
    }
    
    protected function formatInternationalPhone(): string
    {
        $rawPhone = preg_replace('/[^\d+]/', '', trim($this->contact_phone));
        if (str_starts_with($rawPhone, '+')) {
            return $rawPhone;
        }

        $code = '+' . preg_replace('/\D/', '', trim($this->country_code));
        $number = ltrim(preg_replace('/\D/', '', trim($this->contact_phone)), '0');

        return $code . $number;
    }

    public function saveEvent(): void
    {
        $this->validate([
            'title' => ['required', 'string', 'min:3', 'max:200'],
            'event_type' => ['required', 'string', Rule::in([
                'B2B Trade Exhibition',
                'Consumer & Trade Expo',
                'Conference & Summit',
                'Regional Roadshow',
                'Industry Awards & Gala',
                'Buyer-Seller Meet',
            ])],
            'sector' => ['nullable', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'venue_name' => ['required', 'string', 'min:2', 'max:200'],
            'city' => ['required', 'string', 'min:2', 'max:100'],
            'state' => ['required', 'string', 'min:2', 'max:100'],
            'country' => ['required', 'string', 'min:2', 'max:100'],
            'contact_name' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\.\-\']+$/u'],
            'country_code' => ['required', 'string', 'regex:/^\+[0-9]{1,4}$/'],
            'contact_phone' => ['required', 'string', 'min:6', 'max:20', 'regex:/^\+?[0-9\s\-\(\)]{6,20}$/'],
            'contact_email' => ['required', 'string', 'email:rfc,dns', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'is_featured' => ['boolean'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        // Generate unique slug
        $baseSlug = Str::slug($this->title);
        $slug = $baseSlug;
        $counter = 1;
        while (Event::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        Event::create([
            'title' => trim($this->title),
            'slug' => $slug,
            'event_type' => $this->event_type,
            'sector' => $this->sector ? trim($this->sector) : null,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'venue_name' => trim($this->venue_name),
            'city' => trim($this->city),
            'state' => trim($this->state),
            'country' => trim($this->country),
            'contact_name' => trim($this->contact_name),
            'contact_phone' => $this->formatInternationalPhone(),
            'contact_email' => strtolower(trim($this->contact_email)),
            'website_url' => $this->website_url ? trim($this->website_url) : null,
            'description' => $this->description ? trim($this->description) : null,
            'is_featured' => $this->is_featured,
            'status' => $this->status,
        ]);

        $this->reset([
            'title', 'sector', 'start_date', 'end_date',
            'venue_name', 'city', 'state',
            'contact_name', 'contact_phone', 'contact_email',
            'website_url', 'description', 'is_featured',
        ]);
        $this->event_type = 'B2B Trade Exhibition';
        $this->country = 'India';
        $this->country_code = '+91';
        $this->status = 'published';
        $this->saved = true;
    }

    public function render()
    {
        return view('livewire.admin.admin-details-component')->layout('layouts.front');
    }
}
