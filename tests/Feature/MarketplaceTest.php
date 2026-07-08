<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_page_is_accessible(): void
    {
        $response = $this->get('/products');

        $response->assertStatus(200);
        $response->assertSee('Marketplace');
    }

    public function test_user_can_add_product_to_cart(): void
    {
        $product = Product::create([
            'name' => 'Test Headset',
            'slug' => 'test-headset',
            'category' => 'Audio',
            'description' => 'Test description',
            'price' => 250000,
            'stock' => 10,
            'image' => 'https://example.com/image.jpg',
        ]);

        $response = $this->post(route('cart.add', $product));

        $response->assertRedirect();
        $this->assertTrue(session()->has('cart'));
        $this->assertSame(1, session('cart.' . $product->id . '.quantity'));
    }
}
