<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'venue',
        'starts_at',
        'ends_at',
        'ticket_price_cents',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function seats()
    {
        return $this->hasMany(Seat::class)->orderBy('row')->orderBy('number');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
