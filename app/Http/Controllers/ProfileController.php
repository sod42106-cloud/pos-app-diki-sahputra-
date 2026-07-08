<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user      = $request->user();
        $uploadDir = public_path('uploads' . DIRECTORY_SEPARATOR . 'profiles');

        // Buat folder jika belum ada
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Upload foto baru
        if ($request->hasFile('photo')) {
            // Hapus foto lama
            if ($user->photo) {
                $old = $uploadDir . DIRECTORY_SEPARATOR . $user->photo;
                if (file_exists($old)) @unlink($old);
            }
            $ext       = $request->photo->extension();
            $photoName = 'profile_' . $user->id . '_' . time() . '.' . $ext;
            $request->photo->move($uploadDir, $photoName);
            $user->photo = $photoName;
        }

        // Field profil
        $user->name  = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone ?? null;
        $user->bio   = $request->bio ?? null;

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }

    public function deletePhoto(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->photo) {
            $path = public_path('uploads' . DIRECTORY_SEPARATOR . 'profiles' . DIRECTORY_SEPARATOR . $user->photo);
            if (file_exists($path)) @unlink($path);
            $user->photo = null;
            $user->save();
        }

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'min:8', 'confirmed'],
        ], [
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.min'                      => 'Password minimal 8 karakter.',
            'password.confirmed'                => 'Konfirmasi password tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return Redirect::route('profile.edit')
            ->with('status', 'password-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
