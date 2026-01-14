<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Provider extends Model
{
    use HasFactory;

    protected $fillable = ['name'];  // Campos que se pueden llenar masivamente

    // Relaciones one-to-many
    public function incomes()
    {
        return $this->hasMany(Income::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    // Accesor para total ingresos (con filtro opcional)
    public function getTotalIncomesAttribute($filters = [])
    {
        $query = $this->incomes();
        if (isset($filters['start_date']) && isset($filters['end_date'])) {
            $query->whereBetween('date', [$filters['start_date'], $filters['end_date']]);
        }
        return $query->sum('amount');
    }

    // Accesor para gastos
    public function getTotalExpensesAttribute($filters = [])
    {
        $query = $this->expenses();
        if (isset($filters['start_date']) && isset($filters['end_date'])) {
            $query->whereBetween('date', [$filters['start_date'], $filters['end_date']]);
        }
        return $query->sum('amount');
    }

    // Utilidad bruta
    public function getUtilidadAttribute($filters = [])
    {
        return $this->totalIncomes($filters) - $this->totalExpenses($filters);
    }
}
