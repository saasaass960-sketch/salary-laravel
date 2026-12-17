<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmpSalary extends Model
{
    protected $table = 'empSalary';

    protected $fillable = ['empID', 'salaryMonthID', 'salaryAmount'];

    protected $casts = ['salaryAmount' => 'decimal:2'];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'empID');
    }

    public function month(): BelongsTo
    {
        return $this->belongsTo(SalaryMonth::class, 'salaryMonthID');
    }
}
