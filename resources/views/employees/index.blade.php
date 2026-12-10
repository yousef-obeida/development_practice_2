@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Team</p>
            <h1>Employees</h1>
            <p class="page-description">View and manage the people who keep service running.</p>
        </div>
        <a class="button button-primary" href="{{ route('employees.create') }}">Add employee</a>
    </header>

    <section class="panel" aria-label="Employee list">
        @if ($employees->isNotEmpty())
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Role</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td><a class="table-link" href="{{ route('employees.show', $employee) }}">{{ $employee->name }}</a></td>
                                <td><span class="badge">{{ ucfirst($employee->role) }}</span></td>
                                <td>
                                    <div class="inline-actions">
                                        <a class="table-link" href="{{ route('employees.edit', $employee) }}">Edit</a>
                                        <form class="inline-form" action="{{ route('employees.destroy', $employee) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button button-danger" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <h2>No employees yet</h2>
                <p>Add an employee to keep your team directory up to date.</p>
                <a class="button button-primary" href="{{ route('employees.create') }}">Add employee</a>
            </div>
        @endif
    </section>
@endsection
