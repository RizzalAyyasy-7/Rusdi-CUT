<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class BarberSchedule extends Model
{
    protected $table = 'barber_schedules';

    protected $fillable = [
        'barber_id',
        'schedule_date',
        'start_time',
        'end_time',
        'slot_quota',
        'is_active',
    ];

    protected $casts = [
        'schedule_date' => 'date',
        'start_time' => 'datetime:H:i',
        'is_active' => 'boolean',
    ];

    public function barber()
    {
        return $this->belongsTo(Barber::class);
    }
}
