<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    // The table is leads_inquiries; the model reads better as Inquiry.
    protected $table = 'leads_inquiries';

    /** Statuses an inquiry moves through in the admin inbox. */
    public const STATUSES = ['new', 'contacted', 'won', 'lost'];

    protected $fillable = [
        'name', 'email', 'phone', 'company', 'budget', 'timeline',
        'services', 'message', 'source_page', 'status',
    ];

    protected $attributes = [
        'status' => 'new',
    ];

    protected function casts(): array
    {
        return [
            'services' => 'array',
        ];
    }
}
