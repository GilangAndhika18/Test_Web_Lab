<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Publication extends Model
{
    use HasFactory;

    protected $fillable = [
    'title',
    'abstract',
    'publication_type',
    'journal_or_conference_name',
    'publication_year',
    'doi',
    'paper_url',
    'citation_count',
];

    public function publicationAuthors(): HasMany
    {
        return $this->hasMany(PublicationAuthor::class)->orderBy('author_order');
    }

    public function members()
    {
        return $this->belongsToMany(Member::class, 'publication_authors')
                    ->withPivot('author_order')
                    ->orderBy('publication_authors.author_order', 'asc');
    }
}
