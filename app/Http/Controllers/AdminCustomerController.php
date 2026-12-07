<?php

namespace App\Http\Controllers;

use App\Mail\ShopMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class AdminCustomerController extends Controller
{
    public function index()
    {
        $customers = User::latest('id')->paginate(15);

        return view('admin.customers', compact('customers'));
    }

    public function edit(User $customer)
    {
        return view('admin.customer', compact('customer'));
    }

    public function update(Request $request, User $customer)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($customer->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'active' => ['required', 'boolean'],
        ]);

        if (! $data['active']) {
            $data['remember_token'] = Str::random(60);
        }

        $customer->forceFill($data)->save();

        return to_route('admin.customers.index')->with('status', 'Đã cập nhật khách hàng.');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'recipients' => ['required', 'array', 'min:1', 'max:20'],
            'recipients.*' => ['nullable', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:150', 'not_regex:/[\r\n]/'],
            'message' => ['required', 'string', 'max:5000'],
        ]);
        $recipients = array_unique(array_filter($data['recipients']));
        if ($recipients === []) {
            return back()->withErrors(['recipients' => 'Vui lòng nhập ít nhất một email.'])->withInput();
        }

        $sent = 0;
        foreach ($recipients as $email) {
            try {
                Mail::to($email)->send(new ShopMessage($data['subject'], $data['message']));
                $sent++;
            } catch (TransportExceptionInterface $exception) {
                report($exception);
            }
        }

        return back()->with('status', 'Đã xử lý '.$sent.'/'.count($recipients).' email.');
    }
}
