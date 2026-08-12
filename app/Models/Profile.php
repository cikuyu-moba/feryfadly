<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'title',
        'photo_path',
        'about_me',
        'instagram_url',
        'company_url',
        'email',
        'phone',
        'office_address'
    ];
}
