<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'company_name',
        'about',
        'history',
        'vision',
        'mission',
        'address',
        'phone',
        'email',
        'logo',
    ];
}