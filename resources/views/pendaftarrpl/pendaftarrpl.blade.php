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
            <form id="filterForm"> <!-- Ubah id dari search-form menjadi filterForm -->
                <div class="form-row">
                    <div class="col-md-3 mb-3">
                        <select name="is_active" id="is_active" class="form-control">
                            <option value="">Status Aktif</option>
                            <option value="1">Aktif</option>
                            <option value="0">Non-Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <select name="statuspenerimaan" id="statuspenerimaan" class="form-control">
                            <option value="">Status Penerimaan</option>
                            <option value="1">Submit</option>
                            <option value="2">Proses Wawancara</option>
                            <option value="3">Diterima</option>
                            <option value="4">Ditolak</option>
                            <option value="5">Belum Mengajukan</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <input type="text" name="search" id="search" class="form-control" placeholder="Cari...">
                    </div>
                    <div class="col-md-2 mb-3">
                        <button type="submit" class="btn btn-primary btn-block">Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Users -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pendaftar RPL</h6>
        </div>
        <div class="card-body">
            <div id="users-table">
                @include('pendaftarrpl.tabel_pendaftarrpl')
            </div>
        </div>
    </div>
@endsection

@push('css')
    <style>
        .modal-backdrop {
            opacity: 0.5;
        }

        .badge {
            font-size: 90%;
        }

        .table td {
            vertical-align: middle;
        }
    </style>
@endpush

@push('js')
    <script src="{{ asset('js/pendaftar-rpl.js') }}"></script>
@endpush