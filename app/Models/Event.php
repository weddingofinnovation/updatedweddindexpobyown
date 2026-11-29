<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'events';

    protected $fillable = [
        'title',
        'slug',
        'event_type',
        'sector',
        'start_date',
        'end_date',
        'venue_name',
        'city',
        'state',
        'country',
        'contact_name',
        'contact_phone',
        'contact_email',
        'website_url',
        'description',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_featured' => 'boolean',
    ];
}
