<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ReservationStatusEnum;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $book_id
 * @property string $quantity
 * @property string $status
 * @property CarbonImmutable $expires_at
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable $updated_at
 * @property-read User $user
 * @property-read Book $book
 */
final class Reservation extends Model
{
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at && Carbon::parse($this->expires_at)->isPast();
    }

    public function isPending(): bool
    {
        return $this->status === ReservationStatusEnum::PENDING->value;
    }

    public function isConfirmed(): bool
    {
        return $this->status === ReservationStatusEnum::CONFIRMED->value;
    }

    public function isCancelled(): bool
    {
        return $this->status === ReservationStatusEnum::CANCELLED->value;
    }

    public function isActive(): bool
    {
        return $this->status === ReservationStatusEnum::PENDING->value && ! $this->isExpired();
    }
}
