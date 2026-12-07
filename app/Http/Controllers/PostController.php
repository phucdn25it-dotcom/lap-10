<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $post = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string', 'max:10000'],
        ], [
            'required' => 'Vui lòng nhập :attribute.',
            'string' => ':attribute phải là chuỗi ký tự.',
            'max' => ':attribute không được dài quá :max ký tự.',
        ], [
            'title' => 'tiêu đề',
            'description' => 'mô tả',
            'content' => 'nội dung',
        ]);

        DB::table('news')->insert($post + [
            'slug' => Str::slug($post['title']).'-'.Str::lower(Str::random(12)),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return to_route('admin.posts.create')->with('status', 'Đã đăng tin tức.');
    }
}
