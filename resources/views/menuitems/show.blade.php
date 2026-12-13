@extends('layouts.app')

@section('title', $menuItem->name)

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Menu item</p>
            <h1>{{ $menuItem->name }}</h1>
            <p class="page-description">Item details and menu placement.</p>
        </div>
        <div class="page-actions">
            <a class="button button-secondary" href="{{ route('menuitems.index') }}">Back to menu</a>
            @auth('employee')
                <a class="button button-primary" href="{{ route('menuitems.edit', $menuItem) }}">Edit item</a>
            @endauth
        </div>
    </header>

    <section class="panel">
        <dl class="detail-grid">
            <div>
                <dt>Name</dt>
                <dd>{{ $menuItem->name }}</dd>
            </div>
            <div>
                <dt>Price</dt>
                <dd>{{ number_format($menuItem->price, 2) }}</dd>
            </div>
            <div>
                <dt>Section</dt>
                <dd>{{ $menuItem->section?->name ?? 'Unassigned' }}</dd>
            </div>
        </dl>
    </section>
@endsection
