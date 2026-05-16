<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id', 'model', 'variant', 'year', 'body_type',
        'fuel_type', 'transmission', 'engine_cc', 'color',
        'plate_number', 'chassis_number', 'engine_number',
        'condition', 'purchase_price', 'selling_price',
        'mileage_km', 'status', 'description',
        'model_3d_path', 'thumbnail_path',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function images()
    {
        return $this->hasMany(VehicleImage::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(VehicleImage::class)->where('is_primary', true);
    }

    public function getFullNameAttribute(): string
    {
        return $this->brand->name . ' ' . $this->model . ($this->variant ? ' ' . $this->variant : '');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'tersedia');
    }

    public function scopeFilter($query, array $filters)
    {
        return $query
            ->when($filters['brand'] ?? null, fn($q, $brand) => $q->where('brand_id', $brand))
            ->when($filters['body_type'] ?? null, fn($q, $type) => $q->where('body_type', $type))
            ->when($filters['condition'] ?? null, fn($q, $cond) => $q->where('condition', $cond))
            ->when($filters['status'] ?? null, fn($q, $status) => $q->where('status', $status))
            ->when($filters['search'] ?? null, fn($q, $search) => $q->where(function ($q) use ($search) {
                $q->where('model', 'like', "%{$search}%")
                  ->orWhere('variant', 'like', "%{$search}%")
                  ->orWhere('plate_number', 'like', "%{$search}%");
            }));
    }
}
