<?php

namespace App\Http\Controllers;

class TestController extends Controller
{
    public function index()
    {
        return view('test', [
            'title' => 'Thực hành Controller',
            'description' => 'Dữ liệu này được gửi từ Controller đến Blade.',
            'course' => 'Laravel Lab 10',
        ]);
    }
}
