<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.pages.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        if (Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::guard('admin')->user();

            if (in_array($user->role->name, ['admin', 'staff'])) {
                $request->session()->regenerate();
                toastr()->success('Đăng nhập vào trang Admin Dashboard thành công!');
                return redirect()->route('admin.dashboard');
            }

            Auth::guard('admin')->logout();
            toastr()->error('Bạn không có quyền truy cập vào admin');
            return back();
        }

        toastr()->error('Tài khoản hoặc mật khẩu không chính xác! Mời bạn nhập lại');
        return back();
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        toastr()->success('Đăng xuất khỏi trang Admin Dashboard thành công!');
        return redirect()->route('admin.login');
    }
}
