<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barber extends Model
{
    protected $fillable = [
        'name',
        'specialization',
        'phone',
        'email',
        'status',
        'photo',
    ];

    public function schedules()
    {
        return $this->hasMany(BarberSchedule::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function isOnShiftOn(string $date): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        return $this->schedules
            ->contains(fn ($s) => $s->schedule_date->toDateString() === $date && $s->is_active);
    }

    public function photoUrl(): string
    {
        if ($this->photo && file_exists(public_path($this->photo))) {
            return asset($this->photo);
        }

        return asset('img/barber-' . ((($this->id - 1) % 3) + 1) . '.png');
    }
}
