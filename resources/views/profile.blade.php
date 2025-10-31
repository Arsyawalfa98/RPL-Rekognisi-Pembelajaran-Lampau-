@extends('layouts.admin')

@section('main-content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">
        @if(isset($isSyncMode) && $isSyncMode)
            {{ __('Sinkronisasi User dari Siakad') }}
        @else
            {{ __('Profile') }}
        @endif
    </h1>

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

        <div class="col-lg-4 order-lg-2">

            <div class="card shadow mb-4">
                <div class="card-profile-image mt-4">
                    @if(isset($isSyncMode) && $isSyncMode)
                        <div class="rounded-circle avatar-initial font-weight-bold" 
                             id="profile-image"
                             style="font-size: 60px; height: 180px; width: 180px; display: flex; align-items: center; justify-content: center; background-color: #e9ecef; color: #495057;">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                    @else
                        @if($user->image)
                            <img src="{{ Storage::url('images/' . $user->image) }}" 
                                 class="rounded-circle avatar-image" 
                                 id="profile-image"
                                 style="font-size: 60px; height: 180px; width: 180px;" 
                                 alt="Profile Image">
                        @else
                            <div class="rounded-circle avatar-initial font-weight-bold" 
                                 id="profile-image"
                                 style="font-size: 60px; height: 180px; width: 180px; display: flex; align-items: center; justify-content: center; background-color: #e9ecef; color: #495057;">
                                {{ $user->name ? $user->name[0] : 'U' }}
                            </div>
                        @endif
                    @endif
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="text-center">
                                @if(isset($isSyncMode) && $isSyncMode)
                                    <h5 class="font-weight-bold">Sinkronisasi User Baru</h5>
                                    <p class="text-muted">Pilih user dari Siakad untuk disinkronkan</p>
                                @else
                                    <h5 class="font-weight-bold">{{ $user->name }}</h5>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-lg-8 order-lg-1">

            <div class="card shadow mb-4">

                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        @if(isset($isSyncMode) && $isSyncMode)
                            Sinkronisasi User dari Siakad
                        @else
                            Akun
                        @endif
                    </h6>
                    @if(Auth::user()->role == 1 || Auth::user()->role == '1')
                        <a href="{{ route('dfusers.index') }}" class="btn btn-primary">
                            {{ __('Daftar Users') }}
                        </a>
                    @endif
                </div>

                <div class="card-body">
                @if(isset($isSyncMode) && $isSyncMode)
                    <form method="POST" action="{{ route('users.sync-siakad.store') }}" enctype="multipart/form-data" autocomplete="off">
                @elseif($isAdminEditing)
                    <form method="POST" action="{{ route('users.update', $user->id) }}" enctype="multipart/form-data" autocomplete="off">
                    @method('PUT')
                @else
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" autocomplete="off">
                @endif
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        
                        @if(!isset($isSyncMode) || !$isSyncMode)
                            <input type="hidden" name="_method" value="PUT">
                        @endif

                        <!-- Hidden fields untuk mode sinkronisasi -->
                        @if(isset($isSyncMode) && $isSyncMode)
                            <input type="hidden" name="idpegawai" id="idpegawai" value="">
                            <input type="hidden" name="username" id="username" value="">
                        @endif

                        <h6 class="heading-small text-muted mb-4">
                            @if(isset($isSyncMode) && $isSyncMode)
                                Informasi User dari Siakad
                            @else
                                User information
                            @endif
                        </h6>

                        <div class="pl-lg-4">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group focused">
                                        <label class="form-control-label" for="name">
                                            Name<span class="small text-danger">*</span>
                                            @if(isset($isSyncMode) && $isSyncMode)
                                                <small class="text-muted">(Ketik minimal 3 karakter untuk mencari)</small>
                                            @endif
                                        </label>
                                        @if(isset($isSyncMode) && $isSyncMode)
                                            <input type="text" 
                                                   id="name" 
                                                   class="form-control" 
                                                   name="name" 
                                                   placeholder="Ketik nama untuk mencari di Siakad..." 
                                                   value="{{ old('name') }}"
                                                   autocomplete="off">
                                            <div id="name-suggestions" class="dropdown-menu" style="display: none; width: 100%; max-height: 200px; overflow-y: auto;"></div>
                                        @else
                                            <input type="text" id="name" class="form-control" name="name" placeholder="Name" value="{{ old('name', $user->name) }}">
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Username field untuk mode sinkronisasi -->
                            @if(isset($isSyncMode) && $isSyncMode)
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group focused">
                                            <label class="form-control-label" for="username_display">Username</label>
                                            <input type="text" id="username_display" class="form-control" placeholder="Username akan muncul setelah memilih user" readonly>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if (Auth::user()->role == 1 || Auth::user()->role == 1)
                                @php
                                    // Mengambil semua role dari database
                                    $allRoles = \App\Models\Roles::all();
                                    
                                    // Mengambil role ID dari user saat ini
                                    $userRoleId = isset($isSyncMode) && $isSyncMode ? '2' : $user->role;
                                @endphp
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="form-control-label" for="roles">Role<span class="small text-danger">*</span></label>
                                            <div>
                                                @foreach($allRoles as $role)
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" 
                                                            name="role" 
                                                            id="role-{{ $role->id }}" 
                                                            value="{{ $role->id }}"
                                                            {{ $role->id == $userRoleId ? 'checked' : '' }}
                                                            @if(isset($isSyncMode) && $isSyncMode && $role->id == '2') checked @endif
                                                            required>
                                                        <label class="form-check-label" for="role-{{ $role->id }}">
                                                            {{ $role->role }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if (Auth::user()->role == '1' || Auth::user()->role == 1)
                                @php
                                    $isActive = isset($isSyncMode) && $isSyncMode ? 1 : $user->is_active;
                                @endphp
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="form-control-label" for="is_active">Status Akun <span class="small text-danger">*</span></label>
                                            <div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ $isActive ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="is_active">
                                                        Aktif
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                @php
                                    $isActive = $user->is_active;
                                @endphp
                                <div class="col-lg-20">
                                    <div class="form-group" style="text-align:center">
                                        <label class="form-control-label" for="statusakun">Status Akun</label>
                                        <div>
                                            @if($user->is_active == 1)
                                                <span class="badge badge-success col-lg-8">Akun Sudah Aktif</span>
                                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ $isActive ? 'checked' : '' }} hidden>
                                            @else
                                                <span class="badge badge-danger col-lg-8">Akun Belum Aktif</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group focused">
                                        <label class="form-control-label" for="nik">NIK</label>
                                        <input type="text" id="nik" class="form-control" name="nik" placeholder="NIK" value="{{ old('nik', $user->nik ?? '') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Tempat Lahir (Kolom 6 dari 12) -->
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="tempat_lahir">Tempat Lahir</label>
                                        <input type="text" id="tempat_lahir" name="tempat_lahir" class="form-control" placeholder="Masukkan tempat lahir" value="{{ old('tempat_lahir', $user->tempat_lahir ?? '') }}">
                                    </div>
                                </div>
                            
                                <!-- Tanggal Lahir (Date Picker - Kolom 6 dari 12) -->
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="tanggal_lahir">Tanggal Lahir</label>
                                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control" 
                                            value="{{ old('tanggal_lahir', ($user->tanggal_lahir ?? null) ? \Carbon\Carbon::parse($user->tanggal_lahir)->format('Y-m-d') : '') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="form-control-label" for="email">Email address<span class="small text-danger">*</span></label>
                                        <input type="email" id="email" class="form-control" name="email" placeholder="example@example.com" value="{{ old('email', $user->email ?? '') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Jenis Kelamin -->
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Jenis Kelamin</label>
                                        <div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="jk" id="jk_pria" value="L" {{ ($user->jk ?? '') == 'L' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="jk_pria">
                                                    Pria
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="jk" id="jk_wanita" value="P" {{ ($user->jk ?? '') == 'P' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="jk_wanita">
                                                    Wanita
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Alamat -->
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="alamat">Alamat</label>
                                        <input type="text" id="alamat" name="alamat" class="form-control" value="{{ old('alamat', $user->alamat ?? '') }}" placeholder="Masukkan alamat">
                                    </div>
                                </div>
                            
                                <!-- Nomor HP -->
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="hp">Nomor HP</label>
                                        <input type="text" id="hp" name="hp" class="form-control" value="{{ old('hp', $user->hp ?? '') }}" placeholder="Masukkan nomor HP">
                                    </div>
                                </div>

                                <!-- Nama Unit -->
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="namaunit">Nama Unit</label>
                                        <input type="text" id="namaunit" name="namaunit" class="form-control" value="{{ old('namaunit', $user->namaunit ?? '') }}" placeholder="Masukkan nama unit" disabled>
                                    </div>
                                </div>
                            
                                <!-- Nama Program Studi Yang Ditempuh-->
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        @if(isset($isSyncMode) && $isSyncMode)
                                            <label class="form-control-label" for="nama_program_studi">Nama Program Studi <span class="small text-danger">*</span></label>
                                        @elseif ($user->role == '1' || $isAdminEditing)
                                            <label class="form-control-label" for="nama_program_studi">Nama Program Studi / Nama Program Studi Yang Ditempuh</label>
                                        @elseif ($user->role == '3' || $user->role == '4' || $user->role == '5')
                                            @if($isAdminEditing) 
                                                <label class="form-control-label" for="nama_program_studi">Nama Program Studi Yang Ditempuh</label>
                                            @else
                                                <label class="form-control-label" for="nama_program_studi">Nama Program Studi</label>
                                            @endif
                                        @elseif ($user->role == '2')
                                            <label class="form-control-label" for="nama_program_studi">Nama Program Studi Yang Ditempuh</label>
                                        @endif
                                        <select id="nama_program_studi" name="nama_program_studi" class="form-control" @if(isset($isSyncMode) && $isSyncMode) required @endif>
                                            <option value="">Pilih Program Studi</option>
                                            @foreach($allDataProdi as $prodi)
                                                @php
                                                    $prodiInfo = $prodi['prodi_yang_ditempuh'];
                                                    $prodiParts = explode(' , ', $prodiInfo);
                                                    $kodeunit = $prodiParts[0] ?? '';
                                                    $namaProdi = $prodiParts[1] ?? $prodiInfo;
                                                @endphp
                                                <option value="{{ $prodiInfo }}" {{ ($user->nama_program_studi ?? '') == $namaProdi ? 'selected' : '' }}>
                                                    {{ $namaProdi }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                                <!-- Upload Gambar - Hanya untuk mode normal -->
                                @if(!isset($isSyncMode) || !$isSyncMode)
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="image">Upload Gambar</label>
                                        <div class="custom-file">
                                            <input type="file" 
                                                class="custom-file-input" 
                                                id="image" 
                                                name="image" 
                                                accept="image/*" 
                                                onchange="uploadImage(this)">
                                            <label class="custom-file-label" for="image">Pilih foto...</label>
                                        </div>
                                        <small class="form-text text-muted">
                                            Format yang diizinkan: JPG, JPEG, PNG (Max. 2MB)
                                        </small>
                                    </div>
                                </div>
                                @endif
                            
                                <!-- Status Penerimaan - Hanya untuk mode normal -->
                                @if(!isset($isSyncMode) || !$isSyncMode)
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="statuspenerimaan">Status Penerimaan</label>
                                        <div>
                                            @if(($user->statuspenerimaan ?? 0) == 1)
                                                <span class="badge badge-success">Diterima</span>
                                            @else
                                                <span class="badge badge-danger">Belum Diterima</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- Reset Password Section - Hanya untuk mode normal -->
                            @if(!isset($isSyncMode) || !$isSyncMode)
                            <br>
                            <div class="row">
                                <button type="button" id="toggleResetPassword" class="btn btn-primary">Reset Password</button>
                            </div>
                            <br><br>
                            <div id="resetPasswordForm" class="row" style="display: none;">
                                @if(Auth::user()->role == '1' && $isAdminEditing)
                                {{-- Form untuk admin --}}
                                <div class="col-lg-10">
                                    <div class="form-group">
                                        <label class="form-control-label" for="new_password_random">New Password</label>
                                        <div class="input-group">
                                            <input type="text" id="new_password_random" class="form-control" name="new_password_random" readonly>
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-secondary" id="generatePasswordBtn">
                                                    Generate Password
                                                </button>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">
                                            Klik Generate Password untuk membuat password baru secara otomatis
                                        </small>
                                    </div>
                                </div>
                                @else
                                    <div class="col-lg-4">
                                        <div class="form-group focused">
                                            <label class="form-control-label" for="current_password">Current password</label>
                                            <input type="password" id="current_password" class="form-control" name="current_password" placeholder="Current password">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group focused">
                                            <label class="form-control-label" for="new_password">New password</label>
                                            <input type="password" id="new_password" class="form-control" name="new_password" placeholder="New password">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group focused">
                                            <label class="form-control-label" for="confirm_password">Confirm password</label>
                                            <input type="password" id="confirm_password" class="form-control" name="password_confirmation" placeholder="Confirm password">
                                        </div>
                                    </div>
                                @endif
                            </div>
                            @endif

                            <!-- Password info untuk mode sinkronisasi -->
                            @if(isset($isSyncMode) && $isSyncMode)
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i>
                                        <strong>Informasi:</strong> User yang disinkronkan dari Siakad akan dibuat tanpa password lokal (NULL).
                                        <br>User tersebut harus login melalui sistem Siakad dengan username dan password Siakad mereka.
                                        <br>Sistem akan otomatis memverifikasi ke database Siakad saat user login.
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Alert untuk user yang sudah ada di local (mode sinkronisasi) -->
                            @if(isset($isSyncMode) && $isSyncMode)
                            <div id="user-exists-alert" class="row" style="display: none;">
                                <div class="col-lg-12">
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <strong>Peringatan:</strong> User ini sudah ada di database lokal dan tidak dapat disinkronkan lagi.
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Button -->
                        <div class="pl-lg-4">
                            <div class="row">
                                <div class="col text-center">
                                    @if(isset($isSyncMode) && $isSyncMode)
                                        <button type="submit" class="btn btn-warning" id="sync-submit-btn" disabled>
                                            <i class="fas fa-sync-alt"></i> Sinkronkan User
                                        </button>
                                        <a href="{{ route('dfusers.index') }}" class="btn btn-secondary ml-2">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </a>
                                    @else
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<style>
    .card-profile-image {
        position: relative;
        text-align: center;
        padding: 15px;
    }
    
    .avatar-image,
    .avatar-initial {
        margin: 0 auto;
        border: 3px solid #fff;
        box-shadow: 0 0 20px rgba(0, 0, 0, .2);
        transition: all 0.3s ease;
    }
    
    .avatar-initial {
        font-weight: bold;
        text-transform: uppercase;
    }
    
    .custom-file-input {
        cursor: pointer;
    }
    
    .custom-file-label {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Styling untuk autocomplete dropdown */
    #name-suggestions {
        position: absolute;
        top: 100%;
        left: 0;
        z-index: 1000;
        border: 1px solid #dee2e6;
        border-radius: 0.25rem;
        background-color: #fff;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }

    #name-suggestions .dropdown-item {
        padding: 0.5rem 1rem;
        cursor: pointer;
        border-bottom: 1px solid #f8f9fa;
    }

    #name-suggestions .dropdown-item:hover {
        background-color: #f8f9fa;
    }

    #name-suggestions .dropdown-item.exists-local {
        background-color: #f8d7da;
        color: #721c24;
    }

    #name-suggestions .dropdown-item.exists-local:hover {
        background-color: #f1b0b7;
    }

    .form-group {
        position: relative;
    }
</style>

<script>
@if(isset($isSyncMode) && $isSyncMode)
// JavaScript untuk mode sinkronisasi
let searchTimeout;
let selectedUserData = null;

$(document).ready(function() {
    // Autocomplete untuk nama user
    $('#name').on('input', function() {
        const searchTerm = $(this).val();
        
        clearTimeout(searchTimeout);
        
        if (searchTerm.length < 3) {
            $('#name-suggestions').hide();
            clearUserData();
            return;
        }

        searchTimeout = setTimeout(function() {
            searchSiakadUsers(searchTerm);
        }, 300);
    });

    // Hide suggestions ketika click di luar
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#name, #name-suggestions').length) {
            $('#name-suggestions').hide();
        }
    });

    // Handle form submission
    $('form').on('submit', function(e) {
        if (!selectedUserData) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'User Belum Dipilih',
                text: 'Silahkan pilih user dari hasil pencarian terlebih dahulu'
            });
        }
    });
});

