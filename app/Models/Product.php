<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'image',
        'category',
        'brand',
        'is_featured',
        'rating',
        'sold_count'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean'
    ];

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    // ======== TAMBAHKAN METHOD INI ========
    public function getImageUrlAttribute()
    {
        // Jika ada gambar di database
        if ($this->image) {
            // Cek apakah gambar ada di storage
            if (file_exists(storage_path('app/public/' . $this->image))) {
                return asset('storage/' . $this->image);
            }
            
            // Cek apakah gambar ada di public/images
            if (file_exists(public_path('images/products/' . $this->image))) {
                return asset('images/products/' . $this->image);
            }
            
            // Jika path adalah URL lengkap
            if (filter_var($this->image, FILTER_VALIDATE_URL)) {
                return $this->image;
            }
        }
        
        // Jika tidak ada gambar, gunakan placeholder berdasarkan kategori
        $placeholders = [
            'laptop' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=300&h=200&fit=crop',
            'smartphone' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=300&h=200&fit=crop',
            'audio' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=300&h=200&fit=crop',
            'televisi' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?w=300&h=200&fit=crop',
            'monitor' => 'https://images.unsplash.com/photo-1593640408182-31c70c8268f5?w=300&h=200&fit=crop',
            'aksesoris' => 'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w-300&h=200&fit=crop',
            'tablet' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=300&h=200&fit=crop',
            'wearable' => 'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?w=300&h=200&fit=crop',
            'gaming' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=300&h=200&fit=crop',
        ];
        
        $category = strtolower($this->category);
        return $placeholders[$category] ?? 'https://images.unsplash.com/photo-1556656793-08538906a9f8?w=300&h=200&fit=crop';
    }
    
    // Method untuk thumbnail
    public function getThumbnailUrlAttribute()
    {
        if ($this->image) {
            if (file_exists(storage_path('app/public/' . $this->image))) {
                return asset('storage/' . $this->image);
            }
        }
        
        // Thumbnail placeholder
        return 'https://via.placeholder.com/100x100/3B82F6/FFFFFF?text=' . substr(urlencode($this->name), 0, 10);
    }
    // ======== END TAMBAHKAN METHOD INI ========

    public function getRatingStarsAttribute()
    {
        $stars = '';
        $fullStars = floor($this->rating);
        $halfStar = ($this->rating - $fullStars) >= 0.5;
        
        for ($i = 0; $i < $fullStars; $i++) {
            $stars .= '<i class="fas fa-star text-warning"></i>';
        }
        
        if ($halfStar) {
            $stars .= '<i class="fas fa-star-half-alt text-warning"></i>';
            $fullStars++;
        }
        
        for ($i = $fullStars; $i < 5; $i++) {
            $stars .= '<i class="far fa-star text-warning"></i>';
        }
        
        return $stars;
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }
}