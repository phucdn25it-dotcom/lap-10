<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['categories', 'brands'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->boolean('visible')->default(true);
                $table->timestamps();
            });
        }

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('slug')->nullable()->unique();
            $table->text('description')->nullable();
            $table->text('content')->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->boolean('visible')->default(true);
        });

        DB::table('products')->orderBy('id')->eachById(function ($product) {
            DB::table('products')->where('id', $product->id)->update([
                'slug' => Str::slug($product->name).'-'.$product->id,
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable();
            $table->boolean('active')->default(true);
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('checkout_token')->unique();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 30);
            $table->string('address');
            $table->text('notes')->nullable();
            $table->string('payment_method');
            $table->string('status')->default('pending');
            $table->decimal('subtotal', 14, 2);
            $table->decimal('total', 14, 2);
            $table->timestamps();
            $table->index('created_at');
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('quantity');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['phone', 'active']));
        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
            $table->dropConstrainedForeignId('brand_id');
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'description', 'content', 'stock', 'visible']);
        });
        Schema::dropIfExists('brands');
        Schema::dropIfExists('categories');
    }
};
