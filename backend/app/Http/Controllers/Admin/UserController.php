<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $totalUsers = User::count();
        $totalTenants = User::where('role', 'tenant')->count();
        $totalLandlords = User::where('role', 'landlord')->count();
        $activeUsers = User::where('status', 'active')->count();

        $query = User::query();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && $request->input('role') !== 'all') {
            $query->where('role', $request->input('role'));
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        $users = $query->orderByDesc('id')->get();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'totalTenants',
            'totalLandlords',
            'activeUsers'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20',
            'role' => 'required|in:tenant,landlord,admin',
            'address' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:6',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã tồn tại trên hệ thống.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
        ]);

        User::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim($validated['phone']),
            'role' => $validated['role'],
            'address' => $validated['address'] ?? null,
            'password' => Hash::make($validated['password'] ?: '123456'),
            'status' => 'active',
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Thêm người dùng mới thành công.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'role' => 'required|in:tenant,landlord,admin',
            'address' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:6',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được sử dụng bởi tài khoản khác.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
        ]);

        $updateData = [
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim($validated['phone']),
            'role' => $validated['role'],
            'address' => $validated['address'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')
            ->with('success', "Đã cập nhật thông tin người dùng \"{$user->name}\".");
    }

    public function toggleStatus(User $user)
    {
        $user->status = $user->status === 'active' ? 'locked' : 'active';
        $user->save();

        $actionText = $user->status === 'locked' ? 'khóa' : 'mở khóa';

        return redirect()->back()
            ->with('success', "Đã {$actionText} tài khoản \"{$user->name}\".");
    }

    public function destroy(User $user)
    {
        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Đã xóa người dùng \"{$name}\".");
    }
}
