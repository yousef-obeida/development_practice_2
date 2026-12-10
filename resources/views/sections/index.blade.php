@extends('layouts.app')

@section('title', 'Sections')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Organization</p>
            <h1>Sections</h1>
            <p class="page-description">Group menu items into clear sections.</p>
        </div>
        <a class="button button-primary" href="{{ route('sections.create') }}">Add section</a>
    </header>

    <section class="panel" aria-label="Section list">
        @if ($sections->isNotEmpty())
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sections as $section)
                            <tr>
                                <td><a class="table-link" href="{{ route('sections.show', $section) }}">{{ $section->name }}</a></td>
                                <td>
                                    <div class="inline-actions">
                                        <a class="table-link" href="{{ route('sections.edit', $section) }}">Edit</a>
                                        <form class="inline-form" action="{{ route('sections.destroy', $section) }}" method="POST">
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
                <h2>No sections yet</h2>
                <p>Create a section before assigning menu items to it.</p>
                <a class="button button-primary" href="{{ route('sections.create') }}">Add section</a>
            </div>
        @endif
    </section>
@endsection