function searchSiakadUsers(searchTerm) {
    $.ajax({
        url: '{{ route("api.siakad.search-users") }}',
        method: 'GET',
        data: { term: searchTerm },
        success: function(response) {
            displaySearchResults(response);
        },
        error: function(xhr) {
            console.error('Error searching users:', xhr);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Terjadi kesalahan saat mencari data user'
            });
        }
    });
}

function displaySearchResults(users) {
    const $suggestions = $('#name-suggestions');
    $suggestions.empty();

    if (users.length === 0) {
        $suggestions.append('<div class="dropdown-item text-muted">Tidak ada hasil ditemukan</div>');
    } else {
        users.forEach(function(user) {
            const $item = $('<div class="dropdown-item"></div>');
            
            if (user.exists_local) {
                $item.addClass('exists-local');
                $item.html(`
                    <strong>${user.label}</strong>
                    <br><small class="text-muted">User sudah ada di sistem lokal</small>
                `);
                $item.on('click', function() {
                    Swal.fire({
                        icon: 'warning',
                        title: 'User Sudah Ada',
                        text: 'User ini sudah ada di database lokal dan tidak dapat disinkronkan lagi.'
                    });
                });
            } else {
                $item.html(`
                    <strong>${user.label}</strong>
                    <br><small class="text-muted">${user.data.email || user.data.emailpribadi || 'Email tidak tersedia'}</small>
                `);
                $item.on('click', function() {
                    selectUser(user);
                });
            }
            
            $suggestions.append($item);
        });
    }

    $suggestions.show();
}

