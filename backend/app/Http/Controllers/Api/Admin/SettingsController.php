<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminSetting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $notifications = AdminSetting::where('key', 'notifications')->first()?->value;

        return response()->json([
            'success' => true,
            'data' => [
                'profile' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone ?? '',
                    'role' => 'Quản trị viên hệ thống',
                ],
                'notifications' => $notifications ?? [
                    'room' => true,
                    'appointment' => true,
                    'rental' => true,
                    'deposit' => false,
                ],
            ],
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'profile.name' => 'required|string|max:255',
            'profile.email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($request->user()->id),
            ],
            'profile.phone' => 'required|string|max:20',
            'notifications.room' => 'required|boolean',
            'notifications.appointment' => 'required|boolean',
            'notifications.rental' => 'required|boolean',
            'notifications.deposit' => 'required|boolean',
        ]);

        $request->user()->update($validated['profile']);
        AdminSetting::updateOrCreate(
            ['key' => 'notifications'],
            ['value' => $validated['notifications']],
        );

        return response()->json([
            'success' => true,
            'message' => 'Đã lưu cài đặt quản trị',
            'data' => [
                'profile' => [
                    ...$validated['profile'],
                    'role' => 'Quản trị viên hệ thống',
                ],
                'notifications' => $validated['notifications'],
            ],
        ]);
    }
}
