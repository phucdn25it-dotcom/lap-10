<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'brand'])->latest('id')->paginate(15);

        return view('admin.products', compact('products'));
    }

    public function form(?int $id = null)
    {
        $product = $id ? Product::findOrFail($id) : new Product(['visible' => true]);
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.product-form', compact('product', 'categories', 'brands'));
    }

    public function save(Request $request, ?int $id = null)
    {
        $product = $id ? Product::findOrFail($id) : new Product;
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'max:180', 'alpha_dash:ascii', Rule::unique('products')->ignore($id)],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['required', 'exists:brands,id'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'visible' => ['required', 'boolean'],
            'description' => ['nullable', 'string', 'max:40000'],
            'content' => ['nullable', 'string', 'max:40000'],
            'photo' => [$id ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
        unset($data['photo']);
        $data['slug'] = $data['slug'] ?? $product->slug ?? ((Str::slug($data['name']) ?: 'san-pham').'-'.Str::lower(Str::random(8)));
        foreach (['description', 'content'] as $field) {
            $data[$field] = $this->sanitizeHtml($data[$field] ?? '');
        }

        $previousImage = $product->image;
        $uploaded = $request->file('photo');
        if ($uploaded) {
            $filename = Str::uuid().'.'.$uploaded->extension();
            $uploaded->move(public_path('uploads/products'), $filename);
            $data['image'] = 'uploads/products/'.$filename;
        }

        try {
            $product->fill($data)->save();
        } catch (\Throwable $exception) {
            if ($uploaded && is_file(public_path($data['image']))) {
                unlink(public_path($data['image']));
            }
            throw $exception;
        }

        if ($uploaded) {
            $this->deleteUpload($previousImage);
        }

        return to_route('admin.products.index')->with('status', 'Đã lưu sản phẩm.');
    }

    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        $this->deleteUpload($product->image);

        return to_route('admin.products.index')->with('status', 'Đã xóa sản phẩm.');
    }

    private function deleteUpload(?string $image): void
    {
        if ($image && preg_match('~^uploads/products/[a-f0-9-]+\.(?:jpg|jpeg|png|webp)$~iD', $image)) {
            File::delete(public_path($image));
        }
    }

    private function sanitizeHtml(string $html): string
    {
        $document = new DOMDocument;
        $document->loadHTML('<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>'.$html.'</body></html>',
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $body = $document->getElementsByTagName('body')->item(0);

        return $body ? $this->safeChildren($body) : '';
    }

    private function safeChildren(DOMNode $parent): string
    {
        $output = '';
        $allowed = ['p', 'strong', 'b', 'em', 'i', 'ul', 'ol', 'li', 'h2', 'h3', 'h4', 'blockquote'];
        foreach ($parent->childNodes as $child) {
            if ($child instanceof DOMText) {
                $output .= e($child->nodeValue);
            } elseif ($child instanceof DOMElement && ! in_array($child->tagName, ['script', 'style'], true)) {
                $tag = $child->tagName;
                $content = $this->safeChildren($child);
                $output .= match (true) {
                    $tag === 'br' => '<br>',
                    in_array($tag, $allowed, true) => "<{$tag}>{$content}</{$tag}>",
                    default => $content,
                };
            }
        }

        return $output;
    }
}
