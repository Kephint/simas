<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    public function update(Request $request)
    {
        $currentUser = Auth::user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $currentUser->id,
            'password' => 'nullable|string|min:6|confirmed',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($currentUser->profile_photo) {
                // Handle both storage/ and public/ paths
                $oldPath = $currentUser->profile_photo;
                if (str_starts_with($oldPath, 'storage/')) {
                    $rel = substr($oldPath, 8);
                    Storage::disk('public')->delete($rel);
                } elseif (str_starts_with($oldPath, 'public/')) {
                    Storage::disk('public')->delete(substr($oldPath, 7));
                }
            }
            
            // Store new photo
            $path = $request->file('profile_photo')->store('uploads/users', 'public');
            $data['profile_photo'] = 'storage/' . $path;
        }

        User::whereKey($currentUser->id)->update($data);

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui.');
    }
}
