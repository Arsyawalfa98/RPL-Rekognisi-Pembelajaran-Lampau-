<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                {{-- <th class="sortable" data-field="id">ID</th> --}}
                <th class="sortable" data-field="username">Username</th>
                <th class="sortable" data-field="name">Name</th>
                <th class="sortable" data-field="hp">No HP</th>
                <th class="sortable" data-field="hp">Alamat</th>
                <th class="sortable" data-field="hp">Email</th>
                {{-- <th class="sortable" data-field="kodeunitprodi">Kode Prodi</th> --}}
                <th class="sortable" data-field="nama_program_studi">Program Studi Di Pilih</th>
                {{-- <th class="sortable" data-field="kodeunit">Kode Fakultas</th> --}}
                <th class="sortable" data-field="namaunit">Fakultas Dari Prodi Di Pilih</th>
                <th class="sortable" data-field="statuspenerimaan">Status Penerimaan</th>
                <th class="sortable" data-field="is_active">Status Aktif</th>
                <th class="sortable" data-field="created_at">Tanggal Daftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pfusers as $user)
            <tr>
                {{-- <td>{{ $user->id }}</td> --}}
                <td>{{ $user->username }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->hp }}</td>
                <td>{{ $user->alamat }}</td>
                <td>{{ $user->email }}</td>
                {{-- <td>{{ $user->kodeunitprodi }}</td> --}}
                <td>{{ $user->nama_program_studi }}</td>
                {{-- <td>{{ $user->kodeunit }}</td> --}}
                <td>{{ $user->namaunit }}</td>
                <td>
                    @if($user->statuspenerimaan == 1)
                        <span class="badge badge-info">Submit</span>
                    @elseif($user->statuspenerimaan == 2)
                        <span class="badge badge-warning">Proses Wawancara</span>
                    @elseif($user->statuspenerimaan == 3)
                        <span class="badge badge-success">Diterima</span>
                    @elseif($user->statuspenerimaan == 4)
                        <span class="badge badge-danger">Ditolak</span>
                    @else
                        <span class="badge badge-secondary">Belum Ada Status</span>
                    @endif
                </td>
                <td>
                    @if($user->is_active == 1)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Non-Aktif</span>
                    @endif
                </td>
                <td>{{ $user->created_at->format('d M Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="11" class="text-center">Tidak ada data yang ditemukan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-3">
    {{ $pfusers->appends(request()->except('page'))->links() }}
</div>