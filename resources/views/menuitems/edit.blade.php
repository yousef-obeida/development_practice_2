@extends('layouts.app')

@section('title', 'Edit menu item')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Catalog</p>
            <h1>Edit menu item</h1>
            <p class="page-description">Update the details for {{ $menuItem->name }}.</p>
        </div>
        <a class="button button-secondary" href="{{ route('menuitems.show', $menuItem) }}">View item</a>
    </header>

    <section class="panel">
        @include('menuitems._form', [
            'menuItem' => $menuItem,
            'action' => route('menuitems.update', $menuItem),
            'httpMethod' => 'PUT',
            'submitLabel' => 'Save changes',
        ])
    </section>
@endsection
