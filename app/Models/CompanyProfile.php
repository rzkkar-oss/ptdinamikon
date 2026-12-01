<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = ['name', 'tagline', 'description', 'vision', 'mission', 'address', 'phone', 'email', 'whatsapp'];
}
