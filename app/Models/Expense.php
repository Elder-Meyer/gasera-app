<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = ['provider_id', 'amount', 'concept', 'date', 'description'];

    // Relación many-to-one
    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }
}
