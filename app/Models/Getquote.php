<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Getquote extends Model
{
    //
    protected $fillable = [
        'name',
        'email',
        'contact_number',
        'message_subject',
        'district',
        'product',
        'preferred_timeline',
        'message',
    ];
}
