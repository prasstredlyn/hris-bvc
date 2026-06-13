<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'employee_code',
        'manager_id',
        'weekly_off_day',
        'position',
        'monthly_salary',
        // 7 kolom profil baru
        'phone',
        'address',
        'birth_date',
        'gender',
        'profile_photo',
        'join_date',
        'employment_status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'birth_date'        => 'date',
            'join_date'         => 'date',
        ];
    }

    // Relasi ke manajer
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    // Relasi ke bawahan (untuk manajer)
    public function subordinates()
    {
        return $this->hasMany(User::class, 'manager_id');
    }

    // Relasi ke jadwal
    public function schedules()
    {
        return $this->hasMany(ShiftSchedule::class);
    }

    // Relasi ke absensi
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // Tarif per jam terbaru
    public function latestHourlyRate()
    {
        return $this->hasOne(EmployeeHourlyRate::class)->latestOfMany('effective_date');
    }
}