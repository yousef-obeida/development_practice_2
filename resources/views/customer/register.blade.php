@extends('layouts.app')

@section('title', 'Create customer account')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Customer account</p>
            <h1>Create an account</h1>
            <p class="page-description">Enter your details to set up your customer account.</p>
        </div>
    </header>

    <section class="panel">
        <form class="form-grid" action="{{ route('customer.register.store') }}" method="POST">
            @csrf
            <div class="form-field">
                <label for="name">Name</label>
                <input class="form-control" id="name" type="text" name="name" maxlength="255" value="{{ old('name') }}" autocomplete="name" required>
            </div>
            <div class="form-field">
                <label for="email">Email address</label>
                <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            </div>
            <div class="form-field">
                <label for="phone">Phone</label>
                <input class="form-control" id="phone" type="tel" name="phone" maxlength="20" value="{{ old('phone') }}" autocomplete="tel" required>
            </div>
            <div class="form-field">
                <label for="password">Password</label>
                <input class="form-control" id="password" type="password" name="password" minlength="8" autocomplete="new-password" required>
                <span class="field-hint">Use at least 8 characters.</span>
            </div>
            <div class="form-actions">
                <button class="button button-primary" type="submit">Create account</button>
                <a class="button button-secondary" href="{{ route('customer.login') }}">Already registered?</a>
            </div>
        </form>
    </section>
@endsection
