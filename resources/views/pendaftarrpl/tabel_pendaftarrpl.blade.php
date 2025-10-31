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
            @forelse ($pfusers as $user)
            <tr>
                <td>{{ $user->username }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->hp }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->nama_program_studi }}</td>
                <td>{{ $user->namaunit }}</td>
                <td>
                    @if($user->is_active == 1)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Non-Aktif</span>
                    @endif
                </td>
                <td>
                    @if($user->statuspenerimaan == 1)
                        <span class="badge badge-success">Submit</span>
                    @elseif($user->statuspenerimaan == 2)
                        <span class="badge badge-success">Proses Wawancara</span>
                    @elseif($user->statuspenerimaan == 3)
                        <span class="badge badge-success">Diterima</span>
                    @elseif($user->statuspenerimaan == 4)
                        <span class="badge badge-danger">Ditolak</span>
                    @elseif($user->statuspenerimaan == NULL || $user->statuspenerimaan == '')
                        <span class="badge badge-danger">Belum Mengajukan</span>
                    @endif
                </td>
                <td>{{ $user->created_at->format('d M Y H:i') }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <button type="button" 
                                class="btn btn-primary btn-sm"
                                onclick='editData(@json($user))'>
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        ||
                        <button type="button"
                                class="btn btn-danger btn-sm"
                                onclick="deleteData('{{ $user->id }}', '{{ $user->name }}')">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                        ||
                        <button type="button"
                                class="btn btn-info btn-sm"
                                onclick="printData({{ $user->id }})">
                            <i class="fas fa-print"></i> Print
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="text-center">Tidak ada data yang ditemukan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Include modal edit -->
@include('pendaftarrpl.modal.edit')

<!-- Pagination -->
<div class="d-flex justify-content-center">
    {{ $pfusers->appends(request()->except('page'))->links() }}
</div>