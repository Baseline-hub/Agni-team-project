<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display the users management page
     */
    public function index()
    {
        return view('admin.fetch-users.index');
    }

    /**
     * Fetch all users for DataTable 
     */
    public function fetch()
    {
        $users = User::select([
            'id',
            'name',
            'email',
            'role',
            'created_at',
            'house_street',
            'landmark',
            'city',
            'state',
            'zip_code',
            'country',
            'full_address',
            'profile_picture'
        ])
        ->where('role', 'user')
        ->latest()
        ->get()
        ->map(function ($user) {
            if ($user->profile_picture) {
                if (preg_match('#^https?://#', $user->profile_picture)) {
                } elseif (str_starts_with($user->profile_picture, 'storage/')) {
                    $user->profile_picture = asset($user->profile_picture);
                } elseif (str_starts_with($user->profile_picture, '/')) {
                    $user->profile_picture = asset(ltrim($user->profile_picture, '/'));
                } else {
                    $user->profile_picture = asset($user->profile_picture);
                }
            }
            return $user;
        });

        return response()->json([
            'users' => $users
        ]);
    }

    /**
     * Update user details (from edit modal)
     */
    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'role'     => 'required|in:user,admin',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $data = $request->only(['name', 'email', 'role']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully'
        ]);
    }

    /**
     * Delete a user
     */
    public function destroy(User $user)
    {
        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete your own account'
            ], 403);
        }

        // Delete profile picture if exists
        if ($user->profile_picture) {
            $filePath = public_path($user->profile_picture);
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }

        // Perform soft delete
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }
}