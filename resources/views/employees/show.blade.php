@extends('layouts.app')

@section('title', $employee->name)

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Team member</p>
            <h1>{{ $employee->name }}</h1>
            <p class="page-description">Employee details.</p>
        </div>
        <div class="page-actions">
            <a class="button button-secondary" href="{{ route('employees.index') }}">Back to employees</a>
            @auth('employee')
                <a class="button button-primary" href="{{ route('employees.edit', $employee) }}">Edit employee</a>
            @endauth
        </div>
    </header>

    <section class="panel">
        <dl class="detail-grid">
            <div>
                <dt>Name</dt>
                <dd>{{ $employee->name }}</dd>
            </div>
            <div>
                <dt>Role</dt>
                <dd><span class="badge">{{ ucfirst($employee->role) }}</span></dd>
            </div>
            <div>
                <dt>Email</dt>
                <dd>{{ $employee->email }}</dd>
            </div>
        </dl>
    </section>
@endsection
