<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'device_id', 'borrower_name', 'student_id',
        'quantity', 'loan_date', 'due_date', 'returned_at',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'loan_date' => 'date',
        'due_date' => 'date',
        'returned_at' => 'date',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    // الإعارات التي لم ترجع
    public function scopeActive($query)
    {
        return $query->whereNull('returned_at');
    }

    // الحالة: $loan->status
    public function getStatusAttribute(): string
    {
        if ($this->returned_at) {
            return 'تم الإرجاع';
        }

        return $this->due_date->lt(today()) ? 'متأخر' : 'معار';
    }
}
