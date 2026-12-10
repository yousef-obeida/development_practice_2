@extends('layouts.app')

@section('title', 'Edit section')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Organization</p>
            <h1>Edit section</h1>
            <p class="page-description">Update the name of {{ $section->name }}.</p>
        </div>
        <a class="button button-secondary" href="{{ route('sections.show', $section) }}">View section</a>
    </header>

    <section class="panel">
        @include('sections._form', [
            'section' => $section,
            'action' => route('sections.update', $section),
            'httpMethod' => 'PUT',
            'submitLabel' => 'Save changes',
        ])
    </section>
@endsection
