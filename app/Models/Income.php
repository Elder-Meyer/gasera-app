<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    use HasFactory;

    protected $fillable = ['provider_id', 'amount', 'concept', 'date', 'description'];

    protected $casts = [
        'date' => 'date:Y-m-d',  // o 'datetime' si incluye hora
        'amount' => 'decimal:2',
    ];

    // Relación many-to-one
    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    public function scopeFilterByDate($query, $start, $end)
    {
        return $query->whereBetween('date', [$start, $end]);
    }

    public function scopeFilterByProvider($query, $providerId)
    {
        return $query->where('provider_id', $providerId);
    }
}
