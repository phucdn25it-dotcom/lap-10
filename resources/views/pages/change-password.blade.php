@extends('layout')

@section('title', 'Đổi mật khẩu')

@section('content')
    <h1>Đổi mật khẩu</h1>
    <form method="post" action="{{ route('customer.password.update') }}">
        @csrf
        <div class="form-group"><label for="current_password">Mật khẩu hiện tại</label>
            <input class="form-control" id="current_password" name="current_password" type="password" autocomplete="current-password" required>
        </div>
        @include('pages.new-password-fields')
        <button type="submit" class="btn btn-primary">Lưu mật khẩu</button>
    </form>
@endsection
