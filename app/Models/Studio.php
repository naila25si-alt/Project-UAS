<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Studio extends Model
{
    protected $fillable = [
        'name', 'subtitle', 'description', 'capacity', 'features',
        'image', 'color', 'price_per_hour', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'price_per_hour' => 'decimal:2',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function getImageUrlAttribute(): string
    {
        $legacyPhotoPaths = [
            'images/studio-aurora.svg' => 'images/studio-aurora.jpg',
            'images/studio-cozy.svg' => 'images/studio-cozy.jpg',
            'images/studio-creator.svg' => 'images/studio-creator.jpg',
            'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?w=900' => 'images/studio-aurora.jpg',
            'https://images.unsplash.com/photo-1593078166038-6b5c7f9b2c6f?w=900' => 'images/studio-cozy.jpg',
            'https://images.unsplash.com/photo-1590609140263-2b7d4b2e8f4b?w=900' => 'images/studio-creator.jpg',
        ];

        if (isset($legacyPhotoPaths[$this->image])) {
            return asset($legacyPhotoPaths[$this->image]);
        }

        if (! $this->image) {
            return asset('images/studio-creator.jpg');
        }

        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        return Storage::disk('public')->url($this->image);
    }
}
