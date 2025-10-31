<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl"> <!-- Ubah ke modal-xl untuk akomodasi tabel dokumen -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Data Pendaftar</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <!-- Bagian foto profile yang sudah ada -->
                    <div class="row justify-content-center mb-4">
                        <div class="col-md-4 text-center">
                            <div class="profile-image-container" id="profile_container">
                                <div id="profile_image_container">
                                    @if($user->image)
                                        <img id="edit_image_preview" 
                                         src="" 
                                         alt="Foto Profile" 
                                         class="img-thumbnail rounded-circle"
                                         style="width: 150px; height: 150px; object-fit: cover; display: none;">
                                    @else  
                                        <div id="profile_initial" 
                                            class="rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 150px; height: 150px; background-color: #4e73df; color: white; font-size: 60px; display: none;">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Pendaftar yang sudah ada -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" class="form-control" id="edit_username" name="username" readonly>
                            </div>
                            <div class="form-group">
                                <label>Nama</label>
                                <input type="text" class="form-control" id="edit_name" name="name" readonly>
                            </div>
                            <div class="form-group">
                                <label>No Hp</label>
                                <input type="tel" 
                                       class="form-control" 
                                       id="edit_hp" 
                                       name="hp" 
                                       pattern="[0-9]*" 
                                       inputmode="numeric"
                                       minlength="10"
                                       maxlength="13"
                                       >
                                <small class="text-muted">Hanya angka yang diperbolehkan</small>
                            </div>
                            <div class="form-group">
                                <label>Status Penerimaan <span class="text-danger">*</span></label>
                                <select class="form-control" id="edit_statuspenerimaan" name="statuspenerimaan" >
                                    <option value="" selected disabled>--PILIH STATUS PENERIMAAN--</option>
                                    <option value="1">Submit</option>
                                    <option value="2">Proses Wawancara</option>
                                    <option value="3">Diterima</option>
                                    <option value="4">Ditolak</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Program Studi</label>
                                <input type="text" class="form-control" id="edit_nama_program_studi" name="nama_program_studi" readonly>
                            </div>
                            <div class="form-group">
                                <label>Nama Fakultas</label>
                                <input type="text" class="form-control" id="edit_namaunit" name="namaunit" readonly>
                            </div>
                            <!-- Di edit.blade.php -->
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" 
                                           class="custom-control-input" 
                                           id="edit_is_active" 
                                           name="is_active" 
                                           value="1">
                                    <label class="custom-control-label" for="edit_is_active">
                                        Aktifkan Akun (Jika Tercentang Akun Sudah Aktif)
                                    </label>
                                    <div class="mt-1">
                                        <small class="text-muted">
                                            Status: <span id="status_active" class="font-weight-bold"></span>
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="text" class="form-control" id="show_email" name="show_email" readonly>
                            </div>
                        </div>
                        
                    </div>

                    <!-- Tambahkan Section Dokumen -->
                    <div class="mt-4">
                        <h6 class="font-weight-bold border-bottom pb-2">Dokumen Yang Diupload</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Jenis Dokumen</th>
                                        <th>Status</th>
                                        <th>Waktu Upload</th>
                                        <th>Aksi</th>
                                        <th>Verifikasi</th>
                                    </tr>
                                </thead>
                                <tbody id="dokumen_table">
                                    <!-- Diisi oleh JavaScript -->
                                </tbody>
                            </table>
                        </div>

                        <!-- Catatan Verifikasi -->
                        {{-- <div class="form-group mt-3">
                            <label for="catatan_verifikasi">Catatan Verifikasi</label>
                            <textarea class="form-control" id="catatan_verifikasi" name="catatan_verifikasi" rows="3" 
                                    placeholder="Tambahkan catatan untuk verifikasi dokumen..."></textarea>
                        </div> --}}
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Style yang sudah ada -->
<style>
    .profile-image-container {
        position: relative;
        width: 150px;
        margin: 0 auto;
    }
    
    #profile_initial {
        border: 3px solid #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        font-weight: 500;
        text-transform: uppercase;
    }
    
    .img-thumbnail.rounded-circle {
        border: 3px solid #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    /* Hover effect untuk keduanya */
    #profile_initial:hover,
    .img-thumbnail.rounded-circle:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    }

    /* Tambahan style untuk status dokumen */
    .badge-pending {
        background-color: #f6c23e;
        color: #fff;
    }
    .badge-verified {
        background-color: #1cc88a;
        color: #fff;
    }
    .badge-rejected {
        background-color: #e74a3b;
        color: #fff;
    }
</style>