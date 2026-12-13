<?php

namespace App\Models;

use Database\Factories\WorkerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable(['user_id', 'city', 'max_hours_per_week'])]
class Worker extends Model
{
    /** @use HasFactory<WorkerFactory> */
    use HasFactory;

    private const TRUSTED_MIN_RATINGS = 5;

    private const TRUSTED_MIN_AVERAGE = 4.5;

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsToMany<Skill, $this> */
    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class);
    }

    /** @return HasMany<Availability, $this> */
    public function availabilities(): HasMany
    {
        return $this->hasMany(Availability::class);
    }

    /** @return HasMany<Invitation, $this> */
    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    /** @return HasMany<Booking, $this> */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /** @return HasManyThrough<Rating, Booking, $this> */
    public function ratings(): HasManyThrough
    {
        return $this->hasManyThrough(Rating::class, Booking::class);
    }

    /** Returns null when nobody has rated this worker yet. */
    public function averageRating(): ?float
    {
        $average = $this->ratings()->avg('stars');

        return $average === null ? null : (float) $average;
    }

    public function isTrusted(): bool
    {
        return $this->ratings()->count() >= self::TRUSTED_MIN_RATINGS
            && $this->averageRating() >= self::TRUSTED_MIN_AVERAGE;
    }
}
