<?php


namespace App\Http\Controllers\Upload;

use App\Http\Controllers\Controller;
use App\Models\UploadBerkas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class UploadBerkasController extends Controller
{
    private const ALLOWED_MIME_TYPES = [
        'application/pdf',
        'application/x-pdf',
        // 'application/acrobat',
    ];

    private const SUSPICIOUS_PATTERNS = [
        // PHP
        '<?php', '<?=',
        
        // Scripts
        '<script', 'javascript:', 'vbscript:', 
        
        // Shell commands
        'system(', 'shell_exec(', 'passthru(',
        'exec(', 'popen(', 'proc_open(',
        
        // File operations
        'fopen(', 'file_get_contents(',
        'file_put_contents(', 'unlink(',
        
        // Code execution
        'eval(', 'assert(', 'preg_replace(', 
        'create_function(', 'call_user_func(',
        
        // Encodings
        'base64_decode(', 'str_rot13(', 'gzinflate(',
        'gzuncompress(', 'gzdecode(', 'str_rot13(',
        
        // System
        'system32', 'cmd.exe', 'bash', '/etc/passwd',
        '.htaccess', '.htpasswd', 'bash_history'
    ];
    
    // Di UploadBerkasController.php
    public function index($kode_file){
            try {
                if (!in_array(Auth::user()->role, [1, 2])) {
                    return redirect()->back()->with('error', 'Unauthorized access');
                }

                $berkas = UploadBerkas::where('id_user', Auth::id())
                                    ->where('kode_file', $kode_file)
                                    ->latest()
                                    ->first();

                // Tambahkan nama form
                $namaForm = UploadBerkas::getNamaForm($kode_file);

                return view('berkas.upload', compact('kode_file', 'berkas', 'namaForm'));

            } catch (\Exception $e) {
                Log::error('Error in UploadBerkasController@index: ' . $e->getMessage());
                return back()->with('error', 'Terjadi kesalahan saat memuat halaman');
            }
    }

    public function store(Request $request)
    {
        try {
            // Validasi request
            $validator = Validator::make($request->all(), [
                'berkas' => 'required|file|mimes:pdf|max:10240',
                'kode_file' => 'required|in:1,2,3'
            ], [
                'berkas.required' => 'File harus diupload',
                'berkas.mimes' => 'File harus berformat PDF Anda Menupload Bukan PDF!!',
                'berkas.max' => 'Ukuran file maksimal 10MB'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            $file = $request->file('berkas');
            
            if (!$file || !$file->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'File tidak valid atau rusak'
                ], 422);
            }

            // Validasi MIME type
            if (!in_array($file->getMimeType(), self::ALLOWED_MIME_TYPES)) {
                Log::warning('Invalid MIME type upload attempt', [
                    'user_id' => Auth::id(),
                    'mime_type' => $file->getMimeType(),
                    'file_name' => $file->getClientOriginalName()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Tipe file tidak diizinkan'
                ], 422);
            }

            // Baca konten file untuk pengecekan
            $fileContent = $file->get();

            // Cek pattern berbahaya
            foreach (self::SUSPICIOUS_PATTERNS as $pattern) {
                if (stripos($fileContent, $pattern) !== false) {
                    Log::warning('Suspicious content detected in upload', [
                        'user_id' => Auth::id(),
                        'pattern' => $pattern,
                        'file_name' => $file->getClientOriginalName()
                    ]);
                    return response()->json([
                        'success' => false,
                        'message' => 'File mengandung konten yang tidak diizinkan'
                    ], 422);
                }
            }

            // Validasi signature PDF (magic numbers)
            $pdfSignature = "%PDF-";
            if (substr($fileContent, 0, strlen($pdfSignature)) !== $pdfSignature) {
                Log::warning('Invalid PDF signature detected', [
                    'user_id' => Auth::id(),
                    'file_name' => $file->getClientOriginalName()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'File bukan merupakan PDF yang valid'
                ], 422);
            }

            // Tentukan folder path
            $folderPath = match($request->kode_file) {
                '1' => 'cv',
                '2' => 'f02',
                '3' => 'f03',
                default => throw new \Exception('Kode file tidak valid'),
            };

            // Generate nama file
            $fileName = time() . '_' . Auth::id() . '_' . $folderPath . '.pdf';
            
            // Path relatif untuk database
            $fullPath = 'berkas/' . $folderPath . '/' . $fileName;

            try {
                // Cek existing record
                $existingBerkas = UploadBerkas::withTrashed()
                    ->where('id_user', Auth::id())
                    ->where('kode_file', $request->kode_file)
                    ->first();

                // Hapus file lama jika ada
                if ($existingBerkas && $existingBerkas->path_berkas) {
                    if (Storage::disk('private')->exists($existingBerkas->path_berkas)) {
                        Storage::disk('private')->delete($existingBerkas->path_berkas);
                    }
                }

                // Simpan file langsung ke storage
                if (!Storage::disk('private')->put($fullPath, $fileContent)) {
                    throw new \Exception('Gagal menyimpan file');
                }

                // Ambil ukuran file dari content
                $fileSize = strlen($fileContent);
                
                // Generate hash dari content
                $hashFile = hash('sha256', $fileContent);

                // Update atau create record
                if ($existingBerkas) {
                    $existingBerkas->update([
                        'nama_berkas' => $fileName,
                        'path_berkas' => $fullPath,
                        'ukuran_berkas' => $fileSize,
                        'hash_file' => $hashFile,
                        'status' => 'pending',
                        'keterangan' => null,
                        'deleted_at' => null
                    ]);
                    $berkas = $existingBerkas;
                } else {
                    $berkas = UploadBerkas::create([
                        'id_pengupload' => Auth::id(),
                        'id_user' => Auth::id(),
                        'kode_file' => $request->kode_file,
                        'nama_berkas' => $fileName,
                        'path_berkas' => $fullPath,
                        'tipe_berkas' => 'pdf',
                        'ukuran_berkas' => $fileSize,
                        'status' => 'pending',
                        'hash_file' => $hashFile
                    ]);
                }

                // Log success
                Log::info('File uploaded successfully', [
                    'user_id' => Auth::id(),
                    'file_name' => $fileName,
                    'path' => $fullPath,
                    'size' => $fileSize
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Berkas berhasil diupload',
                    'data' => [
                        'id' => $berkas->id_upload,
                        'nama_file' => $berkas->nama_berkas,
                        'ukuran' => number_format($berkas->ukuran_berkas / 1024 / 1024, 2) . ' MB',
                        'status' => 'Menunggu Verifikasi'
                    ]
                ]);

            } catch (\Exception $e) {
                // Cleanup jika ada error setelah upload
                if (isset($fullPath) && Storage::disk('private')->exists($fullPath)) {
                    Storage::disk('private')->delete($fullPath);
                }
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('Error in upload: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'kode_file' => $request->kode_file ?? null,
                'error' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal upload berkas: ' . $e->getMessage()
            ], 500);
        }
    }

    // Tambahan method validasi MIME type secara manual jika diperlukan
    private function validatePdfMimeType($file)
    {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file->getPathname());
        
        return in_array($mimeType, [
            'application/pdf',
            'application/x-pdf',
            'application/acrobat',
            'application/vnd.pdf',
            'text/pdf',
            'text/x-pdf'
        ]);
    }

    public function download($id)
    {
        try {
            $berkas = UploadBerkas::findOrFail($id);
            
            // Cek akses
            if (!in_array(Auth::user()->role, [1, 3, 4, 5]) && Auth::id() !== $berkas->id_user) {
                throw new \Exception('Unauthorized access');
            }

            $filePath = $berkas->path_berkas;
            if (empty($filePath) || !Storage::disk('private')->exists($filePath)) {
                throw new \Exception('File tidak ditemukan');
            }

            // Log aktivitas download
            Log::info('File download attempt', [
                'user_id' => Auth::id(),
                'berkas_id' => $id,
                'filename' => $berkas->nama_berkas
            ]);

            // Set headers untuk download yang aman
            $headers = [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="'.$berkas->nama_berkas.'"',
                'Cache-Control' => 'private, no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ];

            // Return file untuk di download
            return Storage::disk('private')->download($filePath, $berkas->nama_berkas, $headers);

        } catch (\Exception $e) {
            Log::error('Download error: ' . $e->getMessage());
            return back()->with('error', 'Gagal download berkas: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $berkas = UploadBerkas::findOrFail($id);
            
            // Validasi akses
            if (!in_array(Auth::user()->role, [1, 3, 4, 5])) {
                throw new \Exception('Unauthorized access');
            }

            $berkas->update([
                'status' => $request->status,
                'keterangan' => $request->keterangan,
                'waktu_verifikasi' => now()
            ]);

            // Log aktivitas
            Log::info('Dokumen diverifikasi', [
                'berkas_id' => $id,
                'verifikator' => Auth::id(),
                'status' => $request->status,
                'keterangan' => $request->keterangan
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status dan catatan berhasil diupdate'
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating document status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal update status: ' . $e->getMessage()
            ], 500);
        }
    }

    public function viewDocument($id)
    {
        $upload = UploadBerkas::findOrFail($id);

        $folderPath = match($upload->kode_file) {
            '1' => 'cv',
            '2' => 'f02',
            '3' => 'f03',
            default => throw new \Exception('Kode file tidak valid'),
        };
        $filePath = storage_path('app/private/berkas/' . $folderPath . '/' . $upload->nama_berkas);

        if (file_exists($filePath)) {
            return response()->file($filePath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $upload->nama_berkas . '"'
            ]);
        } else {
            return response()->json(['error' => 'File tidak ditemukan'], 404);
        }
    }
}