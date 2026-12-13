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

    <div class="form-field">
        <label for="email">Email address</label>
        <input
            class="form-control"
            id="email"
            type="email"
            name="email"
            maxlength="255"
            value="{{ old('email', $employee?->email) }}"
            autocomplete="email"
            required
        >
    </div>

    <div class="form-field">
        <label for="password">Password</label>
        <input
            class="form-control"
            id="password"
            type="password"
            name="password"
            minlength="8"
            autocomplete="{{ $employee ? 'new-password' : 'new-password' }}"
            @if (!$employee) required @endif
        >
        @if ($employee)
            <span class="field-hint">Leave blank to keep the current password.</span>
        @else
            <span class="field-hint">Use at least 8 characters.</span>
        @endif
    </div>

    @if ($employee)
        <div class="form-field">
            <label for="password_confirmation">Confirm password</label>
            <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password">
        </div>
    @else
        <div class="form-field">
            <label for="password_confirmation">Confirm password</label>
            <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required>
        </div>
    @endif

    <div class="form-actions">
        <button class="button button-primary" type="submit">{{ $submitLabel }}</button>
        <a class="button button-secondary" href="{{ route('employees.index') }}">Cancel</a>
    </div>
</form>
