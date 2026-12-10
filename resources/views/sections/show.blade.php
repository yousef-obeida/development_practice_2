@extends('layouts.app')

@section('title', $section->name)

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Menu section</p>
            <h1>{{ $section->name }}</h1>
            <p class="page-description">Menu items assigned to this section.</p>
        </div>
        <div class="page-actions">
            <a class="button button-secondary" href="{{ route('sections.index') }}">Back to sections</a>
            <a class="button button-primary" href="{{ route('sections.edit', $section) }}">Edit section</a>
        </div>
    </header>

    <section class="panel">
        @if ($section->menuItems->isNotEmpty())
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Menu item</th>
                            <th scope="col">Price</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($section->menuItems as $menuItem)
                            <tr>
                                <td>{{ $menuItem->name }}</td>
                                <td>{{ number_format($menuItem->price, 2) }}</td>
                                <td><a class="table-link" href="{{ route('menuitems.show', $menuItem) }}">View item</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <h2>No menu items in this section</h2>
                <p>Add a menu item and select this section to see it here.</p>
                <a class="button button-primary" href="{{ route('menuitems.create') }}">Add menu item</a>
            </div>
        @endif
    </section>
@endsection
