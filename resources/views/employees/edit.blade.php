@extends('layouts.app')

@section('title', 'Edit employee')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Team</p>
            <h1>Edit employee</h1>
            <p class="page-description">Update the details for {{ $employee->name }}.</p>
        </div>
        <a class="button button-secondary" href="{{ route('employees.show', $employee) }}">View employee</a>
    </header>

    <section class="panel">
        @include('employees._form', [
            'employee' => $employee,
            'action' => route('employees.update', $employee),
            'httpMethod' => 'PUT',
            'submitLabel' => 'Save changes',
        ])
    </section>
@endsection
