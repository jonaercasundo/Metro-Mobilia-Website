<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $fillable = [
        'division',
        'section',
        'eyebrow',
        'heading',
        'description',
        'supporting_text',
        'image_path',
        'image_alt',
        'items',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
        ];
    }
}
