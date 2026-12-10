@extends('layouts.app')

@section('title', 'Add menu item')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Catalog</p>
            <h1>Add menu item</h1>
            <p class="page-description">Enter the name, price, and section for this menu item.</p>
        </div>
        <a class="button button-secondary" href="{{ route('menuitems.index') }}">Back to menu items</a>
    </header>

    <section class="panel">
        @include('menuitems._form', [
            'menuItem' => null,
            'action' => route('menuitems.store'),
            'httpMethod' => 'POST',
            'submitLabel' => 'Create menu item',
        ])
    </section>
@endsection
