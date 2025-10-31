<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanPendaftarRPLExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = User::where('role', 2);

        // Filter berdasarkan role user yang login
        $loggedInUser = auth()->user();
        
        if ($loggedInUser->role == 5) {
            $query->where('kodeunit', $loggedInUser->kodeunit);
        } 
        elseif ($loggedInUser->role == 4) {
            $query->where('kodeunitprodi', $loggedInUser->kodeunitprodi);
        }

        // Filter status aktif
        if ($this->request->filled('is_active')) {
            if ($this->request->is_active == '1') {
                $query->where('is_active', 1);
            } else {
                $query->where(function($q) {
                    $q->where('is_active', 0)
                      ->orWhereNull('is_active');
                });
            }
        }

        // Filter status penerimaan
        if ($this->request->filled('statuspenerimaan')) {
            $query->where('statuspenerimaan', $this->request->statuspenerimaan);
        }

        // Filter pencarian
        if ($this->request->filled('search')) {
            $searchTerm = $this->request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('username', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('hp', 'LIKE', "%{$searchTerm}%");
            });
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            // 'ID',
            'Username',
            'Nama Lengkap',
            'No HP',
            'Alamat',
            'Email',
            'Program Studi',
            'Fakultas',
            'Status Penerimaan',
            'Status Akun',
            'Tanggal Daftar'
        ];
    }

    public function map($user): array
    {
        return [
            // $user->id,
            $user->username,
            $user->name,
            $user->hp,
            $user->alamat,
            $user->email,
            $user->nama_program_studi,
            $user->namaunit,
            $this->getStatusPenerimaan($user->statuspenerimaan),
            $user->is_active == 1 ? 'Aktif' : 'Non-Aktif',
            $user->created_at->format('d/m/Y H:i:s')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]], // Header style
            'A1:K1' => [
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4e73df']
                ],
                'font' => ['color' => ['rgb' => 'FFFFFF']]
            ],
        ];
    }

    private function getStatusPenerimaan($status)
    {
        
        return match($status) {
            1 => 'Submit',
            2 => 'Proses Wawancara',
            3 => 'Diterima',
            4 => 'Ditolak',
            default => 'Belum Ada Status'
        };
    }
}