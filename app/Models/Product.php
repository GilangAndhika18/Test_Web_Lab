<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'description', 'category',
        'image', 'product_url', 'repository_url', 'status',
    ];

    public function contributors(): HasMany
    {
        return $this->hasMany(ProductContributor::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'product_contributors')
                    ->withPivot('role');
    }
}
