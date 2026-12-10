<form class="form-grid" action="{{ $action }}" method="POST">
    @csrf
    @if ($httpMethod !== 'POST')
        @method($httpMethod)
    @endif

    <div class="form-field">
        <label for="name">Section name</label>
        <input
            class="form-control"
            id="name"
            type="text"
            name="name"
            maxlength="255"
            value="{{ old('name', $section?->name) }}"
            required
        >
    </div>

    <div class="form-actions">
        <button class="button button-primary" type="submit">{{ $submitLabel }}</button>
        <a class="button button-secondary" href="{{ route('sections.index') }}">Cancel</a>
    </div>
</form>
