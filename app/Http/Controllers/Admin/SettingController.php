<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name'      => 'required|string|max:100',
            'developer_name'    => 'required|string|max:50',
            'app_name'          => 'required|string|max:50',
            'company_address'   => 'nullable|string',
            'logo'              => 'nullable|image|max:1024',
            // Pengaturan absensi
            'late_tolerance'    => 'required|integer|min:0|max:60',
            'gps_radius'        => 'required|integer|min:10|max:500',
            'center_lat'        => 'required|string',
            'center_lon'        => 'required|string',
            'require_selfie_out'=> 'nullable|boolean',
            'require_gps'       => 'nullable|boolean',
            // Pengaturan gaji
            'overtime_rate'     => 'required|numeric|min:1.0|max:3.0',
            'max_overtime_hours'=> 'required|integer|min:0|max:12',
        ]);

        // Logo upload
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logo', 'public');
            Setting::updateOrCreate(['key' => 'logo'], ['value' => $path]);
        }

        // Simpan semua field sebagai settings
        foreach ($validated as $key => $value) {
            if ($key === 'logo') continue; // sudah di-handle di atas
            // Checkbox yang tidak dicentang tidak ada di request, jadi set ke '0'
            if (in_array($key, ['require_selfie_out', 'require_gps']) && !$request->has($key)) {
                $value = '0';
            }
            Setting::updateOrCreate(['key' => $key], ['value' => $value ?? '']);
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}