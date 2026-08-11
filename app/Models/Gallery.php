<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = ['activity_id', 'title', 'description'];

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(GalleryImage::class);
    }
}
