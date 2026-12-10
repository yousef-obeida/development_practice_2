@extends('layouts.app')

@section('title', 'Add employee')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Team</p>
            <h1>Add employee</h1>
            <p class="page-description">Add a name and assign an available role.</p>
        </div>
        <a class="button button-secondary" href="{{ route('employees.index') }}">Back to employees</a>
    </header>

    <section class="panel">
        @include('employees._form', [
            'employee' => null,
            'action' => route('employees.store'),
            'httpMethod' => 'POST',
            'submitLabel' => 'Create employee',
        ])
    </section>
@endsection
