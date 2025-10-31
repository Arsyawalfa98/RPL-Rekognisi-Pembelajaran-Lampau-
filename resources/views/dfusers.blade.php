@extends('layouts.admin')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">{{ __('Daftar Users') }}</h1>

    @if (session('success'))
        <div class="alert alert-success border-left-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Filter dan Pencarian -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <form id="search-form">
                        <div class="form-row">
                            <div class="col-md-4 mb-3">
                                <select name="role" id="role" class="form-control">
                                    <option value="">Pilih Role</option>
                                    @foreach($Roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->role }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <select name="is_active" id="is_active" class="form-control">
                                    <option value="">Status Aktif</option>
                                    <option value="1">Aktif</option>
                                    <option value="0">Non-Aktif</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <input type="text" name="search" id="search" class="form-control" placeholder="Cari...">
                            </div>
                        </div>
                    </form>
                </div>
                
                <!-- Button Sinkron Siakad User - Hanya untuk Admin -->
                @if(auth()->user()->role == '1')
                <div class="col-md-4 text-right">
                    <a href="{{ route('users.sync-siakad') }}" class="btn btn-warning btn-icon-split">
                        <span class="icon text-white-50">
                            <i class="fas fa-sync-alt"></i>
                        </span>
                        <span class="text">Sinkron Siakad User</span>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Tabel Users -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Users</h6>
        </div>
        <div class="card-body">
            <div id="users-table">
                @include('tabel_users')
            </div>
        </div>
    </div>
@endsection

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
                // Hapus baris tabel secara visual
                $(`#user-row-${userId}`).fadeOut(300, function() {
                    $(this).remove();
                    // Cek jika tabel kosong
                    if ($('tbody tr').length === 0) {
                        $('tbody').append(`
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data yang ditemukan</td>
                            </tr>
                        `);
                    }
                });

                // Tampilkan notifikasi sukses
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'User berhasil dihapus',
                    icon: 'success',
                    timer: 1500,
                    timerProgressBar: true,
                    showConfirmButton: false
                });

                // Refresh tabel
                setTimeout(() => {
                    fetchUsers(1);
                }, 1500);
            }
        });
    }).fail(function() {
        confirmDeleteWithoutFileCount(userId, userName);
    });
}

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
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $(`#user-row-${userId}`).fadeOut(300, function() {
                $(this).remove();
                if ($('tbody tr').length === 0) {
                    $('tbody').append(`
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data yang ditemukan</td>
                        </tr>
                    `);
                }
            });

            Swal.fire({
                title: 'Berhasil!',
                text: 'User berhasil dihapus',
                icon: 'success',
                timer: 1500,
                timerProgressBar: true,
                showConfirmButton: false
            });

            setTimeout(() => {
                fetchUsers(1);
            }, 1500);
        }
    });
}

function fetchUsers(page = 1) {
    var search = $('#search').val();
    var role = $('#role').val();
    var is_active = $('#is_active').val();

    $('#users-table').html('<div class="text-center my-5"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>');

    $.ajax({
        url: '{{ route("dfusers.index") }}',
        type: 'GET',
        data: {
            page: page,
            search: search,
            role: role,
            is_active: is_active
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            $('#users-table').html(response);
        },
        error: function(xhr, status, error) {
            console.error("Error:", error);
            $('#users-table').html(`
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    Terjadi kesalahan saat memuat data. 
                    <button type="button" class="btn btn-link" onclick="fetchUsers(1)">
                        Coba lagi
                    </button>
                </div>
            `);
        }
    });
}

$(document).ready(function() {
    // Hapus event handler lama
    $('.delete-form').off('submit');

    // Initial load
    fetchUsers(1);

    // Handle pagination clicks
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        var page = $(this).attr('href').split('page=')[1];
        fetchUsers(page);
        
        // Scroll ke atas tabel
        $('html, body').animate({
            scrollTop: $("#users-table").offset().top - 100
        }, 200);
    });

    // Handle form submission
    $('#search-form').on('submit', function(e) {
        e.preventDefault();
        fetchUsers(1);
    });

    // Handle select changes dengan delay
    var selectTimer;
    $('#role, #is_active').on('change', function() {
        clearTimeout(selectTimer);
        selectTimer = setTimeout(function() {
            fetchUsers(1);
        }, 300);
    });

    // Handle search dengan debounce
    var searchTimer;
    $('#search').on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            fetchUsers(1);
        }, 500);
    });
});
</script>
@endpush