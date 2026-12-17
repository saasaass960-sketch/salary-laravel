<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryMonth extends Model
{
    protected $table = 'salaryMonths';

    protected $fillable = ['monthName', 'openned'];

    protected $casts = ['openned' => 'boolean'];

    public function salaries(): HasMany
    {
        return $this->hasMany(EmpSalary::class, 'salaryMonthID');
    }
}
