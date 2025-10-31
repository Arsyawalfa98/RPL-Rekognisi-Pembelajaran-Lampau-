<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Role</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($roles as $role)
        <tr data-id="{{ $role->id }}">
            <td>{{ $role->id }}</td>
            <td>
                <span class="role-name">{{ $role->role }}</span>
                <input type="text" class="form-control role-input" value="{{ $role->role }}" style="display: none;">
            </td>
            <td>
                <button class="btn btn-sm btn-primary edit-btn" data-id="{{ $role->id }}"><i class="fas fa-edit"></i></button>
                <button class="btn btn-sm btn-success save-btn" data-id="{{ $role->id }}" style="display: none;"><i class="fas fa-save"></i></button>
                <button class="btn btn-sm btn-secondary cancel-btn" data-id="{{ $role->id }}" style="display: none;"><i class="fas fa-times"></i></button>
                <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $role->id }}"><i class="fas fa-trash"></i></button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $roles->links() }}