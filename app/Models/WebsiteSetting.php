<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
     protected $table = 'website';  // <-- specify your custom table name here

    protected $fillable = [
        'logo', 'email1', 'email2', 'phone1', 'phone2', 'address', 'registration_number', 'footer_text',
    ];
}
