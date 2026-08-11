<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'tagline', 'description', 'vision',
        'mission', 'contact_email', 'phone', 'address', 'logo',
    ];
}
