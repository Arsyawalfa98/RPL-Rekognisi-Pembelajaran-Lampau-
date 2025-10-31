@extends('layouts.admin')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">{{ __('Laporan Pendaftar RPL') }}</h1>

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
            <form id="search-form">
                <div class="form-row">
                    <div class="col-md-2 mb-3">
                        <select name="is_active" id="is_active" class="form-control filter-select">
                            <option value="">Status Aktif</option>
                            <option value="1">Aktif</option>
                            <option value="0">Non-Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <select name="statuspenerimaan" id="statuspenerimaan" class="form-control filter-select">
                            <option value="">Status Penerimaan</option>
                            <option value="1">Submit</option>
                            <option value="2">Proses Wawancara</option>
                            <option value="3">Diterima</option>
                            <option value="4">Ditolak</option>
                        </select>
                    </div>
                    @if(Auth::user()->role == 1 || Auth::user()->role == 3)
                    <div class="col-md-2 mb-3">
                        <select name="kodeunitprodi" id="kodeunitprodi" class="form-control filter-select">
                            <option value="">Program Studi</option>
                            @foreach($programStudi as $prodi)
                                <option value="{{ $prodi->kodeunitprodi }}">{{ $prodi->nama_program_studi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <select name="kodeunit" id="kodeunit" class="form-control filter-select">
                            <option value="">Fakultas</option>
                            @foreach($fakultas as $fak)
                                <option value="{{ $fak->kodeunit }}">{{ $fak->namaunit }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="col-md-2 mb-3">
                        <input type="text" name="search" id="search" class="form-control" placeholder="Cari...">
                    </div>
                    <div class="col-md-2 mb-3">
                        <button type="submit" class="btn btn-primary btn-block">Filter</button>
                    </div>
                </div>

                <!-- Hidden inputs for sorting -->
                <input type="hidden" name="sort_by" id="sort_by" value="">
                <input type="hidden" name="sort_order" id="sort_order" value="">
            </form>
        </div>
    </div>

    <!-- Tabel Laporan -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Data Pendaftar RPL</h6>
            <a href="{{ route('laporan.pendaftar.export') }}" 
               class="btn btn-success btn-sm"
               onclick="exportData(event)">
                <i class="fas fa-file-excel mr-1"></i> Export Excel
            </a>
        </div>    
        <div class="card-body">
            <div id="laporan-table">
                @include('laporanpendaftarrpl.tabel_laporan')
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    function fetchData(page = 1) {
        var search = $('#search').val();
        var is_active = $('#is_active').val();
        var statuspenerimaan = $('#statuspenerimaan').val();
        var kodeunitprodi = $('#kodeunitprodi').val();
        var kodeunit = $('#kodeunit').val();

        // Tampilkan loading
        $('#laporan-table').html('<div class="text-center my-5"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></div>');

        $.ajax({
            url: '{{ route("laporan.pendaftar.index") }}',
            type: 'GET',
            data: {
                page: page,
                search: search,
                is_active: is_active,
                statuspenerimaan: statuspenerimaan,
                kodeunitprodi: kodeunitprodi,
                kodeunit: kodeunit
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                $('#laporan-table').html(response);
            },
            error: function(xhr, status, error) {
                console.error("Error:", error);
                $('#laporan-table').html(`
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        Terjadi kesalahan saat memuat data. 
                        <button type="button" class="btn btn-link" onclick="fetchData(1)">
                            Coba lagi
                        </button>
                    </div>
                `);
            }
        });
    }

    // Handle form submission
    $('#search-form').on('submit', function(e) {
        e.preventDefault();
        fetchData(1);
    });

    // Handle select changes dengan delay
    $('.filter-select').on('change', function() {
        fetchData(1);
    });

    // Handle search dengan debounce
    var searchTimer;
    $('#search').on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            fetchData(1);
        }, 500);
    });

    // Handle pagination
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        var page = $(this).attr('href').split('page=')[1];
        fetchData(page);
        
        // Scroll ke atas tabel
        $('html, body').animate({
            scrollTop: $("#laporan-table").offset().top - 100
        }, 200);
    });

    // Initial load
    fetchData(1);

    // Handle column sorting
    $('.sortable').click(function() {
        const field = $(this).data('field');
        const currentOrder = $(this).data('order') || 'desc';
        const newOrder = currentOrder === 'desc' ? 'asc' : 'desc';
        
        // Update sort indicators
        $('.sortable').removeData('order').find('.sort-icon').remove();
        $(this).data('order', newOrder)
               .append(`<span class="sort-icon ml-1">${newOrder === 'asc' ? '↑' : '↓'}</span>`);
        
        // Add sort parameters to form data
        $('#sort_by').val(field);
        $('#sort_order').val(newOrder);
        
        // Reload data
        fetchData(1);
    });
});

function exportData(e) {
    e.preventDefault();
    
    // Ambil semua parameter filter
    const params = new URLSearchParams({
        is_active: $('#is_active').val() || '',
        statuspenerimaan: $('#statuspenerimaan').val() || '',
        search: $('#search').val() || '',
        // ... parameter lainnya ...
    });

    // Redirect ke URL export dengan parameter
    window.location.href = '{{ route('laporan.pendaftar.export') }}?' + params.toString();
}
</script>
@endpush