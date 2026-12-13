@extends('layouts.app')

@section('title', 'Employee account')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Employee account</p>
            <h1>Welcome, {{ $employee->name }}</h1>
            <p class="page-description">Your employee account details.</p>
        </div>
        <a class="button button-primary" href="{{ route('employees.index') }}">Manage employees</a>
    </header>

    <section class="panel">
        <dl class="detail-grid">
            <div>
                <dt>Name</dt>
                <dd>{{ $employee->name }}</dd>
            </div>
            <div>
                <dt>Email</dt>
                <dd>{{ $employee->email }}</dd>
            </div>
            <div>
                <dt>Role</dt>
                <dd><span class="badge">{{ ucfirst($employee->role) }}</span></dd>
            </div>
        </dl>
        <form class="form-actions" action="{{ route('employees.logout') }}" method="POST">
            @csrf
            <button class="button button-secondary" type="submit">Sign out</button>
        </form>
    </section>
@endsection
