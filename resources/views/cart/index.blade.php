@extends('layouts.app')

@section('title', 'Your cart')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Your selection</p>
            <h1>Your cart</h1>
            <p class="page-description">{{ $cartItems->sum('pivot.quantity') }} {{ $cartItems->sum('pivot.quantity') === 1 ? 'item' : 'items' }}</p>
        </div>
        <a class="button button-secondary" href="{{ route('menuitems.index') }}">Browse menu items</a>
    </header>

    <div class="cart-layout">
        <section class="panel" aria-labelledby="cart-items-heading">
            <h2 id="cart-items-heading">Items in your cart</h2>
            @if ($cartItems->isNotEmpty())
                @foreach ($cartItems as $cartItem)
                    <div class="cart-row">
                        <div>
                            <h3>{{ $cartItem->name }}</h3>
                            <p class="muted">{{ $cartItem->section?->name ?? 'Menu item' }} · {{ number_format($cartItem->price, 2) }} each</p>
                        </div>
                        <strong class="line-total">{{ number_format($cartItem->price * $cartItem->pivot->quantity, 2) }}</strong>

                        <div class="cart-actions">
                            <form class="quantity-form" action="{{ route('cart.update', ['menuItem' => $cartItem]) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <label class="sr-only" for="quantity-{{ $cartItem->id }}">Quantity for {{ $cartItem->name }}</label>
                                <input class="quantity-input" id="quantity-{{ $cartItem->id }}" type="number" name="quantity" min="1" value="{{ $cartItem->pivot->quantity }}" required>
                                <button class="button button-secondary" type="submit">Update</button>
                            </form>
                            <form action="{{ route('cart.destroy', ['menuItem' => $cartItem]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="button button-danger" type="submit">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <h2>Your cart is empty</h2>
                    <p>Browse the available menu items and add something you like.</p>
                </div>
            @endif
        </section>

        <aside class="panel summary-panel" aria-labelledby="summary-heading">
            <h2 id="summary-heading">Order summary</h2>
            <div class="summary-row">
                <span>Items</span>
                <span>{{ $cartItems->sum('pivot.quantity') }}</span>
            </div>
            <div class="summary-row summary-total">
                <span>Total</span>
                <span>{{ number_format($total, 2) }}</span>
            </div>
            <p class="muted">Prices are shown in the menu's listed currency.</p>
            @if ($cartItems->isNotEmpty())
                <form action="{{ route('cart.checkout') }}" method="POST">
                    @csrf
                    <button class="button button-primary" type="submit">Checkout</button>
                </form>
            @endif
        </aside>
    </div>

    <section class="panel menu-section" aria-labelledby="menu-heading">
        <h2 id="menu-heading">Add something else</h2>
        @if ($menuItems->isNotEmpty())
            @foreach ($menuItems as $menuItem)
                <div class="menu-row">
                    <div>
                        <h3>{{ $menuItem->name }}</h3>
                        <p class="muted">{{ $menuItem->section?->name ?? 'Menu item' }}</p>
                    </div>
                    <strong class="menu-price">{{ number_format($menuItem->price, 2) }}</strong>
                    <form class="add-form" action="{{ route('cart.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="item_id" value="{{ $menuItem->id }}">
                        <label class="sr-only" for="add-quantity-{{ $menuItem->id }}">Quantity for {{ $menuItem->name }}</label>
                        <input class="quantity-input" id="add-quantity-{{ $menuItem->id }}" type="number" name="quantity" min="1" value="1" required>
                        <button class="button button-primary" type="submit">Add</button>
                    </form>
                </div>
            @endforeach
        @else
            <p class="muted">There are no menu items available right now.</p>
        @endif
    </section>
@endsection
