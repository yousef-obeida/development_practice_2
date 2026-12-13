@extends('layouts.app')

@section('title', 'Menu items')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Catalog</p>
            <h1>Menu items</h1>
            <p class="page-description">Browse dishes and prices on the menu.</p>
        </div>
        <div class="page-actions">
            <a class="button button-secondary" href="{{ route('sections.index') }}">View sections</a>
            @auth('employee')
                <a class="button button-primary" href="{{ route('menuitems.create') }}">Add menu item</a>
            @endauth
        </div>
    </header>

    <section class="panel" aria-label="Menu item list">
        @if ($menuItems->isNotEmpty())
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Section</th>
                            <th scope="col">Price</th>
                            @auth('employee')
                                <th scope="col">Actions</th>
                            @endauth
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($menuItems as $menuItem)
                            <tr>
                                <td><a class="table-link" href="{{ route('menuitems.show', $menuItem) }}">{{ $menuItem->name }}</a></td>
                                <td>{{ $menuItem->section?->name ?? 'Unassigned' }}</td>
                                <td>{{ number_format($menuItem->price, 2) }}</td>
                                @auth('employee')
                                    <td>
                                        <div class="inline-actions">
                                            <a class="table-link" href="{{ route('menuitems.edit', $menuItem) }}">Edit</a>
                                            <form class="inline-form" action="{{ route('menuitems.destroy', $menuItem) }}" method="POST">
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
                <h2>No menu items yet</h2>
                <p>Menu items will appear here when they are added.</p>
                @auth('employee')
                    <a class="button button-primary" href="{{ route('menuitems.create') }}">Add menu item</a>
                @endauth
            </div>
        @endif
    </section>
@endsection
