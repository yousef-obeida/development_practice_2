<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\MenuItem;
use App\Models\Section;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_places_order_with_item_snapshots_and_clears_only_the_customers_cart(): void
    {
        $customer = Customer::create([
            'name' => 'Taylor Customer',
            'email' => 'taylor@example.com',
            'phone' => '555-0101',
            'password' => 'password',
        ]);
        $otherCustomer = Customer::create([
            'name' => 'Alex Customer',
            'email' => 'alex@example.com',
            'phone' => '555-0102',
            'password' => 'password',
        ]);
        $section = Section::create(['name' => 'Salads']);
        $menuItem = MenuItem::create([
            'name' => 'House salad',
            'price' => 12,
            'section_id' => $section->id,
        ]);
        $customer->carts()->attach($menuItem->id, ['quantity' => 2]);
        $otherCustomer->carts()->attach($menuItem->id, ['quantity' => 1]);

        $response = $this->actingAs($customer, 'customer')
            ->post(route('cart.checkout'))
            ->assertRedirect(route('cart.index'));

        $order = $customer->orders()->firstOrFail();

        $response->assertSessionHas('success', "Order #{$order->id} placed successfully.");

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'customer_id' => $customer->id,
            'total' => 24,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'menu_item_id' => $menuItem->id,
            'menu_item_name' => 'House salad',
            'unit_price' => 12,
            'quantity' => 2,
        ]);
        $this->assertDatabaseMissing('carts', ['customer_id' => $customer->id]);
        $this->assertDatabaseHas('carts', ['customer_id' => $otherCustomer->id, 'item_id' => $menuItem->id]);
    }

    public function test_checkout_rejects_an_empty_cart(): void
    {
        $customer = Customer::create([
            'name' => 'Taylor Customer',
            'email' => 'taylor@example.com',
            'phone' => '555-0101',
            'password' => 'password',
        ]);

        $this->actingAs($customer, 'customer')
            ->post(route('cart.checkout'))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Your cart is empty. Add items before checking out.');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_button_is_shown_only_for_a_non_empty_cart(): void
    {
        $customer = Customer::create([
            'name' => 'Taylor Customer',
            'email' => 'taylor@example.com',
            'phone' => '555-0101',
            'password' => 'password',
        ]);

        $this->actingAs($customer, 'customer')
            ->get(route('cart.index'))
            ->assertOk()
            ->assertDontSee('Checkout');

        $section = Section::create(['name' => 'Salads']);
        $menuItem = MenuItem::create([
            'name' => 'House salad',
            'price' => 12,
            'section_id' => $section->id,
        ]);
        $customer->carts()->attach($menuItem->id, ['quantity' => 1]);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Checkout');
    }
}
