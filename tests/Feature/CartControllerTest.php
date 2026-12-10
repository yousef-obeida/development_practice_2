<?php

namespace Tests\Feature;

use Tests\TestCase;

class CartControllerTest extends TestCase
{
    public function test_guest_cart_access_redirects_to_customer_login(): void
    {
        $this->followingRedirects()
            ->get(route('cart.index'))
            ->assertOk()
            ->assertViewIs('customer.login');
    }
}
