<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'short_description',
        'price',
        'image',
        'features',
        'specifications',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'specifications' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getImageUrlAttribute(): string
    {
        if (!$this->image) {
            return asset('images/placeholder.svg');
        }

        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        return asset('storage/' . $this->image);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getWhatsappLinkAttribute()
    {
        $phone = config('mujijaya.contact.whatsapp');
        $productName = $this->name;
        $productLink = route('products.show', $this->slug);
        
        $message = "Halo Muji Jaya, saya tertarik dengan produk *{$productName}*.\n\nLink: {$productLink}\n\nMohon informasi lebih lanjut mengenai harga dan pemesanan.";
        
        return "https://wa.me/{$phone}?text=" . urlencode($message);
    }
}
