<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function hamsp(Request $request)
    {
        $data = $request->validate(['q' => ['nullable', 'string', 'max:120']]);
        $search = $data['q'] ?? '';

        return view('sanpham', [
            'heading' => $search === '' ? 'Sản phẩm' : 'Kết quả tìm kiếm: '.$search,
            'products' => Product::published()->when($search !== '', function ($query) use ($search) {
                $query->whereLike('name', '%'.$search.'%');
            })->latest('id')->simplePaginate(12)->withQueryString(),
        ]);
    }

    public function category(Category $category)
    {
        abort_unless($category->visible, 404);

        return view('sanpham', [
            'heading' => $category->name,
            'products' => Product::published()->whereBelongsTo($category)->latest('id')->simplePaginate(12),
        ]);
    }

    public function brand(Brand $brand)
    {
        abort_unless($brand->visible, 404);

        return view('sanpham', [
            'heading' => $brand->name,
            'products' => Product::published()->whereBelongsTo($brand)->latest('id')->simplePaginate(12),
        ]);
    }

    public function show(string $slug)
    {
        $query = Product::published()->with(['brand', 'category']);
        $product = (clone $query)->where('slug', $slug)->first();
        if (! $product) {
            abort_unless(ctype_digit($slug), 404);
            $product = $query->findOrFail($slug);
        }
        $related = Product::published()->whereKeyNot($product->id)
            ->where('category_id', $product->category_id)->latest('id')->limit(3)->get();

        return view('pages.product-detail', compact('product', 'related'));
    }
}
