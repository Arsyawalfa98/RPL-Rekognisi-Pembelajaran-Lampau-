@extends('layouts.admin')

@section('main-content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">{{ __('Role') }}</h1>

    @if (session('success'))
        <div class="alert alert-success border-left-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-left-danger" role="alert">
            <ul class="pl-4 my-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8 order-lg-1">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Role</h6>
                </div>

                <div class="card-body">
                    <div class="pl-lg-4">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group focused">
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
                                            <tr>
                                                <td>{{ $role->id }}</td>
                                                <td>
                                                    <span id="role-name-{{ $role->id }}">{{ $role->role }}</span>
                                                    <input type="text" id="role-input-{{ $role->id }}" value="{{ $role->role }}" style="display: none;" class="form-control">
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-primary edit-btn" data-id="{{ $role->id }}"><i class="fas fa-fw fa-edit"></i></button>
                                                    <button class="btn btn-sm btn-success save-btn" data-id="{{ $role->id }}" style="display: none;"><i class="fas fa-fw fa-save"></i></button>
                                                    <button class="btn btn-sm btn-danger cancel-btn" data-id="{{ $role->id }}" style="display: none;"><i class="fas fa-fw fa-times"></i></button>
                                                    <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $role->id }}"><i class="fas fa-fw fa-trash"></i></button>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <form method="POST" action="{{ route('roles.store') }}" autocomplete="off">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @csrf
                        <div class="pl-lg-4">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="form-control-label" for="email">role<span class="small text-danger">*</span></label>
                                        <input type="text" id="role" class="form-control" name="role" placeholder="Nama Role Baru">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Button -->
                        <div class="pl-lg-4">
                            <div class="row">
                                <div class="col text-center">
                                    <button type="submit" class="btn btn-primary">Tambah</button>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>

            </div>

        </div>

    </div>
    <script>
        //1
            document.addEventListener('DOMContentLoaded', function() {
            const addRoleForm = document.getElementById('addRoleForm');
            
            addRoleForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        role: document.getElementById('role').value
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        // Tambahkan role baru ke tabel
                        const tableBody = document.querySelector('table tbody');
                        const newRow = `
                            <tr>
                                <td>${data.data.id}</td>
                                <td>
                                    <span id="role-name-${data.data.id}">${data.data.role}</span>
                                    <input type="text" id="role-input-${data.data.id}" value="${data.data.role}" style="display: none;" class="form-control">
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-primary edit-btn" data-id="${data.data.id}"><i class="fas fa-fw fa-edit"></i></button>
                                    <button class="btn btn-sm btn-success save-btn" data-id="${data.data.id}" style="display: none;"><i class="fas fa-fw fa-save"></i></button>
                                    <button class="btn btn-sm btn-danger cancel-btn" data-id="${data.data.id}" style="display: none;"><i class="fas fa-fw fa-times"></i></button>
                                </td>
                            </tr>
                        `;
                        tableBody.insertAdjacentHTML('beforeend', newRow);

                        // Reset form
                        addRoleForm.reset();

                        // Tampilkan pesan sukses
                        alert(data.message);
                    } else {
                        alert('Gagal menambahkan role');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menambahkan role');
                });
            });
            });
        //2
            document.addEventListener('DOMContentLoaded', function() {
                const editButtons = document.querySelectorAll('.edit-btn');
                const saveButtons = document.querySelectorAll('.save-btn');
                const cancelButtons = document.querySelectorAll('.cancel-btn');
            
                function toggleEditMode(id, isEditing) {
                    const nameSpan = document.getElementById(`role-name-${id}`);
                    const nameInput = document.getElementById(`role-input-${id}`);
                    const editBtn = document.querySelector(`.edit-btn[data-id="${id}"]`);
                    const saveBtn = document.querySelector(`.save-btn[data-id="${id}"]`);
                    const cancelBtn = document.querySelector(`.cancel-btn[data-id="${id}"]`);
            
                    nameSpan.style.display = isEditing ? 'none' : 'inline-block';
                    nameInput.style.display = isEditing ? 'inline-block' : 'none';
                    editBtn.style.display = isEditing ? 'none' : 'inline-block';
                    saveBtn.style.display = isEditing ? 'inline-block' : 'none';
                    cancelBtn.style.display = isEditing ? 'inline-block' : 'none';
                }
            
                editButtons.forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = this.getAttribute('data-id');
                        toggleEditMode(id, true);
                    });
                });
            
                saveButtons.forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = this.getAttribute('data-id');
                        const nameInput = document.getElementById(`role-input-${id}`);
                        
                        fetch(`/roles/${id}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ role: nameInput.value })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                document.getElementById(`role-name-${id}`).textContent = nameInput.value;
                                toggleEditMode(id, false);
                            } else {
                                alert('Gagal menyimpan perubahan');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Terjadi kesalahan saat menyimpan');
                        });
                    });
                });
            
                cancelButtons.forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = this.getAttribute('data-id');
                        const nameSpan = document.getElementById(`role-name-${id}`);
                        const nameInput = document.getElementById(`role-input-${id}`);
                        
                        nameInput.value = nameSpan.textContent; // Reset nilai input
                        toggleEditMode(id, false);
                    });
                });

                
                document.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = this.getAttribute('data-id');
                        if(confirm('Apakah Anda yakin ingin menghapus role ini?')) {
                            deleteRole(id);
                        }
                    });
                });

                function deleteRole(id) {
                    fetch(`/roles/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if(data.success) {
                            alert('Role berhasil dihapus');
                        } else {
                            alert(data.message || 'Gagal menghapus role');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat menghapus role.');
                    })
                    .finally(() => {
                        // Selalu refresh halaman setelah operasi selesai
                        window.location.reload();
                    });
                }
            });
    </script>
@endsection
