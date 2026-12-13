@extends('layouts.app')

@section('title', 'Create employee account')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Employee account</p>
            <h1>Create an account</h1>
            <p class="page-description">Enter your details to join the employee workspace.</p>
        </div>
    </header>

    <section class="panel">
        <form class="form-grid" action="{{ route('employees.register.store') }}" method="POST">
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
                <label for="password">Password</label>
                <input class="form-control" id="password" type="password" name="password" minlength="8" autocomplete="new-password" required>
                <span class="field-hint">Use at least 8 characters.</span>
            </div>
            <div class="form-field">
                <label for="password_confirmation">Confirm password</label>
                <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required>
            </div>
            <div class="form-actions">
                <button class="button button-primary" type="submit">Create account</button>
                <a class="button button-secondary" href="{{ route('employees.login') }}">Already registered?</a>
            </div>
        </form>
    </section>
@endsection
