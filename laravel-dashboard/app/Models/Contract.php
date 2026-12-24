<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'contract_number', 'property_id', 'tenant_id', 'start_date',
        'end_date', 'rent_amount', 'deposit_amount', 'payment_day',
        'status', 'terms'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'rent_amount' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getDurationMonthsAttribute(): int
    {
        return $this->start_date->diffInMonths($this->end_date);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->end_date->isPast();
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($contract) {
            if (empty($contract->contract_number)) {
                $year = date('Y');
                $count = static::whereYear('created_at', $year)->count() + 1;
                $contract->contract_number = "CONT-{$year}-" . str_pad($count, 4, '0', STR_PAD_LEFT);
            }
        });

        // Quand un contrat devient actif, mettre à jour le statut de la propriété
        static::saved(function ($contract) {
            if ($contract->status === 'actif') {
                $contract->property()->update(['status' => 'loué']);
            } elseif (in_array($contract->status, ['terminé', 'résilié'])) {
                $contract->property()->update(['status' => 'disponible']);
            }
        });
    }
}
