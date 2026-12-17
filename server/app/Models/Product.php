<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_name',
        'description',
        'specifications',
        'price',
        'stock',
        'category',
        'picture_path',
    ];

    protected $appends = [
        'image_url',
        'formatted_price',
        'specifications_list',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function getImageUrlAttribute(): string
    {
        if (!$this->picture_path) {
            return asset('images/products/placeholder.svg');
        }

        if (str_starts_with($this->picture_path, 'http://') || str_starts_with($this->picture_path, 'https://')) {
            return $this->picture_path;
        }

        $relativePath = ltrim($this->picture_path, '/');

        if (!str_starts_with($relativePath, 'images/')) {
            $relativePath = 'images/products/' . $relativePath;
        }

        return asset($relativePath);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getSpecificationsListAttribute(): array
    {
        if (!$this->specifications) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->specifications))));
    }
}
