<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalyticsEvent extends Model
{
    /** The conversion events we record (guide §1). */
    public const TYPES = ['quote_form_submit', 'whatsapp_click', 'phone_click'];

    protected $fillable = [
        'event_type', 'source_page', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }
}
