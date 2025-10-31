<?php

namespace App\Http\Controllers\Upload;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Roles;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Exports\LaporanPendaftarRPLExport;
use Maatwebsite\Excel\Facades\Excel;

class LaporanPendaftarRPLController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Cek role yang diizinkan
            if (!in_array(Auth::user()->role, [1, 3, 4, 5])) {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses');
            }

            $query = User::where('role', 2); // Filter untuk role 2 (pendaftar)
            
            // Filter berdasarkan role user yang login
            $loggedInUser = Auth::user();
            
            if ($loggedInUser->role == 4) {
                // Filter berdasarkan kodeunitprodi untuk role 4
                $query->where('kodeunitprodi', $loggedInUser->kodeunitprodi);
            } 
            elseif ($loggedInUser->role == 5) {
                // Filter berdasarkan kodeunit untuk role 5
                $query->where('kodeunit', $loggedInUser->kodeunit);
            }
            // Role 1 dan 3 melihat semua data

            // Filter status aktif
            if ($request->filled('is_active')) {
                if ($request->is_active == '1') {
                    $query->where('is_active', 1);
                } else {
                    $query->where(function($q) {
                        $q->whereIn('is_active', [0, null])
                          ->orWhereNull('is_active');
                    });
                }
            }

            // Filter status penerimaan
            if ($request->filled('statuspenerimaan')) {
                $query->where('statuspenerimaan', $request->statuspenerimaan);
            }

            // Filter program studi
            if ($request->filled('kodeunitprodi')) {
                $query->where('kodeunitprodi', $request->kodeunitprodi);
            }

            // Filter fakultas
            if ($request->filled('kodeunit')) {
                $query->where('kodeunit', $request->kodeunit);
            }

            // Filter pencarian
            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('username', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('hp', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('nama_program_studi', 'LIKE', "%{$searchTerm}%");
                });
            }

            // Sorting
            $sortField = $request->input('sort_by', 'created_at');
            $sortOrder = $request->input('sort_order', 'desc');
            $query->orderBy($sortField, $sortOrder);

            // Get data
            $pfusers = $query->paginate(10);
            $Roles = Roles::all();

            // Get unique values for filters
            $programStudi = User::where('role', 2)
                              ->select('kodeunitprodi', 'nama_program_studi')
                              ->distinct()
                              ->get();
            $fakultas = User::where('role', 2)
                          ->select('kodeunit', 'namaunit')
                          ->distinct()
                          ->get();

            if ($request->ajax()) {
                return view('laporanpendaftarrpl.tabel_laporan', 
                    compact('pfusers'))->render();
            }

            return view('laporanpendaftarrpl.laporan', 
                compact('pfusers', 'Roles', 'programStudi', 'fakultas'));

        } catch (\Exception $e) {
            Log::error('Error in LaporanPendaftarRPLController@index: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json(['error' => 'Terjadi kesalahan saat memuat data'], 500);
            }
            
            return back()->with('error', 'Terjadi kesalahan saat memuat data');
        }
    }
    public function export(Request $request)
    {
        try {
            return Excel::download(new LaporanPendaftarRPLExport($request), 'laporan_pendaftar_rpl.xlsx');
        } catch (\Exception $e) {
            Log::error('Error exporting: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengexport data');
        }
    }
}