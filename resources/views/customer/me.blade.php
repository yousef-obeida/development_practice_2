@extends('layouts.app')

@section('title', 'Your account')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Customer account</p>
            <h1>Welcome, {{ $customer->name }}</h1>
            <p class="page-description">Your account details.</p>
        </div>
        <a class="button button-primary" href="{{ route('cart.index') }}">View cart</a>
    </header>

    <section class="panel">
        <dl class="detail-grid">
            <div>
                <dt>Name</dt>
                <dd>{{ $customer->name }}</dd>
            </div>
            <div>
                <dt>Email</dt>
                <dd>{{ $customer->email }}</dd>
            </div>
            <div>
                <dt>Phone</dt>
                <dd>{{ $customer->phone }}</dd>
            </div>
        </dl>
        <form class="form-actions" action="{{ route('customer.logout') }}" method="POST">
            @csrf
            <button class="button button-secondary" type="submit">Sign out</button>
        </form>
    </section>
@endsection
