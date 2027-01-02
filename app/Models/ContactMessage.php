<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A question sent from the public contact form
 */
class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'message',
    ];
}
