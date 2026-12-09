<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasis';

    protected $fillable = [
        'user_id',
        'barber_id',
        'service_id',
        'reservation_date',
        'time_slot',
        'status',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function barber()
    {
        return $this->belongsTo(Barber::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'reservation_product', 'reservasi_id', 'product_id')
            ->withPivot(['quantity', 'unit_price'])
            ->withTimestamps();
    }
}