function selectUser(user) {
    selectedUserData = user;
    
    // Set form values
    $('#name').val(user.value);
    $('#username').val(user.username);
    $('#username_display').val(user.username);
    $('#idpegawai').val(user.id);
    
    // Auto-fill data lainnya
    if (user.data.email) {
        $('#email').val(user.data.email);
    } else if (user.data.emailpribadi) {
        $('#email').val(user.data.emailpribadi);
    }
    
    if (user.data.tmplahir) {
        $('#tempat_lahir').val(user.data.tmplahir);
    }
    
    if (user.data.tgllahir) {
        $('#tanggal_lahir').val(user.data.tgllahir);
    }
    
    if (user.data.jeniskelamin) {
        $('input[name="jk"][value="' + user.data.jeniskelamin + '"]').prop('checked', true);
    }

    // Enable submit button
    $('#sync-submit-btn').prop('disabled', false);
    
    // Hide suggestions
    $('#name-suggestions').hide();

    // Show success message
    Swal.fire({
        icon: 'success',
        title: 'User Dipilih',
        text: 'Data user telah dimuat. Silahkan lengkapi data lainnya jika diperlukan.',
        timer: 2000,
        timerProgressBar: true,
        showConfirmButton: false
    });
}

function clearUserData() {
    selectedUserData = null;
    $('#username').val('');
    $('#username_display').val('');
    $('#idpegawai').val('');
    $('#sync-submit-btn').prop('disabled', true);
}

