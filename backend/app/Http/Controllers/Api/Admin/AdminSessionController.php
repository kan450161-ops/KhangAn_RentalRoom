<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminSessionController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::guard('web')->attempt($credentials + [
            'role' => 'admin',
            'status' => 'active',
        ])) {
            throw ValidationException::withMessages([
                'email' => 'Email hoặc mật khẩu không chính xác.',
            ]);
        }

        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'data' => $this->userData($request),
        ]);
    }

    public function current(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->userData($request),
        ]);
    }

    public function session(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user || $user->role !== 'admin' || $user->status !== 'active') {
            return response()->json([
                'success' => true,
                'data' => null,
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $this->userData($request),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Auth::forgetGuards();

        return response()->json([
            'success' => true,
            'message' => 'Đã đăng xuất.',
        ]);
    }

    private function userData(Request $request): array
    {
        return $request->user()->only(['id', 'name', 'email', 'role']);
    }
}
