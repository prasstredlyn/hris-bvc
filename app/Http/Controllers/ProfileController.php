<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

use Illuminate\View\View;


class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
{
    $user = auth()->user();

    $validated = $request->validate([
        'name'          => 'required|string|max:255',
        'email'         => ['required', 'email', Rule::unique('users')->ignore($user->id)],
        'phone'         => 'nullable|string|max:20',
        'address'       => 'nullable|string',
        'birth_date'    => 'nullable|date',
        'gender'        => 'nullable|in:L,P',
        'password'      => 'nullable|min:6',
        'profile_photo' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('profile_photo')) {
        $validated['profile_photo'] = $request->file('profile_photo')->store('profiles', 'public');
    }

    if (!empty($validated['password'])) {
        $validated['password'] = Hash::make($validated['password']);
    } else {
        unset($validated['password']);
    }

    $user->update($validated);

    return back()->with('success', 'Profil berhasil diperbarui.');
}

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Hapus foto profil
        if ($user->profile_photo && file_exists(public_path($user->profile_photo))) {
            unlink(public_path($user->profile_photo));
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}