@else
// JavaScript untuk mode normal (profile editing)
document.addEventListener('DOMContentLoaded', function() {
    // Definisikan variabel yang dibutuhkan
    const generatePasswordBtn = document.getElementById('generatePasswordBtn');
    const newPasswordInput = document.getElementById('new_password_random');

    if (generatePasswordBtn) {
        generatePasswordBtn.addEventListener('click', function() {
            const password = generateRandomPassword();
            newPasswordInput.value = password;
        });
    }

    // Toggle reset password form
    const toggleBtn = document.getElementById('toggleResetPassword');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            var formDiv = document.getElementById('resetPasswordForm');
            if (formDiv.style.display === 'none' || formDiv.style.display === '') {
                formDiv.style.display = 'flex';
            } else {
                formDiv.style.display = 'none';
            }
        });
    }
});

function generateRandomPassword() {
    const length = 12;
    const lowercase = "abcdefghijklmnopqrstuvwxyz";
    const uppercase = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    const numbers = "0123456789";
    const symbols = "!@#$%^&*";
    
    let password = "";
    
    // Memastikan minimal 1 dari setiap karakter yang dibutuhkan
    password += lowercase.charAt(Math.floor(Math.random() * lowercase.length));
    password += uppercase.charAt(Math.floor(Math.random() * uppercase.length));
    password += numbers.charAt(Math.floor(Math.random() * numbers.length));
    password += symbols.charAt(Math.floor(Math.random() * symbols.length));
    
    // Charset lengkap untuk sisa karakter
    const charset = lowercase + uppercase + numbers + symbols;
    
    // Menambahkan karakter random untuk sisa panjang
    while (password.length < length) {
        password += charset.charAt(Math.floor(Math.random() * charset.length));
    }
    
    // Mengacak urutan karakter
    password = password.split('').sort(() => Math.random() - 0.5).join('');
    
    return password;
}

