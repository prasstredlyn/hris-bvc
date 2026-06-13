<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeHourlyRate extends Model
{
    protected $fillable = ['user_id', 'hourly_rate', 'effective_date'];

    protected $casts = ['effective_date' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}