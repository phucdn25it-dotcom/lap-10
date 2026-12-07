<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;

class CustomerController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string', 'max:72']]);
        if (! Auth::guard('web')->attempt($data + ['active' => true], $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Thông tin đăng nhập không hợp lệ hoặc tài khoản đã bị khóa.'])->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()->intended(route('checkout.shipping'));
    }

    public function register(Request $request)
    {
        $data = $request->validateWithBag('registration', [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'confirmed', 'max:72', PasswordRule::min(8)],
        ]);

        Auth::guard('web')->login(User::create($data));
        $request->session()->regenerate();

        return redirect()->intended(route('checkout.shipping'));
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->forget(['shipping', 'checkout_token', 'url.intended']);
        $request->session()->regenerate(true);
        $request->session()->regenerateToken();

        return to_route('home');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password:web'],
            'password' => ['required', 'confirmed', 'max:72', PasswordRule::min(8)],
        ]);

        $request->user('web')->forceFill(['password' => $data['password'], 'remember_token' => Str::random(60)])->save();
        $request->session()->regenerate(true);

        return back()->with('status', 'Đã đổi mật khẩu.');
    }

    public function profile(Request $request)
    {
        return view('pages.profile', ['customer' => $request->user('web')]);
    }

    public function updateProfile(Request $request)
    {
        $customer = $request->user('web');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($customer->id)],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $customer->update($data);

        return to_route('customer.profile')->with('status', 'Đã cập nhật hồ sơ.');
    }

    public function sendReset(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:255']]);
        Password::sendResetLink($data + ['active' => true]);

        return back()->with('status', 'Nếu email thuộc tài khoản đang hoạt động, bạn sẽ nhận được liên kết đặt lại mật khẩu.');
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'confirmed', 'max:72', PasswordRule::min(8)],
        ]);

        $status = Password::reset($data + ['active' => true], function (User $user, string $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
        });

        return $status === Password::PASSWORD_RESET
            ? to_route('customer.login')->with('status', 'Đã đặt lại mật khẩu.')
            : back()->withErrors(['email' => 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.']);
    }
}
