<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TaxonomyController extends Controller
{
    private const TYPES = [
        'categories' => [Category::class, 'Danh mục sản phẩm', 'category_id'],
        'brands' => [Brand::class, 'Thương hiệu', 'brand_id'],
    ];

    public function index(string $type)
    {
        [$model, $heading] = self::TYPES[$type];
        $entries = $model::orderBy('name')->paginate(15);

        return view('admin.taxonomies', compact('entries', 'type', 'heading'));
    }

    public function save(Request $request, string $type, ?int $entry = null)
    {
        [$model] = self::TYPES[$type];
        $record = $entry ? $model::findOrFail($entry) : new $model;
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'visible' => ['required', 'boolean'],
            'slug' => ['nullable', 'max:140', 'alpha_dash:ascii', Rule::unique($type)->ignore($record->getKey())],
        ]);
        $data['slug'] = $data['slug'] ?? $record->slug ?? ((Str::slug($data['name']) ?: 'muc').'-'.Str::lower(Str::random(6)));
        $record->fill($data)->save();

        return to_route('admin.taxonomies.index', $type)->with('status', 'Đã lưu.');
    }

    public function destroy(string $type, int $entry)
    {
        [$model, , $column] = self::TYPES[$type];
        $record = $model::findOrFail($entry);
        if (Product::where($column, $entry)->exists()) {
            return back()->withErrors(['taxonomy' => 'Hãy chuyển các sản phẩm sang mục khác trước khi xóa.']);
        }

        $record->delete();

        return to_route('admin.taxonomies.index', $type)->with('status', 'Đã xóa.');
    }
}
