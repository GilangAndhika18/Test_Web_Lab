<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'summary', 'content',
        'banner_image', 'activity_date', 'location',
    ];

    protected $casts = [
        'activity_date' => 'date',
    ];

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }
}
