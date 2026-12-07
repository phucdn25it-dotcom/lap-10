<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::published()->latest('id')->limit(15)->get();

        return view('pages.home', compact('products'));
    }

    public function hamtin()
    {
        $posts = DB::table('news')->orderByDesc('id')->simplePaginate(10);

        return view('pages.tintuc', compact('posts'));
    }
}
