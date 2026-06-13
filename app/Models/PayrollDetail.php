<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollDetail extends Model
{
    protected $fillable = [
        'user_id',
        'payroll_period_id',
        'total_worked_minutes',
        'total_late_minutes',
        'hourly_rate',
        'gross_amount',
        'deduction_amount',
        'bonus_amount',
        'overtime_minutes',
        'overtime_amount',
        'net_amount',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function period()
    {
        return $this->belongsTo(PayrollPeriod::class, 'payroll_period_id');
    }

    public function bonuses()
    {
        return $this->hasMany(Bonus::class, 'payroll_detail_id');
    }
}