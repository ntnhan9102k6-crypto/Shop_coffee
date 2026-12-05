<?php

namespace Tests\Feature;

use App\Enums\CoffeeType;
use App\Enums\DeliveryMethod;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\ProductStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopAndAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingSeeder::class);
    }

    private function createSampleProduct(int $stock = 20, int $price = 180000): array
    {
        $category = Category::query()->create([
            'name' => 'Cà phê hạt',
            'slug' => 'ca-phe-hat',
            'status' => 'active',
            'sort_order' => 1,
        ]);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Arabica Cầu Đất',
            'slug' => 'arabica-cau-dat',
            'coffee_type' => CoffeeType::Beans,
            'status' => ProductStatus::Active,
            'is_featured' => true,
        ]);

        ProductImage::query()->create([
            'product_id' => $product->id,
            'image_path' => 'images/placeholder-coffee.svg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        $variant = ProductVariant::query()->create([
            'product_id' => $product->id,
            'sku' => 'ARA-250G',
            'weight_gram' => 250,
            'grind_type' => 'Nguyên hạt',
            'price' => $price,
            'stock_qty' => $stock,
            'low_stock_threshold' => 5,
            'status' => 'active',
        ]);

        return [$category, $product, $variant];
    }

    public function test_public_storefront_pages_render_successfully(): void
    {
        [, $product] = $this->createSampleProduct();

        $this->get('/')->assertStatus(200)->assertSee('Arabica Cầu Đất');
        $this->get('/products')->assertStatus(200)->assertSee('Arabica Cầu Đất');
        $this->get('/products/' . $product->slug)->assertStatus(200)->assertSee('ARA-250G');
        $this->get('/cart')->assertStatus(200);
    }

    public function test_customer_can_add_to_cart_and_place_order(): void
    {
        [, , $variant] = $this->createSampleProduct(stock: 10, price: 200000);

        $customer = User::factory()->create([
            'role' => UserRole::Customer,
            'status' => UserStatus::Active,
        ]);

        $this->actingAs($customer);

        $this->post(route('cart.items.store'), [
            'variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertRedirect();

        $this->get(route('checkout.index'))->assertStatus(200);

        $response = $this->post(route('orders.store'), [
            'recipient' => 'Nguyễn Văn Test',
            'phone' => '0901234567',
            'delivery_method' => DeliveryMethod::Delivery->value,
            'shipping_address' => '123 Nguyễn Huệ, Q1, TP.HCM',
            'payment_method' => PaymentMethod::Cod->value,
            'idempotency_token' => 'test-token-123',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'subtotal' => 400000,
            'status' => OrderStatus::Pending->value,
        ]);
        $this->assertEquals(8, $variant->fresh()->stock_qty);
    }

    public function test_admin_pages_require_admin_role_and_render_for_admin(): void
    {
        $this->createSampleProduct();

        $customer = User::factory()->create([
            'role' => UserRole::Customer,
            'status' => UserStatus::Active,
        ]);

        $this->actingAs($customer)->get('/admin')->assertStatus(403);

        $admin = User::factory()->create([
            'role' => UserRole::Admin,
            'status' => UserStatus::Active,
        ]);

        $this->actingAs($admin);
        $this->get('/admin')->assertStatus(200);
        $this->get('/admin/categories')->assertStatus(200);
        $this->get('/admin/products')->assertStatus(200);
        $this->get('/admin/orders')->assertStatus(200);
        $this->get('/admin/inventory')->assertStatus(200);
        $this->get('/admin/promotions')->assertStatus(200);
        $this->get('/admin/users')->assertStatus(200);
        $this->get('/admin/reports')->assertStatus(200);
        $this->get('/admin/banners')->assertStatus(200);
        $this->get('/admin/pages')->assertStatus(200);
    }

    public function test_admin_can_confirm_order_from_detail_page(): void
    {
        [, , $variant] = $this->createSampleProduct(stock: 10, price: 200000);

        $customer = User::factory()->create([
            'role' => UserRole::Customer,
            'status' => UserStatus::Active,
        ]);

        $this->actingAs($customer)->post(route('cart.items.store'), [
            'variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $this->actingAs($customer)->post(route('orders.store'), [
            'recipient' => 'Khách Hàng A',
            'phone' => '0901234567',
            'delivery_method' => DeliveryMethod::Delivery->value,
            'shipping_address' => '123 Nguyễn Huệ, Q1',
            'payment_method' => PaymentMethod::Cod->value,
            'idempotency_token' => 'order-confirm-test-token',
        ]);

        $order = \App\Models\Order::query()->firstOrFail();

        $admin = User::factory()->create([
            'role' => UserRole::Admin,
            'status' => UserStatus::Active,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.show', $order))
            ->assertStatus(200)
            ->assertSee($order->updated_at->toIso8601String());

        $this->actingAs($admin)
            ->patch(route('admin.orders.status', $order), [
                'status' => OrderStatus::Confirmed->value,
                'expected_updated_at' => $order->updated_at->toIso8601String(),
            ])
            ->assertRedirect();

        $this->assertEquals(OrderStatus::Confirmed, $order->fresh()->status);
    }

    public function test_admin_can_create_product_and_banner_with_library_and_cloudinary_url(): void
    {
        [$category] = $this->createSampleProduct();

        $admin = User::factory()->create([
            'role' => UserRole::Admin,
            'status' => UserStatus::Active,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'name' => 'Cà phê Cloudinary Test',
                'coffee_type' => CoffeeType::Beans->value,
                'status' => ProductStatus::Active->value,
                'initial_sku' => 'CLD-TEST-250',
                'initial_price' => 250000,
                'initial_stock_qty' => 15,
                'library_images' => ['images/placeholder-coffee.svg'],
                'image_urls' => 'https://res.cloudinary.com/demo/image/upload/sample.jpg',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('product_images', [
            'image_path' => 'images/placeholder-coffee.svg',
        ]);
        $this->assertDatabaseHas('product_images', [
            'image_path' => 'https://res.cloudinary.com/demo/image/upload/sample.jpg',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.banners.store'), [
                'title' => 'Banner Cloudinary',
                'image_url' => 'https://res.cloudinary.com/demo/image/upload/sample.jpg',
                'status' => 'active',
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.banners.index'));

        $this->assertDatabaseHas('banners', [
            'title' => 'Banner Cloudinary',
            'image_path' => 'https://res.cloudinary.com/demo/image/upload/sample.jpg',
        ]);
    }
}
