$(document).ready(function() {
    // Fungsi untuk memuat data users
    window.fetchUsers = function(page = 1) {
        var search = $('#search').val();
        var is_active = $('#is_active').val();
        var statuspenerimaan = $('#statuspenerimaan').val();
        
        // Tampilkan loading
        $('#users-table').html('<div class="text-center my-5"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>');

        $.ajax({
            url: '/pendaftar-rpl',
            type: 'GET',
            data: {
                page: page,
                search: search,
                is_active: is_active,
                statuspenerimaan: statuspenerimaan
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if(response.trim() === '') {
                    // Jika response kosong, tampilkan tabel kosong
                    $('#users-table').html(`
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Name</th>
                                        <th>No Hp</th>
                                        <th>Email</th>
                                        <th>Nama Unit Yang Di Pilih</th>
                                        <th>Nama Fakultas Prodi</th>
                                        <th>Akun Aktif</th>
                                        <th>Status Penerimaan</th>
                                        <th>Akun Mendaftar</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="10" class="text-center">Tidak ada data yang ditemukan</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    `);
                } else {
                    $('#users-table').html(response);
                }
            },
            error: function(xhr) {
                // Jika terjadi error, tampilkan tabel kosong
                $('#users-table').html(`
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Name</th>
                                    <th>No Hp</th>
                                    <th>Email</th>
                                    <th>Nama Unit Yang Di Pilih</th>
                                    <th>Nama Fakultas Prodi</th>
                                    <th>Akun Aktif</th>
                                    <th>Status Penerimaan</th>
                                    <th>Akun Mendaftar</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="10" class="text-center">Tidak ada data yang ditemukan</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                `);
            }
        });
    };

    // Edit data function
    window.editData = function(user) {
        // Reset form dan event handlers
        $('#editForm').off('submit');
        $('#editForm')[0].reset();
        
        // Set action URL dan form values
        $('#editForm').attr('action', '/pendaftar-rpl/' + user.id);
        $('#edit_username').val(user.username);
        $('#edit_name').val(user.name);
        $('#edit_hp').val(user.hp);
        $('#edit_statuspenerimaan').val(user.statuspenerimaan);
        $('#edit_nama_program_studi').val(user.nama_program_studi);
        $('#edit_namaunit').val(user.namaunit);
        $('#show_email').val(user.email);
        
        // Set checkbox state
        const isActive = parseInt(user.is_active);
        $('#edit_is_active').prop('checked', isActive === 1);

        // Handle profile picture atau inisial
        if (user.image) {
            $('#edit_image_preview')
                .attr('src', '/storage/images/' + user.image)
                .show();
            $('#profile_initial').hide();
        } else {
            $('#edit_image_preview').hide();
            const initial = user.name.charAt(0);
            $('#profile_initial')
                .text(initial)
                .show();
        }
        
        // Ambil data dokumen
        $.ajax({
            url: '/pendaftar-rpl/get-documents/' + user.id,
            method: 'GET',
            success: function(response) {
                const dokumenTable = $('#dokumen_table');
                dokumenTable.empty();
                
                response.documents.forEach(function(doc) {
                    const row = `
                        <tr>
                            <td class="dokumen-nama">${getNamaJenisDokumen(doc.kode_file)}</td>
                            <td class="dokumen-status">${getStatusBadge(doc.status)}</td>
                            <td class="dokumen-waktu">${formatDate(doc.waktu_upload)}</td>
                            <td>
                                <a href="/berkas/download/${doc.id_upload}" 
                                    class="btn btn-sm btn-primary"
                                    download>
                                    <i class="fas fa-download"></i> Unduh
                                </a>
                                <a href="/berkas/view/${doc.id_upload}" 
                                    class="btn btn-sm btn-info ml-1"
                                    title="Lihat File"
                                    target="_blank">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                            </td>
                            <td>
                                <select class="form-control dokumen-verifikasi mb-2" data-doc-id="${doc.id_upload}">
                                    <option value="pending">Pending</option>
                                    <option value="verified">Terverifikasi</option>
                                    <option value="rejected">Ditolak</option>
                                </select>
                                <textarea class="form-control catatan-verifikasi" 
                                         data-doc-id="${doc.id_upload}"
                                         rows="2" 
                                         placeholder="Catatan verifikasi...">${doc.keterangan || ''}</textarea>
                            </td>
                        </tr>
                    `;
                    dokumenTable.append(row);
                    
                    // Set nilai awal status
                    $(`select[data-doc-id="${doc.id_upload}"]`).val(doc.status);
                    
                    // Handle perubahan status dan catatan
                    $(`select[data-doc-id="${doc.id_upload}"], textarea[data-doc-id="${doc.id_upload}"]`)
                        .off('change blur')
                        .on('change blur', function() {
                            const docId = $(this).data('doc-id');
                            const status = $(`select[data-doc-id="${docId}"]`).val();
                            const catatan = $(`textarea[data-doc-id="${docId}"]`).val();
                            updateDokumenStatus(docId, status, catatan);
                        });
                });
            }
        });

        // Handle form submission
        $('#editForm').on('submit', function(e) {
            e.preventDefault();
            
            var formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('hp', $('#edit_hp').val());
            formData.append('statuspenerimaan', $('#edit_statuspenerimaan').val());
            formData.append('is_active', $('#edit_is_active').is(':checked') ? '1' : '0');
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

            $.ajax({
                type: "POST",
                url: $(this).attr('action'),
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#editModal').modal('hide');
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.message,
                            timer: 1500
                        }).then(() => {
                            fetchUsers(1);
                        });
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'Terjadi kesalahan';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMessage = Object.values(xhr.responseJSON.errors).flat().join('\n');
                    }
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMessage
                    });
                }
            });
        });

        // Tampilkan modal
        $('#editModal').modal('show');
    };

    // Helper Functions
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function getNamaJenisDokumen(kode) {
        const jenis = {
            '1': 'CURRICULUM VITAE',
            '2': 'FORMULIR APLIKASI RPL TIPE A',
            '3': 'FORMULIR EVALUASI DIRI RPL TIPE A'
        };
        return jenis[kode] || 'Unknown';
    }

    function getStatusBadge(status) {
        const badges = {
            'pending': '<span class="badge badge-warning">Pending</span>',
            'verified': '<span class="badge badge-success">Terverifikasi</span>',
            'rejected': '<span class="badge badge-danger">Ditolak</span>'
        };
        return badges[status] || badges.pending;
    }

    // Update dokumen status function
    window.updateDokumenStatus = function(docId, status, catatan) {
        $.ajax({
            url: '/berkas/update-status/' + docId,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                status: status,
                keterangan: catatan
            },
            success: function(response) {
                if(response.success) {
                    const row = $(`select[data-doc-id="${docId}"]`).closest('tr');
                    row.find('.dokumen-status').html(getStatusBadge(status));
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Status dan catatan dokumen berhasil diperbarui',
                        timer: 1500
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Terjadi kesalahan saat memperbarui status'
                });
            }
        });
    };

    // Delete data function
    window.deleteData = function(userId, userName) {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: `Akan menghapus data ${userName} beserta semua file yang telah diupload?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/pendaftar-rpl/${userId}`,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if(response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                fetchUsers(1);
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Terjadi kesalahan saat menghapus data'
                        });
                    }
                });
            }
        });
    };

    // Print data function
    window.printData = function(userId) {
        let printWindow = window.open(`/pendaftar-rpl/${userId}/print`, '_blank');
        printWindow.focus();
    };

    // Handle filter form
    $('#filterForm').on('submit', function(e) {
        e.preventDefault();
        fetchUsers(1);
    });

    // Handle select changes
    $('#is_active, #statuspenerimaan').on('change', function() {
        fetchUsers(1);
    });

    // Handle search dengan debounce
    var searchTimer;
    $('#search').on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            fetchUsers(1);
        }, 300);
    });

    // Handle pagination
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        var page = $(this).attr('href').split('page=')[1];
        fetchUsers(page);
        
        $('html, body').animate({
            scrollTop: $("#users-table").offset().top - 100
        }, 200);
    });

    // Initial load
    fetchUsers(1);
});