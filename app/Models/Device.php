<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    public const OK = 'سليم';
    public const REPAIR = 'قيد الصيانة';
    public const STATUSES = [self::OK, 'معطل', self::REPAIR];

    protected $fillable = ['code', 'name', 'category', 'quantity', 'status', 'place'];

    protected $casts = ['quantity' => 'integer'];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    // عدد القطع المعارة ولم ترجع بعد
    public function loanedQuantity(?int $exceptLoanId = null): int
    {
        return (int) $this->loans()
            ->whereNull('returned_at')
            ->when($exceptLoanId, fn ($query) => $query->whereKeyNot($exceptLoanId))
            ->sum('quantity');
    }
}
