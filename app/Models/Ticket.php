<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    public const STATUS_PENDING_REVIEW = 'pending_review';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_REJECTED = 'rejected';

    public const PAYMENT_METHODS = [
        'kpay' => [
            'label' => 'KPay',
            'account_name' => 'Event Ticket Marketplace',
            'account_number' => '09 765 432 100',
        ],
        'aya_pay' => [
            'label' => 'AYA Pay',
            'account_name' => 'Event Ticket Marketplace',
            'account_number' => '09 880 221 445',
        ],
        'wave_pay' => [
            'label' => 'Wave Pay',
            'account_name' => 'Event Ticket Marketplace',
            'account_number' => '09 441 778 223',
        ],
    ];

    protected $fillable = [
        'event_id',
        'seat_id',
        'uuid',
        'ticket_code',
        'purchaser_name',
        'purchaser_email',
        'amount_cents',
        'payment_method',
        'payment_reference',
        'payment_screenshot_path',
        'status',
        'submitted_at',
        'confirmed_at',
        'issued_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'issued_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }

    public function getAmountFormattedAttribute(): string
    {
        return '$'.number_format($this->amount_cents / 100, 2);
    }

    public function getStatusLabelAttribute(): string
    {
        return str($this->status)->replace('_', ' ')->title()->toString();
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return static::PAYMENT_METHODS[$this->payment_method]['label'] ?? strtoupper((string) $this->payment_method);
    }

    public function isConfirmed(): bool
    {
        return $this->status === static::STATUS_CONFIRMED;
    }

    public static function paymentMethodOptions(): array
    {
        return static::PAYMENT_METHODS;
    }
}
