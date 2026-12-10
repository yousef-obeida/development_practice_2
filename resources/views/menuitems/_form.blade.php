<form class="form-grid" action="{{ $action }}" method="POST">
    @csrf
    @if ($httpMethod !== 'POST')
        @method($httpMethod)
    @endif

    <div class="form-field">
        <label for="name">Name</label>
        <input
            class="form-control"
            id="name"
            type="text"
            name="name"
            maxlength="20"
            value="{{ old('name', $menuItem?->name) }}"
            required
        >
    </div>

    <div class="form-field">
        <label for="price">Price</label>
        <input
            class="form-control"
            id="price"
            type="number"
            name="price"
            step="1"
            value="{{ old('price', $menuItem?->price) }}"
            required
        >
    </div>

    <div class="form-field">
        <label for="section_id">Section</label>
        <select class="form-control" id="section_id" name="section_id" required>
            <option value="">Choose a section</option>
            @foreach ($sections as $section)
                <option
                    value="{{ $section->id }}"
                    @selected((string) old('section_id', $menuItem?->section_id) === (string) $section->id)
                >
                    {{ $section->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-actions">
        <button class="button button-primary" type="submit">{{ $submitLabel }}</button>
        <a class="button button-secondary" href="{{ route('menuitems.index') }}">Cancel</a>
    </div>
</form>
