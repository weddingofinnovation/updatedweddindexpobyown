<?php

namespace App\Livewire;

use Livewire\Component;

class AboutComponent extends Component
{
    public $board = null;

    public function mount($board)
    {
      $this->board = $board;
    }

    public function render()
    {
        $seoMap = [
            'advertising-sponsorship' => [
                'title' => 'Advertising & Sponsorship | Wedding India Expo 2027 (5–7 March, Yashobhoomi)',
                'description' => 'Become a sponsor or advertiser at Wedding India Expo 2027 at Yashobhoomi (IICC), New Delhi — Brand Sponsorships, Wedding India TV & Show Magazine.',
                'image' => asset('images/og/advertising-sponsorship.jpg'),
            ],
            'wedding-gift-expo' => [
                'title' => 'Wedding Gift Expo 2027 | Wedding India Expo (5–7 March, Yashobhoomi)',
                'description' => 'Exhibit luxury gift hampers, silverware, brassware & trousseau packaging at Yashobhoomi, New Delhi.',
                'image' => asset('images/og/wedding-gift-expo.jpg'),
            ],
        ];

        $meta = $seoMap[$this->board] ?? [
            'title' => "Wedding India Expo 2027 | India's International Destination Wedding Exhibition",
            'description' => 'Join Wedding India Expo 2027 from 5–7 March 2027 at Yashobhoomi (IICC), Dwarka, New Delhi.',
            'image' => asset('images/wedding-india-expo-2027.jpg'),
        ];

        return view('livewire.about-component')->layout('layouts.front', ['meta' => $meta]);
    }
}
