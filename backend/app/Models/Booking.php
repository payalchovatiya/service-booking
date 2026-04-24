<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'service_id',
        'customer_name',
        'customer_email',
        'notes',
        'status',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function canTransitionTo(string $nextStatus): bool
    {
        if ($this->status !== self::STATUS_PENDING) {
            return false;
        }

        return in_array($nextStatus, [self::STATUS_ACCEPTED, self::STATUS_REJECTED], true);
    }
}
