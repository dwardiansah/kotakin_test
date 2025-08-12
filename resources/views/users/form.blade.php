<div class="form_group mb-3">
    <label for="name">Name</label>
    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
</div>

<div class="form_group mb-3">
    <label for="email">Email</label>
    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
</div>

<div class="form_group mb-3">
    <label for="role_id">Role</label>
    <select name="role_id" class="form-control" required>
        @foreach($roles as $role)
            <option value="{{ $role->id }}" 
                {{ old('role_id', $user->role_id ?? '') == $role->id ? 'selected' : '' }}>
                {{ $role->name }}
            </option>
        @endforeach
    </select>
</div>

@if (!isset($user->id))
    <div class="form_group mb-3">
        <label for="password">Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
@endif
