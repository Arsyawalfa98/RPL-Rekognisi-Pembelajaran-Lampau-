<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NO</th>
                <th>Username</th>
                <th>Name</th>
                <th>Role</th>
                <th>Akun Aktif</th>
                <th>Akun Di buat</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse ($dfusers as $user)
            <tr id="user-row-{{ $user->id }}">
                <td>{{ $no++ }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->name }}</td>
                <td>
                    @foreach ($Roles as $role)
                        @if($user->role == $role->id)
                            {{ $role->role}}
                        @endif
                    @endforeach
                </td>
                <td>
                    @if($user->is_active == 1)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Non-Aktif</span>
                    @endif
                </td>
                <td>{{ $user->created_at->format('d M Y H:i') }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <div>
                            <a href="{{ route('users.edit', $user->id) }}" 
                               class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </div>
                        &nbsp;||&nbsp;
                        <div>
                            <form id="delete-form-{{ $user->id }}" 
                                  action="{{ route('users.destroy', $user->id) }}" 
                                  method="POST" 
                                  class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" 
                                        class="btn btn-danger btn-sm" 
                                        onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                        &nbsp;||&nbsp;
                        @if(auth()->user()->role == '1')
                        <div>
                            <a href="{{ route('users.login_as', $user->id) }}" 
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-user-secret"></i> Login as
                            </a>
                        </div>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data yang ditemukan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $dfusers->appends(request()->except('page'))->links() }}
</div>

@push('scripts')
<script>
function confirmDelete(userId, userName) {
    if (userId === {{ auth()->id() }}) {
        Swal.fire({
            title: 'Tidak Diizinkan!',
            text: 'Anda tidak dapat menghapus akun yang sedang digunakan',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return;
    }

    // Cek jumlah berkas dengan AJAX
    $.get(`/api/users/${userId}/berkas-count`, function(response) {
        let fileInfo = response.count > 0 
            ? `<br>User ini memiliki ${response.count} file yang juga akan dihapus.`
            : '';

        Swal.fire({
            title: 'Anda yakin?',
            html: `Akan menghapus user <b>${userName}</b>${fileInfo}<br>
                   <small class="text-danger">Tindakan ini tidak dapat dibatalkan!</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return $.ajax({
                    url: $('#delete-form-' + userId).attr('action'),
                    type: 'POST',
                    data: $('#delete-form-' + userId).serialize(),
                    beforeSend: function() {
                        Swal.showLoading();
                    }
                }).catch(error => {
                    Swal.showValidationMessage(
                        `Request failed: ${error.responseJSON?.message || 'Terjadi kesalahan'}`
                    );
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'User berhasil dihapus',
                    icon: 'success',
                    timer: 2000,
                    timerProgressBar: true
                }).then(() => {
                    // Refresh halaman atau update tabel
                    fetchUsers(1);
                });
            }
        });
    }).fail(function() {
        // Fallback jika gagal mendapatkan jumlah berkas
        confirmDeleteWithoutFileCount(userId, userName);
    });
}

// Fungsi fallback jika gagal mendapatkan jumlah berkas
function confirmDeleteWithoutFileCount(userId, userName) {
    Swal.fire({
        title: 'Anda yakin?',
        html: `Akan menghapus user <b>${userName}</b><br>
               <small class="text-danger">Tindakan ini tidak dapat dibatalkan!</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal',
        showLoaderOnConfirm: true,
        preConfirm: () => {
            return $.ajax({
                url: $('#delete-form-' + userId).attr('action'),
                type: 'POST',
                data: $('#delete-form-' + userId).serialize(),
                beforeSend: function() {
                    Swal.showLoading();
                }
            }).catch(error => {
                Swal.showValidationMessage(
                    `Request failed: ${error.responseJSON?.message || 'Terjadi kesalahan'}`
                );
            });
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Berhasil!',
                text: 'User berhasil dihapus',
                icon: 'success',
                timer: 2000,
                timerProgressBar: true
            }).then(() => {
                fetchUsers(1);
            });
        }
    });
}

$(document).ready(function() {
    // Hapus event handler lama jika ada
    $('.delete-form').off('submit');
});
</script>
@endpush