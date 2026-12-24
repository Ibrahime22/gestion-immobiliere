<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Modèle Property - Table principale du système
 * Représente un bien immobilier
 */
class Property extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference', 'title', 'type', 'description', 'address', 'city',
        'postal_code', 'country', 'surface', 'rooms', 'bedrooms',
        'bathrooms', 'floor', 'price', 'rent_amount', 'status',
        'has_parking', 'has_elevator', 'is_furnished', 'image', 'user_id'
    ];

    protected $casts = [
        'surface' => 'decimal:2',
        'price' => 'decimal:2',
        'rent_amount' => 'decimal:2',
        'has_parking' => 'boolean',
        'has_elevator' => 'boolean',
        'is_furnished' => 'boolean',
    ];

    // Relations
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function activeContract()
    {
        return $this->hasOne(Contract::class)->where('status', 'actif');
    }

    public function tenant()
    {
        return $this->hasOneThrough(Tenant::class, Contract::class,
            'property_id', 'id', 'id', 'tenant_id')
            ->where('contracts.status', 'actif');
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status', 'disponible');
    }

    public function scopeRented($query)
    {
        return $query->where('status', 'loué');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Accessors
    public function getFullAddressAttribute(): string
    {
        return "{$this->address}, {$this->city}, {$this->postal_code}";
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'disponible' => 'success',
            'loué'       => 'primary',
            'maintenance'=> 'warning',
            'vendu'      => 'secondary',
            default      => 'light',
        };
    }

    // Boot - génération automatique de référence
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($property) {
            if (empty($property->reference)) {
                $year = date('Y');
                $count = static::whereYear('created_at', $year)->count() + 1;
                $property->reference = "REF-{$year}-" . str_pad($count, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
