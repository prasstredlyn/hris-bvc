<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public $incrementing = false;
    protected $primaryKey = 'key';
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];
    public $timestamps = false;

    /**
     * Ambil value pengaturan berdasarkan key, dengan default opsional.
     */
    public static function getValue(string $key, ?string $default = ''): string
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : ($default ?? '');
    }
}