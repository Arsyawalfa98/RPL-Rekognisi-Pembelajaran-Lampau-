<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Roles;
use App\Models\UploadBerkas;
use \Illuminate\Support\Facades\Log;
use App\Models\Siakad;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PendaftarRPLController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = User::where('role', 2);
    
            // Filter berdasarkan role user yang login
            $loggedInUser = Auth::user();
            
            if ($loggedInUser->role == 5) {
                $query->where('kodeunit', $loggedInUser->kodeunit);
            } 
            elseif ($loggedInUser->role == 4) {
                $query->where('kodeunitprodi', $loggedInUser->kodeunitprodi);
            }
    
            // Filter status aktif
            if ($request->filled('is_active')) {
                $query->where('is_active', $request->is_active);
            }
    
            // Filter status penerimaan
            if ($request->filled('statuspenerimaan')) {
                if($request->statuspenerimaan == '5'){
                    $query->where(function ($q) {
                        $q->where('statuspenerimaan', '0')
                          ->orWhereNull('statuspenerimaan');
                    });
                } else {
                    $query->where('statuspenerimaan', $request->statuspenerimaan);
                }
            }
            
            // Filter pencarian
            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('username', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('hp', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('kodeunit', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('namaunit', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('kodeunitprodi', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('nama_program_studi', 'LIKE', "%{$searchTerm}%");
                });
            }
    
            $pfusers = $query->latest()->paginate(10);
    
            if ($request->ajax()) {
                return view('pendaftarrpl.tabel_pendaftarrpl', compact('pfusers'))->render();
            }
    
            return view('pendaftarrpl.pendaftarrpl', compact('pfusers'));
    
        } catch (\Exception $e) {
            Log::error('Error in PendaftarRPLController@index: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json(['error' => 'Terjadi kesalahan saat memuat data'], 500);
            }
            
            return back()->with('error', 'Terjadi kesalahan saat memuat data');
        }
    }
    public function update(Request $request, $id)
    {
        try {
            // Validasi akses
            if (!in_array(Auth::user()->role, [1, 3, 4, 5])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }
    
            $user = User::findOrFail($id);
    
            // Debug log untuk melihat data yang diterima
            Log::info('Update request received', [
                'request_data' => $request->all()
            ]);
    
            // Validasi input
            $validated = $request->validate([
                'hp' => 'nullable|regex:/^[0-9]{10,13}$/',
                'statuspenerimaan' => 'required|in:1,2,3,4',
                'is_active' => 'required|in:0,1',
            ]);
    
            // Update data
            $updated = $user->update([
                'hp' => $request->hp,
                'statuspenerimaan' => $request->statuspenerimaan,
                'is_active' => $request->is_active
            ]);
    
            // Debug log setelah update
            Log::info('Update result', [
                'success' => $updated,
                'user_data' => $user->fresh()->toArray()
            ]);
    
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diupdate',
                'data' => $user->fresh()
            ]);
    
        } catch (ValidationException $e) {
            Log::error('Validation error', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Update error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal update data'
            ], 500);
        }
    }

    private function getStatusLabel($status)
    {
        $labels = [
            1 => 'Submit',
            2 => 'Proses Wawancara',
            3 => 'Diterima',
            4 => 'Ditolak'
        ];
        
        return $labels[$status] ?? 'Unknown';
    }

    public function getDocuments($id)
    {
        try {
            $documents = UploadBerkas::where('id_user', $id)
                ->orderBy('kode_file')
                ->get();

            return response()->json([
                'success' => true,
                'documents' => $documents
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data dokumen'
            ], 500);
        }
    }
    public function destroy($id)
    {
        try {
            // Validasi akses
            if (!in_array(Auth::user()->role, [1, 3, 4, 5])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses'
                ], 403);
            }

            DB::beginTransaction();

            // Cari user
            $user = User::findOrFail($id);

            // Ambil semua file yang diupload user
            $files = UploadBerkas::where('id_user', $id)->get();

            // Hapus file fisik dan record
            foreach ($files as $file) {
                // Hapus file fisik
                $filePath = storage_path('app/private/' . $file->path_berkas);
                if (file_exists($filePath)) {
                    unlink($filePath);
                    
                    // Log file yang dihapus
                    Log::info('File deleted', [
                        'path' => $filePath,
                        'user_id' => $id
                    ]);
                }
                
                // Hapus record file dari database (hard delete)
                $file->forceDelete(); // atau cukup dengan $file->delete() jika tidak menggunakan SoftDeletes
            }

            // Hapus user
            $user->delete();

            DB::commit();

            // Log aktivitas
            Log::info('User and files deleted permanently', [
                'deleted_by' => Auth::id(),
                'deleted_user' => $id,
                'files_count' => $files->count()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data user dan file berhasil dihapus permanen'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error deleting user and files: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function print($id)
    {
        try {
            $user = User::findOrFail($id);
            return view('pendaftarrpl.print', compact('user'));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membuka halaman print');
        }
    }
}