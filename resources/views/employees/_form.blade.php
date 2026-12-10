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
            maxlength="255"
            value="{{ old('name', $employee?->name) }}"
            required
        >
    </div>

    <div class="form-field">
        <label for="role">Role</label>
        <select class="form-control" id="role" name="role" required>
            <option value="">Choose a role</option>
            <option value="admin" @selected(old('role', $employee?->role) === 'admin')>Admin</option>
            <option value="operation" @selected(old('role', $employee?->role) === 'operation')>Operation</option>
        </select>
    </div>

    <div class="form-actions">
        <button class="button button-primary" type="submit">{{ $submitLabel }}</button>
        <a class="button button-secondary" href="{{ route('employees.index') }}">Cancel</a>
    </div>
</form>
