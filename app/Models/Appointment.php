<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    public const TIME_SLOTS = [
        '06:00 AM', '07:00 AM', '08:00 AM', '09:00 AM', '10:00 AM', '11:00 AM',
        '12:00 PM', '01:00 PM', '02:00 PM', '03:00 PM', '04:00 PM', '05:00 PM',
        '06:00 PM', '07:00 PM', '08:00 PM', '09:00 PM', '10:00 PM',
    ];

    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'preferred_date',
        'preferred_time',
        'prescriber_id',
        'reason',
    ];

    protected $casts = [
        'preferred_date' => 'date',
    ];

    public function prescriber()
    {
        return $this->belongsTo(Prescriber::class);
    }
}
