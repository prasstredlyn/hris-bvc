<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'user_id', 'shift_schedule_id',
        'clock_in', 'clock_out',
        'selfie_in', 'selfie_out',
        'lat_in', 'lon_in', 'lat_out', 'lon_out',
        'late_minutes', 'note', 'is_emergency',
    'emergency_reason',
    'emergency_by',
    ];

    protected $casts = [
        'clock_in' => 'datetime',
        'clock_out' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schedule()
    {
        return $this->belongsTo(ShiftSchedule::class, 'shift_schedule_id');
    }

    // Relasi ke admin yang melakukan absen darurat
public function emergencyBy()
{
    return $this->belongsTo(User::class, 'emergency_by');
}
}