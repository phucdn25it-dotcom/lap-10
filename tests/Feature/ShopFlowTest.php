<?php

namespace Tests\Feature;

use App\Mail\ShopMessage;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class ShopFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_updates_stock_records_order_and_limits_access(): void
    {
        Mail::fake();
        $this->seed([AdminSeeder::class, CatalogSeeder::class]);
        $product = Product::published()->firstOrFail();

        $this->get(route('category.show', $product->category->slug))->assertOk()->assertSee($product->name);
        $this->get(route('brand.show', $product->brand->slug))->assertOk()->assertSee($product->name);
        $this->get(route('product.show', $product->slug))->assertOk()->assertSee($product->name);
        $this->get(route('product', ['q' => $product->name]))->assertOk()->assertSee($product->name);

        $this->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 2])->assertRedirect(route('cart.index'));
        $this->patch(route('cart.update', $product->id), ['quantity' => 3])->assertRedirect(route('cart.index'));
        $this->get(route('cart.index'))->assertOk()->assertSee($product->name);
        $this->get(route('checkout.shipping'))->assertRedirect(route('customer.login'));

        $this->post(route('customer.register'), [
            'name' => 'Shop Customer', 'phone' => '0900000001', 'email' => 'buyer@example.test',
            'password' => 'ShopDemo!10', 'password_confirmation' => 'ShopDemo!10',
        ])->assertRedirect(route('checkout.shipping'));
        $this->get(route('checkout.shipping'))->assertOk()->assertSee('Shop Customer');

        $shipping = ['name' => 'Shop Customer', 'email' => 'recipient@example.test', 'phone' => '0900000001', 'address' => '123 Test'];
        $this->post(route('checkout.shipping.store'), $shipping)->assertRedirect(route('checkout.payment'));
        $this->get(route('checkout.payment'))->assertOk()->assertSee($product->name);
        $payload = ['payment_method' => 'cod', 'checkout_token' => session('checkout_token')];

        $this->post(route('checkout.place'), $payload)->assertRedirect();
        $order = Order::firstOrFail();
        $this->assertSame(17, $product->fresh()->stock);
        $this->assertSame(3, $order->items()->firstOrFail()->quantity);
        $this->assertEquals($product->price * 3, $order->total);
        $this->assertNull(session('cart'));
        $this->post(route('checkout.place'), $payload)->assertRedirect(route('customer.orders.show', $order));
        $this->assertDatabaseCount('orders', 1);
        Mail::assertSentCount(1);
        Mail::assertSent(ShopMessage::class, fn ($mail) => $mail->hasTo($shipping['email']));

        $this->get(route('customer.orders.show', $order))->assertOk()->assertSee($product->name);
        $this->actingAs(User::factory()->create(), 'web')
            ->get(route('customer.orders.show', $order))->assertNotFound();

        $this->actingAs(Admin::firstOrFail(), 'admin');
        $this->get(route('admin.orders.index', ['period' => 'year', 'date' => now()->toDateString()]))
            ->assertOk()->assertSee('#'.$order->id);
        $this->get(route('admin.orders.show', $order))->assertOk()->assertSee($shipping['address']);
        $this->patch(route('admin.orders.update', $order), ['status' => 'cancelled'])->assertRedirect();
        $this->patch(route('admin.orders.update', $order), ['status' => 'cancelled'])->assertRedirect();
        $this->assertSame(20, $product->fresh()->stock);
    }

    public function test_product_form_saves_safe_rich_text_and_filters_hidden_items(): void
    {
        $this->seed([AdminSeeder::class, CatalogSeeder::class]);
        $this->actingAs(Admin::firstOrFail(), 'admin');
        $sample = Product::firstOrFail();
        $this->get(route('admin.products.create'))->assertOk()->assertSee('ckeditor5.umd.js');

        $payload = [
            'name' => 'Áo thử Lab', 'slug' => 'ao-thu-lab', 'category_id' => $sample->category_id,
            'brand_id' => $sample->brand_id, 'price' => '31.50', 'stock' => 5, 'visible' => '1',
            'description' => '<p style="color:red">Mô tả <strong>tiếng Việt</strong></p><script>testmarker</script>',
            'photo' => UploadedFile::fake()->image('image.png'),
        ];

        $this->post(route('admin.products.store'), $payload)->assertRedirect(route('admin.products.index'));
        $product = Product::where('slug', $payload['slug'])->firstOrFail();
        try {
            $this->assertSame('<p>Mô tả <strong>tiếng Việt</strong></p>', $product->description);
            $this->get(route('product.show', $product->slug))->assertOk()->assertSee('<strong>tiếng Việt</strong>', false);
            $this->get(route('product.show', $product->id))->assertOk();
            $this->get(route('admin.products.edit', $product->id))->assertOk();
            unset($payload['photo']);
            $this->patch(route('admin.products.update', $product->id), array_replace($payload, ['visible' => '0']))
                ->assertRedirect(route('admin.products.index'));
            $this->get(route('product.show', $product->slug))->assertNotFound();
            $this->delete(route('admin.products.destroy', $product->id))->assertRedirect(route('admin.products.index'));
            $this->assertModelMissing($product);
        } finally {
            if (is_file(public_path($product->image))) {
                unlink(public_path($product->image));
            }
        }
    }

    public function test_customers_manage_profile_and_reset_password_without_sending_external_mail(): void
    {
        Notification::fake();
        $customer = User::factory()->create();
        $this->actingAs($customer, 'web');
        $this->get(route('customer.profile'))->assertOk();
        $this->post(route('customer.profile.update'), [
            'name' => 'Tên mới', 'phone' => '0900000000', 'email' => $customer->email,
        ])->assertRedirect(route('customer.profile'));
        $this->from(route('customer.password'))->post(route('customer.password.update'), [
            'current_password' => 'password', 'password' => 'ChangeMe!10', 'password_confirmation' => 'ChangeMe!10',
        ])->assertRedirect(route('customer.password'))->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('ChangeMe!10', $customer->fresh()->password));

        $this->post(route('customer.logout'))->assertRedirect(route('home'));
        $this->from(route('password.request'))->post(route('password.email'), ['email' => $customer->email])
            ->assertRedirect(route('password.request'));
        Notification::assertSentTo($customer, ResetPassword::class);

        $token = Password::createToken($customer);
        $this->get(route('password.reset', ['token' => $token, 'email' => $customer->email]))->assertOk();
        $this->post(route('password.update'), [
            'token' => $token, 'email' => $customer->email,
            'password' => 'ResetMe!10', 'password_confirmation' => 'ResetMe!10',
        ])->assertRedirect(route('customer.login'));
        $this->assertTrue(Hash::check('ResetMe!10', $customer->fresh()->password));
    }

    public function test_admin_can_manage_catalog_visibility_and_send_separate_messages(): void
    {
        Mail::fake();
        $this->seed([AdminSeeder::class, CatalogSeeder::class]);
        $this->actingAs(Admin::firstOrFail(), 'admin');

        $this->post(route('admin.taxonomies.store', 'categories'), [
            'name' => 'Danh mục mới', 'slug' => 'danh-muc-moi', 'visible' => '1',
        ])->assertRedirect(route('admin.taxonomies.index', 'categories'));
        $category = Category::where('slug', 'danh-muc-moi')->firstOrFail();
        $this->get(route('category.show', $category->slug))->assertOk();
        $this->patch(route('admin.taxonomies.update', ['categories', $category]), [
            'name' => $category->name, 'visible' => '0',
        ])->assertRedirect(route('admin.taxonomies.index', 'categories'));
        $this->get(route('category.show', $category->slug))->assertNotFound();
        $this->delete(route('admin.taxonomies.destroy', ['categories', $category]))->assertRedirect();
        $this->assertModelMissing($category);

        $recipients = ['first@example.test', 'second@example.test'];
        $this->post(route('admin.mail.send'), [
            'recipients' => [...$recipients, $recipients[0]], 'subject' => 'Lab 10', 'message' => 'Nội dung thử',
        ])->assertRedirect()->assertSessionHas('status');
        Mail::assertSentCount(2);
        foreach ($recipients as $recipient) {
            Mail::assertSent(ShopMessage::class, fn ($mail) => $mail->hasTo($recipient) && count($mail->to) === 1);
        }
    }
}
