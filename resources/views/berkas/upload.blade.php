@extends('layouts.admin')

@section('main-content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            {{ $namaForm }}
        </h1>
    </div>
    @if($kode_file === '1')
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">FORMULIR DAFTAR RIWAYAT HIDUP</h6>
            </div>
            <div class="card-body">
                @php
                    $pdfPath = 'files/6.Formulir_Daftar_Riwayat_Hidup_Pemohon_(Form_7_F07).pdf';
                    $encryptedPath = Crypt::encryptString($pdfPath);
                @endphp

                @if(Storage::disk('private')->exists($pdfPath))
                    <div class="text-center">
                        <a href="{{ route('view.pdf', ['encrypted' => $encryptedPath]) }}" 
                        class="btn btn-primary btn-icon-split btn-lg mb-3"
                        target="_blank">
                            <span class="icon text-white-50">
                                <i class="fas fa-file-pdf"></i>
                            </span>
                            <span class="text">Lihat FORMULIR RIWAYAT HIDUP</span>
                        </a>

                        <a href="{{ route('download.pdf', ['encrypted' => $encryptedPath]) }}" 
                        class="btn btn-success btn-icon-split btn-lg mb-3 ml-2">
                            <span class="icon text-white-50">
                                <i class="fas fa-download"></i>
                            </span>
                            <span class="text">Download Formulir</span>
                        </a>
                    </div>
                @else
                    <div class="alert alert-danger">
                        File tidak ditemukan
                    </div>
                @endif
            </div>
        </div>
    @elseif($kode_file === '2')
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">FORMULIR APLIKASI RPL TIPE A (Form_2_F02).pdf</h6>
            </div>
            <div class="card-body">
                @php
                    $pdfPath = 'files/2.Formulir_Aplikasi_RPL_Tipe_A_(Form_2_F02).pdf';
                    $encryptedPath = Crypt::encryptString($pdfPath);
                @endphp

                @if(Storage::disk('private')->exists($pdfPath))
                    <div class="text-center">
                        <a href="{{ route('view.pdf', ['encrypted' => $encryptedPath]) }}" 
                        class="btn btn-primary btn-icon-split btn-lg mb-3"
                        target="_blank">
                            <span class="icon text-white-50">
                                <i class="fas fa-file-pdf"></i>
                            </span>
                            <span class="text">Lihat FORMULIR APLIKASI RPL</span>
                        </a>

                        <a href="{{ route('download.pdf', ['encrypted' => $encryptedPath]) }}" 
                        class="btn btn-success btn-icon-split btn-lg mb-3 ml-2">
                            <span class="icon text-white-50">
                                <i class="fas fa-download"></i>
                            </span>
                            <span class="text">Download Formulir</span>
                        </a>
                    </div>
                @else
                    <div class="alert alert-danger">
                        File tidak ditemukan
                    </div>
                @endif
            </div>
        </div>
    @elseif($kode_file === '3')
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">PEDOMAN RPL UNIVERSITAS PGRI ADI BUANA</h6>
            </div>
            <div class="card-body">
                @php
                    $pdfPath = 'files/PEDOMAN RPL UNIVERSITAS PGRI ADI BUANA SURABAYA_TERBARU.pdf';
                    $encryptedPath = Crypt::encryptString($pdfPath);
                @endphp

                @if(Storage::disk('private')->exists($pdfPath))
                    <div class="text-center">
                        <a href="{{ route('view.pdf', ['encrypted' => $encryptedPath]) }}" 
                        class="btn btn-primary btn-icon-split btn-lg mb-3"
                        target="_blank">
                            <span class="icon text-white-50">
                                <i class="fas fa-file-pdf"></i>
                            </span>
                            <span class="text">Lihat Pedoman RPL</span>
                        </a>

                        <a href="{{ route('download.pdf', ['encrypted' => $encryptedPath]) }}" 
                        class="btn btn-success btn-icon-split btn-lg mb-3 ml-2">
                            <span class="icon text-white-50">
                                <i class="fas fa-download"></i>
                            </span>
                            <span class="text">Download Pedoman</span>
                        </a>
                    </div>
                @else
                    <div class="alert alert-danger">
                        File tidak ditemukan
                    </div>
                @endif
            </div>
        </div>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">DOKUMEN PROGRAM STUDI - ED {{ Auth::user()->nama_program_studi; }}</h6>
            </div>
            <div class="card-body">
                @php
                    $kodeProdi = Auth::user()->kodeunitprodi;
                    // Mendapatkan semua file yang ada
                    $allFiles = Storage::disk('private')->files('files');
                    
                    // Filter file berdasarkan awalan kode prodi
                    $prodiFiles = array_filter($allFiles, function($file) use ($kodeProdi) {
                        $fileName = basename($file);
                        return str_starts_with($fileName, $kodeProdi . '_') || 
                               str_starts_with($fileName, $kodeProdi . '.');
                    });
                @endphp
        
                @if(count($prodiFiles) > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    {{-- <th class="text-center" width="5%">NO</th> --}}
                                    <th class="text-center" width="10%">NAMA DOKUMEN</th>
                                    <th class="text-center" width="20%">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($prodiFiles as $index => $file)
                                    @php
                                        $fileName = basename($file);
                                        // Membuat nama yang lebih readable dan UPPERCASE
                                        $displayName = str_replace(['.pdf', $kodeProdi . '_', $kodeProdi . '.'], '', $fileName);
                                        $displayName = str_replace('_', ' ', $displayName);
                                        $displayName = strtoupper($displayName); // Mengubah ke UPPERCASE
                                        $encryptedPath = Crypt::encryptString($file);
                                    @endphp
                                    <tr>
                                        {{-- <td class="text-center">{{ $index + 1 }}</td> --}}
                                        <td>{{ $displayName }}</td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('view.pdf', ['encrypted' => $encryptedPath]) }}" 
                                                   class="btn btn-primary btn-sm"
                                                   target="_blank">
                                                    <i class="fas fa-file-pdf fa-sm"></i> LIHAT
                                                </a>
                                                <a href="{{ route('download.pdf', ['encrypted' => $encryptedPath]) }}" 
                                                   class="btn btn-success btn-sm ml-2">
                                                    <i class="fas fa-download fa-sm"></i> DOWNLOAD
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        TIDAK ADA DOKUMEN YANG TERSEDIA UNTUK PROGRAM STUDI! <br><b>JIKA BELUM MEMILIH SILAHKAN PILIH PRODI YANG DI DAFTARKAN DI BAGIAN PROFILE!! SEHINGGA FILE ED DAPAT MUNCUL DI KOLOM INI</b> {{ strtoupper($kodeProdi) }}.
                    </div>
                @endif
            </div>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Form Upload Berkas</h6>
        </div>
        <div class="card-body">
            <!-- Status berkas saat ini -->
            @if($berkas)
                <div class="alert alert-info mb-4">
                    <h6 class="font-weight-bold">Status Berkas Terakhir:</h6>
                    <p class="mb-0">
                        Nama File: {{ $berkas->nama_berkas }}<br>
                        Diupload pada: {{ $berkas->waktu_upload->format('d M Y H:i') }}<br>
                        Status: 
                        @if($berkas->status == 'pending')
                            <span class="badge badge-warning">Menunggu Verifikasi</span>
                        @elseif($berkas->status == 'verified')
                            <span class="badge badge-success">Terverifikasi</span>
                        @else
                            <span class="badge badge-danger">Ditolak</span>
                        @endif
                        @if($berkas->keterangan)
                            <br>
                            Keterangan: {{ $berkas->keterangan }}
                        @endif
                    </p>
                </div>
            @endif

            <!-- Form upload -->
            <form id="uploadForm" action="{{ route('berkas.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="kode_file" value="{{ $kode_file }}">
                
                <div class="form-group">
                    <label>Upload File PDF (Maksimal 10MB)</label>
                    <div class="custom-file">
                        <input type="file" 
                               class="custom-file-input @error('berkas') is-invalid @enderror" 
                               id="berkas" 
                               name="berkas"
                               accept="application/pdf"
                               required>
                        <label class="custom-file-label" for="berkas">Pilih file...</label>
                        @error('berkas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <small class="form-text text-muted">
                        File akan otomatis terupload setelah dipilih
                    </small>
                </div>
            </form>
        </div>
    </div>

    <!-- Riwayat Upload -->
    @if($berkas)
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi File</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th width="200">Nama File</th>
                            <td>{{ $berkas->nama_berkas }}</td>
                        </tr>
                        <tr>
                            <th>Ukuran</th>
                            <td>{{ number_format($berkas->ukuran_berkas / 1024 / 1024, 2) }} MB</td>
                        </tr>
                        <tr>
                            <th>Tipe File</th>
                            <td>{{ strtoupper($berkas->tipe_berkas) }}</td>
                        </tr>
                        <tr>
                            <th>Waktu Upload</th>
                            <td>{{ $berkas->waktu_upload->format('d M Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($berkas->status == 'pending')
                                    <span class="badge badge-warning">Menunggu Verifikasi</span>
                                @elseif($berkas->status == 'verified')
                                    <span class="badge badge-success">Terverifikasi</span>
                                @else
                                    <span class="badge badge-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Aksi</th>
                            <td>
                                <a href="{{ route('berkas.download', $berkas->id_upload) }}" 
                                   class="btn btn-info btn-sm">
                                    <i class="fas fa-download"></i> Download File
                                </a>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const uploadForm = document.getElementById('uploadForm');
    const fileInput = document.getElementById('berkas');

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            const file = this.files[0];
            
            // Validasi tipe file
            if (file.type !== 'application/pdf') {
                Swal.fire({
                    title: 'Error!',
                    text: 'File harus dalam format PDF',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    timer: 3000, // Tutup setelah 3 detik
                    timerProgressBar: true
                });
                this.value = ''; // Reset input
                return;
            }

            // Validasi ukuran file (10MB)
            if (file.size > 10 * 1024 * 1024) {
                Swal.fire({
                    title: 'Error!',
                    text: 'Ukuran file maksimal 10MB',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    timer: 3000,
                    timerProgressBar: true
                });
                this.value = ''; // Reset input
                return;
            }

            // Update label
            $(this).next('.custom-file-label').html(file.name);

            // Tampilkan loading
            Swal.fire({
                title: 'Mengupload File...',
                html: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Siapkan form data
            const formData = new FormData(uploadForm);

            // Kirim file menggunakan AJAX
            $.ajax({
                url: uploadForm.action,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Berkas berhasil diupload',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        timer: 2000,
                        timerProgressBar: true
                    }).then((result) => {
                        // Reload halaman baik karena timer habis atau tombol OK ditekan
                        if (result.dismiss === Swal.DismissReason.timer || result.isConfirmed) {
                            window.location.reload();
                        }
                    });
                },
                error: function(xhr) {
                    let errorMessage = 'Gagal mengupload file';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        title: 'Error!',
                        text: errorMessage,
                        icon: 'error',
                        confirmButtonText: 'OK',
                        timer: 3000,
                        timerProgressBar: true
                    });
                    fileInput.value = ''; // Reset input
                }
            });
        }
    });
});
</script>
@endpush