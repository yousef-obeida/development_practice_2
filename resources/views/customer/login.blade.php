@extends('layouts.app')

@section('title', 'Customer sign in')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Customer account</p>
            <h1>Sign in</h1>
            <p class="page-description">Sign in to continue to your account.</p>
        </div>
    </header>

    <section class="panel">
        <form class="form-grid" action="{{ route('customer.login.store') }}" method="POST">
            @csrf
            <div class="form-field">
                <label for="email">Email address</label>
                <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            </div>
            <div class="form-field">
                <label for="password">Password</label>
                <input class="form-control" id="password" type="password" name="password" autocomplete="current-password" required>
            </div>
            <div class="form-actions">
                <button class="button button-primary" type="submit">Sign in</button>
                <a class="button button-secondary" href="{{ route('customer.register') }}">Create account</a>
            </div>
        </form>
    </section>
@endsection
