<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeHourlyRate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $users = User::role('employee')
            ->when($request->search, fn($q) => $q->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('employee_code', 'like', '%'.$request->search.'%'))
            ->with('manager', 'latestHourlyRate')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.employees.index', compact('users'));
    }

    public function create()
    {
        $managers = User::role('manager')->orderBy('name')->get();
        return view('admin.employees.create', compact('managers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users',
            'password'         => 'required|min:6',
            'employee_code'    => 'required|unique:users',
            'manager_id'       => 'nullable|exists:users,id',
            'weekly_off_day'   => 'nullable|integer|min:0|max:6',
            'position'         => 'nullable|string|max:50',
            'monthly_salary'   => 'nullable|numeric|min:0',
            'hourly_rate'      => 'nullable|numeric|min:0',
            // Kolom profil baru
            'phone'            => 'nullable|string|max:20',
            'address'          => 'nullable|string',
            'birth_date'       => 'nullable|date',
            'gender'           => 'nullable|in:L,P',
            'profile_photo'    => 'nullable|image|max:2048',
            'join_date'        => 'nullable|date',
            'employment_status'=> 'nullable|in:Tetap,Kontrak,Magang,Resign',
        ]);

        // Tentukan tarif per jam
        $hourlyRate = null;
        if (!empty($validated['monthly_salary'])) {
            $hourlyRate = round($validated['monthly_salary'] / 208);
        } elseif (!empty($validated['hourly_rate'])) {
            $hourlyRate = $validated['hourly_rate'];
        } else {
            return back()->withInput()->withErrors(['monthly_salary' => 'Harus diisi gaji bulanan atau tarif per jam.']);
        }

        // Upload foto profil
        $profilePhotoPath = null;
        if ($request->hasFile('profile_photo')) {
            $profilePhotoPath = $request->file('profile_photo')->store('profiles', 'public');
        }

        $user = User::create([
            'name'             => $validated['name'],
            'email'            => $validated['email'],
            'password'         => Hash::make($validated['password']),
            'employee_code'    => $validated['employee_code'],
            'manager_id'       => $validated['manager_id'] ?: null,
            'weekly_off_day'   => $validated['weekly_off_day'] !== '' ? $validated['weekly_off_day'] : null,
            'position'         => $validated['position'] ?? null,
            'monthly_salary'   => $validated['monthly_salary'] ?? null,
            // Profil baru
            'phone'            => $validated['phone'] ?? null,
            'address'          => $validated['address'] ?? null,
            'birth_date'       => $validated['birth_date'] ?? null,
            'gender'           => $validated['gender'] ?? null,
            'profile_photo'    => $profilePhotoPath,
            'join_date'        => $validated['join_date'] ?? null,
            'employment_status'=> $validated['employment_status'] ?? 'Tetap',
        ]);
        $user->assignRole('employee');

        if ($validated['position'] === 'Supervisor') {
            $user->assignRole('manager');
        }

        EmployeeHourlyRate::create([
            'user_id'       => $user->id,
            'hourly_rate'   => $hourlyRate,
            'effective_date'=> now()->startOfMonth(),
        ]);

        return redirect()->route('admin.employees.index')
            ->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(User $employee)
    {
        $managers = User::role('manager')->orderBy('name')->get();
        $rate = $employee->latestHourlyRate;
        return view('admin.employees.edit', compact('employee', 'managers', 'rate'));
    }

    public function update(Request $request, User $employee)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email,' . $employee->id,
            'password'         => 'nullable|min:6',
            'employee_code'    => 'required|unique:users,employee_code,' . $employee->id,
            'manager_id'       => 'nullable|exists:users,id',
            'weekly_off_day'   => 'nullable|integer|min:0|max:6',
            'position'         => 'nullable|string|max:50',
            'monthly_salary'   => 'nullable|numeric|min:0',
            'hourly_rate'      => 'nullable|numeric|min:0',
            // Kolom profil baru
            'phone'            => 'nullable|string|max:20',
            'address'          => 'nullable|string',
            'birth_date'       => 'nullable|date',
            'gender'           => 'nullable|in:L,P',
            'profile_photo'    => 'nullable|image|max:2048',
            'join_date'        => 'nullable|date',
            'employment_status'=> 'nullable|in:Tetap,Kontrak,Magang,Resign',
        ]);

        // Tentukan tarif per jam
        $hourlyRate = null;
        if (!empty($validated['monthly_salary'])) {
            $hourlyRate = round($validated['monthly_salary'] / 208);
        } elseif (!empty($validated['hourly_rate'])) {
            $hourlyRate = $validated['hourly_rate'];
        } else {
            return back()->withInput()->withErrors(['monthly_salary' => 'Harus diisi gaji bulanan atau tarif per jam.']);
        }

        // Upload foto profil (jika ada)
        if ($request->hasFile('profile_photo')) {
            $validated['profile_photo'] = $request->file('profile_photo')->store('profiles', 'public');
        } else {
            unset($validated['profile_photo']);
        }

        // Password
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $employee->update($validated);

        // Update role jika posisi berubah
        if ($validated['position'] === 'Supervisor') {
            if (!$employee->hasRole('manager')) {
                $employee->assignRole('manager');
            }
        } else {
            if ($employee->hasRole('manager') && $employee->position !== 'Supervisor') {
                $employee->removeRole('manager');
            }
        }

        // Update tarif jika berbeda
        $currentRate = $employee->latestHourlyRate;
        if (!$currentRate || $currentRate->hourly_rate != $hourlyRate) {
            EmployeeHourlyRate::create([
                'user_id'       => $employee->id,
                'hourly_rate'   => $hourlyRate,
                'effective_date'=> now(),
            ]);
        }

        return redirect()->route('admin.employees.index')
            ->with('success', 'Data karyawan diperbarui.');
    }


    public function show(User $employee)
{
    // Pastikan user adalah karyawan (role employee)
    if (!$employee->hasRole('employee')) {
        abort(404);
    }

    $employee->load('manager', 'latestHourlyRate');

    return view('admin.employees.show', compact('employee'));
}



    public function destroy(User $employee)
    {
        $employee->delete();
        return redirect()->route('admin.employees.index')
            ->with('success', 'Karyawan dihapus.');
    }
}