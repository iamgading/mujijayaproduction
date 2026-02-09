<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'price',
        'description',
        'short_description',
        'specifications',
        'features',
        'image',
        'is_active',
        'is_featured',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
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
        // $productLink removed as requested
        
        $message = "Halo Muji Jaya, saya tertarik dengan produk *{$productName}*.\n\nMohon informasi lebih lanjut mengenai harga dan pemesanan.";
        
        return "https://wa.me/{$phone}?text=" . urlencode($message);
    }
}
