@extends('layouts.app')

@section('title', 'Menu items')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Catalog</p>
            <h1>Menu items</h1>
            <p class="page-description">Manage the dishes and prices shown on your menu.</p>
        </div>
        <div class="page-actions">
            <a class="button button-secondary" href="{{ route('sections.index') }}">View sections</a>
            <a class="button button-primary" href="{{ route('menuitems.create') }}">Add menu item</a>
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
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($menuItems as $menuItem)
                            <tr>
                                <td><a class="table-link" href="{{ route('menuitems.show', $menuItem) }}">{{ $menuItem->name }}</a></td>
                                <td>{{ $menuItem->section?->name ?? 'Unassigned' }}</td>
                                <td>{{ number_format($menuItem->price, 2) }}</td>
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
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <h2>No menu items yet</h2>
                <p>Add the first item to start building your menu.</p>
                <a class="button button-primary" href="{{ route('menuitems.create') }}">Add menu item</a>
            </div>
        @endif
    </section>
@endsection
