<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->check()) {
            return to_route('admin.dashboard');
        }

        return view('admin_login');
    }

    public function show_dashboard()
    {
        return view('admin.dashboard');
    }

    public function dashboard(Request $request)
    {
        $credentials = $request->validate([
            'admin_email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'admin_email.required' => 'Vui lòng nhập email.',
            'admin_email.email' => 'Địa chỉ email không hợp lệ.',
            'admin_email.max' => 'Email không được dài quá 255 ký tự.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.string' => 'Mật khẩu phải là chuỗi ký tự.',
            'password.max' => 'Mật khẩu không được dài quá 255 ký tự.',
        ]);

        if (! Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            return to_route('login')
                ->withErrors(['credentials' => 'Email hoặc mật khẩu không đúng.'])
                ->withInput($request->only('admin_email', 'remember'));
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->regenerate(true);
        $request->session()->regenerateToken();

        return to_route('login');
    }
}
