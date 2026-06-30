<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EcommerceFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_to_admin_panel(): void
    {
        $this->get('/')->assertRedirect('/admin');
    }

    public function test_public_products_api_returns_seeded_products(): void
    {
        $this->seed();

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'name', 'price', 'category']]]);
    }

    public function test_customer_can_login_add_to_cart_and_checkout(): void
    {
        $this->seed();

        $login = $this->postJson('/api/login', [
            'email' => 'customer@example.com',
            'password' => 'password',
        ])->assertOk();

        $token = $login->json('token');
        $product = Product::firstOrFail();

        $this->withToken($token)
            ->postJson('/api/cart', ['product_id' => $product->id, 'quantity' => 2])
            ->assertCreated();

        $this->withToken($token)
            ->postJson('/api/checkout', [
                'customer_name' => 'Customer Demo',
                'customer_email' => 'customer@example.com',
                'customer_phone' => '123',
                'shipping_address' => 'Phnom Penh',
            ])
            ->assertCreated()
            ->assertJsonPath('items.0.product_name', $product->name);

        $this->assertDatabaseHas('orders', ['customer_email' => 'customer@example.com']);
        $this->assertSame(0, User::where('email', 'customer@example.com')->first()->cartItems()->count());
    }
}
