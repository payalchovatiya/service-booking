<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'name',
        'description',
        'price',
        'status',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function canTransitionTo(string $nextStatus): bool
    {
        $allowedTransitions = [
            self::STATUS_DRAFT => [self::STATUS_PUBLISHED],
            self::STATUS_PUBLISHED => [self::STATUS_ARCHIVED],
            self::STATUS_ARCHIVED => [self::STATUS_DRAFT],
        ];

        return in_array($nextStatus, $allowedTransitions[$this->status] ?? [], true);
    }
}