function uploadImage(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // Validasi ukuran file (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            Swal.fire({
                icon: 'error',
                title: 'File Terlalu Besar',
                text: 'Ukuran file maksimal 2MB',
                timer: 3000,
                timerProgressBar: true
            });
            input.value = '';
            $(input).next('.custom-file-label').html('Pilih foto...');
            return;
        }

        // Validasi tipe file
        const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!validTypes.includes(file.type)) {
            Swal.fire({
                icon: 'error',
                title: 'Tipe File Tidak Valid',
                text: 'Hanya file JPG, PNG yang diizinkan',
                timer: 3000,
                timerProgressBar: true
            });
            input.value = '';
            $(input).next('.custom-file-label').html('Pilih foto...');
            return;
        }

        const formData = new FormData();
        formData.append('image', file);
        formData.append('_token', document.querySelector('input[name="_token"]').value);
        formData.append('_method', 'PUT');

        // Update label file yang dipilih
        const fileName = file.name;
        $(input).next('.custom-file-label').html(fileName);

        // Tampilkan loading state
        Swal.fire({
            title: 'Sedang Mengupload',
            text: 'Mohon tunggu...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch('/profile', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update gambar di card profile
                const cardProfileImage = document.querySelector('.card-profile-image');
                if (cardProfileImage) {
                    const timestamp = new Date().getTime();
                    const imageUrl = data.image_url + '?t=' + timestamp;

                    // Cek apakah ada gambar atau div avatar
                    const existingElement = cardProfileImage.querySelector('img, .avatar-initial');
                    
                    if (existingElement) {
                        // Buat elemen gambar baru
                        const newImg = document.createElement('img');
                        newImg.src = imageUrl;
                        newImg.className = 'rounded-circle avatar';
                        newImg.style = 'font-size: 60px; height: 180px; width: 180px;';
                        newImg.alt = 'Profile Image';
                        
                        // Ganti elemen yang ada dengan gambar baru
                        existingElement.parentNode.replaceChild(newImg, existingElement);
                    }
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Foto profil berhasil diperbarui',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false
                });

                // Reset input dan label setelah berhasil
                setTimeout(() => {
                    input.value = '';
                    $(input).next('.custom-file-label').html('Pilih foto...');
                }, 2000);

            } else {
                throw new Error(data.message);
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Upload Gagal',
                text: error.message || 'Terjadi kesalahan saat mengupload foto',
                timer: 3000,
                timerProgressBar: true
            });
            input.value = '';
            $(input).next('.custom-file-label').html('Pilih foto...');
        });
    }
}

// Tambahkan event listener untuk custom file input
document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.getElementById('image');
    if (imageInput) {
        imageInput.addEventListener('change', function() {
            const fileName = this.files[0]?.name || 'Pilih foto...';
            $(this).next('.custom-file-label').html(fileName);
        });
    }
});
@endif
</script>
@endsection