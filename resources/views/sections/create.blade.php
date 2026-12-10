@extends('layouts.app')

@section('title', 'Add section')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Organization</p>
            <h1>Add section</h1>
            <p class="page-description">Give the menu group a clear, recognizable name.</p>
        </div>
        <a class="button button-secondary" href="{{ route('sections.index') }}">Back to sections</a>
    </header>

    <section class="panel">
        @include('sections._form', [
            'section' => null,
            'action' => route('sections.store'),
            'httpMethod' => 'POST',
            'submitLabel' => 'Create section',
        ])
    </section>
@endsection
