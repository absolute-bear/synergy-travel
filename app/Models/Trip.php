<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'location_name',
        'latitude',
        'longitude',
        'cost_rub',
        'rating_transport',
        'rating_safety',
        'rating_population',
        'rating_vegetation',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'cost_rub' => 'integer',
            'rating_transport' => 'integer',
            'rating_safety' => 'integer',
            'rating_population' => 'integer',
            'rating_vegetation' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isOwnedBy(?User $user): bool
    {
        return $user !== null && $user->id === $this->user_id;
    }

    public function mapUrl(): string
    {
        return 'https://www.openstreetmap.org/?mlat='.$this->latitude
            .'&mlon='.$this->longitude.'#map=12/'.$this->latitude.'/'.$this->longitude;
    }

    public function averageRating(): float
    {
        return round((
            $this->rating_transport
            + $this->rating_safety
            + $this->rating_population
            + $this->rating_vegetation
        ) / 4, 1);
    }
}
