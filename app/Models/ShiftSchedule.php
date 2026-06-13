<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftSchedule extends Model
{
    protected $fillable = ['user_id', 'shift_id', 'date', 'is_day_off'];

    protected $casts = ['date' => 'date', 'is_day_off' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function attendance()
{
    return $this->hasOne(Attendance::class, 'shift_schedule_id');
}
}