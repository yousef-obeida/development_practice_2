<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Models\Customer;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cartItems = $this->customer()->carts()->with('section')->get();

        return view('cart.index', [
            'cartItems' => $cartItems,
            'total' => $cartItems->sum(fn (MenuItem $menuItem): int => $menuItem->price * $menuItem->pivot->quantity),
            'menuItems' => MenuItem::with('section')->orderBy('name')->get(),
        ]);
    }

    public function store(AddToCartRequest $request): RedirectResponse
    {
        $customer = $this->customer();
        $itemId = $request->integer('item_id');
        $quantity = $request->integer('quantity', 1);

        $existingCartItem = $customer->carts()->whereKey($itemId)->first();

        if ($existingCartItem) {
            $customer->carts()->updateExistingPivot($itemId, [
                'quantity' => min($existingCartItem->pivot->quantity + $quantity, 99),
            ]);
        } else {
            $customer->carts()->attach($itemId, ['quantity' => $quantity]);
        }

        return redirect()->route('cart.index')->with('success', 'Item added to your cart.');
    }

    public function update(UpdateCartRequest $request, MenuItem $menuItem): RedirectResponse
    {
        $updatedRows = $this->customer()->carts()->updateExistingPivot($menuItem->id, [
            'quantity' => $request->integer('quantity'),
        ]);

        abort_if($updatedRows === 0, 404);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $this->customer()->carts()->detach($menuItem->id);

        return redirect()->route('cart.index')->with('success', 'Item removed from your cart.');
    }

    private function customer(): Customer
    {
        $customer = Auth::guard('customer')->user();

        if (! $customer instanceof Customer) {
            abort(401, 'A customer account is required to access the cart.');
        }

        return $customer;
    }
}
