@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Team</p>
            <h1>Employees</h1>
            <p class="page-description">Browse the people who keep service running.</p>
        </div>
        @auth('employee')
            <a class="button button-primary" href="{{ route('employees.create') }}">Add employee</a>
        @endauth
    </header>

    <section class="panel" aria-label="Employee list">
        @if ($employees->isNotEmpty())
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            @auth('employee')
                                <th scope="col">Actions</th>
                            @endauth
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td><a class="table-link" href="{{ route('employees.show', $employee) }}">{{ $employee->name }}</a></td>
                                <td>{{ $employee->email }}</td>
                                <td><span class="badge">{{ ucfirst($employee->role) }}</span></td>
                                @auth('employee')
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
                                @endauth
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <h2>No employees yet</h2>
                <p>The team directory will appear here when employees are added.</p>
                @auth('employee')
                    <a class="button button-primary" href="{{ route('employees.create') }}">Add employee</a>
                @endauth
            </div>
        @endif
    </section>
@endsection
