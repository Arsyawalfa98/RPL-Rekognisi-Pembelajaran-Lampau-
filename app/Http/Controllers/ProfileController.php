<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Roles;
use App\Models\Siakad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use \Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'active.user']);
    }

    public function index($id = null)
    {
        if ($id) {
            // Jika ada $id, berarti admin sedang mengedit profil user lain
            $user = User::findOrFail($id);
        } else {
            // Jika tidak ada $id, berarti user sedang mengedit profilnya sendiri
            $user = Auth::user();
        }
        $allDataProdi = Siakad::allDataProdi();
        $roles = Roles::all();
        $isAdminEditing = $id !== null;
        
        return view('profile', compact('user', 'roles', 'isAdminEditing','allDataProdi'));
    }

    /**
     * Tampilkan form sinkronisasi Siakad User
     * Hanya bisa diakses oleh admin (role 1)
     */
    public function syncSiakadForm()
    {
        // Validasi hanya admin yang bisa akses
        if (Auth::user()->role != '1') {
            abort(403, 'Unauthorized access');
        }

        // Buat user object kosong untuk form
        $user = new User();
        $allDataProdi = Siakad::allDataProdi();
        $roles = Roles::all();
        $isAdminEditing = false;
        $isSyncMode = true; // Flag untuk mode sinkronisasi
        
        return view('profile', compact('user', 'roles', 'isAdminEditing', 'allDataProdi', 'isSyncMode'));
    }

    /**
     * AJAX endpoint untuk search users di Siakad
     * Untuk fitur autocomplete
     */
    public function searchSiakadUsers(Request $request)
    {
        // Validasi hanya admin yang bisa akses
        if (Auth::user()->role != '1') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $searchTerm = $request->get('term', '');
        
        // Minimal 3 karakter
        if (strlen($searchTerm) < 3) {
            return response()->json([]);
        }

        try {
            $users = Siakad::searchUsersByName($searchTerm);
            
            $results = $users->map(function($user) {
                // Cek apakah user sudah ada di database lokal
                $existsLocal = Siakad::checkUserExistsLocal($user->username, $user->idpegawai);
                
                return [
                    'id' => $user->idpegawai,
                    'username' => $user->username,
                    'label' => $user->userdesc . ' (' . $user->username . ')',
                    'value' => $user->userdesc,
                    'data' => $user,
                    'exists_local' => $existsLocal ? true : false
                ];
            });

            return response()->json($results);
            
        } catch (\Exception $e) {
            Log::error('Error searching Siakad users: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan saat mencari data'], 500);
        }
    }

    /**
     * Proses sinkronisasi user dari Siakad ke database lokal
     */
    public function syncSiakadStore(Request $request)
    {
        // Validasi hanya admin yang bisa akses
        if (Auth::user()->role != '1') {
            abort(403, 'Unauthorized access');
        }

        try {
            // Validasi input
            $validator = Validator::make($request->all(), [
                'idpegawai' => 'required|integer',
                'username' => 'required|string|unique:users,username',
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email',
                'jk' => 'required|string|in:L,P',
                'nama_program_studi' => 'required|string|max:255',
            ], [
                'idpegawai.required' => 'Data pegawai harus dipilih',
                'username.unique' => 'Username sudah ada di sistem',
                'email.unique' => 'Email sudah terdaftar',
                'jk.required' => 'Jenis kelamin harus dipilih',
                'nama_program_studi.required' => 'Program studi harus dipilih',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // Double check apakah user sudah ada di lokal
            $existingUser = Siakad::checkUserExistsLocal($request->username, $request->idpegawai);
            if ($existingUser) {
                return redirect()->back()
                    ->withErrors(['username' => 'User sudah ada di sistem lokal'])
                    ->withInput();
            }

            // Mulai database transaction
            DB::beginTransaction();

            // Process program studi data
            $getDataProgramStudi = $request->input('nama_program_studi');
            $parts = explode(',', $getDataProgramStudi);
            $idprodi = trim($parts[0]);
            
            $getNameProdiDipilih = null;
            if($idprodi) {
                $getNameProdiDipilih = Siakad::allDataProdi($idprodi);
            }

            // Buat user baru
            $user = User::create([
                'username' => $request->input('username'),
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'role' => $request->input('role'), // Default role untuk user dari Siakad
                'is_active' => 1, // Aktif by default
                'nik' => $request->input('nik'),
                'tempat_lahir' => $request->input('tempat_lahir'),
                'tanggal_lahir' => $request->input('tanggal_lahir'),
                'jk' => $request->input('jk'),
                'alamat' => $request->input('alamat'),
                'hp' => $request->input('hp'),
                'idpegawai' => $request->input('idpegawai'),
                'kodeunit' => $getNameProdiDipilih ? $getNameProdiDipilih->kodeunitparent : null,
                'namaunit' => $getNameProdiDipilih ? $getNameProdiDipilih->nama_parent : null,
                'kodeunitprodi' => $getNameProdiDipilih ? $getNameProdiDipilih->kodeunit : null,
                'nama_program_studi' => $getNameProdiDipilih ? $getNameProdiDipilih->nama_program_studi : null,
                'email_verified_at' => now(),
                'password' => null, // Password kosong/NULL untuk user yang disinkronkan dari Siakad
            ]);

            DB::commit();

            // Log aktivitas sinkronisasi
            Log::info('User synced from Siakad', [
                'synced_user_id' => $user->id,
                'synced_by' => Auth::id(),
                'idpegawai' => $request->idpegawai,
                'username' => $request->username
            ]);

            return redirect()->route('dfusers.index')
                ->with('success', 'User berhasil disinkronkan dari Siakad: ' . $user->name);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error syncing user from Siakad: ' . $e->getMessage(), [
                'request_data' => $request->all(),
                'error' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat sinkronisasi: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function update(Request $request)
    {
        // Handle AJAX image upload
        if ($request->ajax() && $request->hasFile('image')) {
            try {
                // 1. Validasi dasar Laravel
                $request->validate([
                    'image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
                ]);

                $file = $request->file('image');
                
                // 2. Double check file type dengan finfo
                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file($file->getPathname());
                $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg'];
                
                if (!in_array($mimeType, $allowedMimes)) {
                    throw new \Exception('Invalid image type detected');
                }

                // 3. Periksa signature file (magic numbers)
                $handle = fopen($file->getPathname(), 'r');
                $contents = fread($handle, 8);
                fclose($handle);

                $signatures = [
                    'jpeg' => "\xFF\xD8\xFF",
                    'jpg'  => "\xFF\xD8\xFF",
                    'png'  => "\x89\x50\x4E\x47"
                ];

                $isValidImage = false;
                foreach ($signatures as $type => $signature) {
                    if (strpos($contents, $signature) === 0) {
                        $isValidImage = true;
                        break;
                    }
                }

                if (!$isValidImage) {
                    throw new \Exception('Invalid file signature detected');
                }

                // 4. Periksa ekstensi
                $extension = strtolower($file->getClientOriginalExtension());
                if (!in_array($extension, ['jpg', 'jpeg', 'png'])) {
                    throw new \Exception('Invalid file extension');
                }

                $user = Auth::user();

                // 5. Generate nama file yang aman
                $filename = time() . '_' . uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;

                // 6. Hapus file lama
                if ($user->image) {
                    $oldPath = public_path('storage/images/' . $user->image);
                    if (file_exists($oldPath) && is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }

                // 7. Proses dan simpan gambar
                $destinationPath = public_path('storage/images');
                
                // Pastikan direktori ada dan writeable
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }

                try {
                    // Buat image resource
                    switch($mimeType) {
                        case 'image/jpeg':
                            $image = imagecreatefromjpeg($file->getPathname());
                            break;
                        case 'image/png':
                            $image = imagecreatefrompng($file->getPathname());
                            break;
                        default:
                            throw new \Exception('Unsupported image type');
                    }

                    if ($image === false) {
                        throw new \Exception('Failed to process image');
                    }

                    // Get original dimensions
                    $width = imagesx($image);
                    $height = imagesy($image);

                    // Set maksimum dimensi
                    $maxDimension = 2000;
                    
                    // Resize jika terlalu besar
                    if ($width > $maxDimension || $height > $maxDimension) {
                        if ($width > $height) {
                            $newWidth = $maxDimension;
                            $newHeight = ($height / $width) * $maxDimension;
                        } else {
                            $newHeight = $maxDimension;
                            $newWidth = ($width / $height) * $maxDimension;
                        }

                        $tempImage = imagecreatetruecolor($newWidth, $newHeight);
                        
                        // Preserve transparency untuk PNG
                        if ($mimeType === 'image/png') {
                            imagealphablending($tempImage, false);
                            imagesavealpha($tempImage, true);
                        }

                        imagecopyresampled(
                            $tempImage, $image,
                            0, 0, 0, 0,
                            $newWidth, $newHeight,
                            $width, $height
                        );

                        imagedestroy($image);
                        $image = $tempImage;
                    }

                    // Simpan gambar yang sudah diproses
                    $savePath = $destinationPath . '/' . $filename;
                    switch($mimeType) {
                        case 'image/jpeg':
                            imagejpeg($image, $savePath, 90);
                            break;
                        case 'image/png':
                            imagepng($image, $savePath, 9);
                            break;
                    }

                    // Bersihkan memory
                    imagedestroy($image);

                } catch (\Exception $e) {
                    Log::error('Image processing error: ' . $e->getMessage());
                    throw new \Exception('Failed to process image: ' . $e->getMessage());
                }

                // 8. Update database
                $user->image = $filename;
                $user->save();

                // 9. Verifikasi file tersimpan
                if (!file_exists($savePath)) {
                    throw new \Exception('Failed to save image');
                }

                // 10. Periksa file yang tersimpan
                $savedFileType = $finfo->file($savePath);
                if (!in_array($savedFileType, $allowedMimes)) {
                    unlink($savePath);
                    throw new \Exception('Saved file type verification failed');
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Gambar berhasil diupload',
                    'image_url' => Storage::url('images/' . $filename)
                ]);

            } catch (\Exception $e) {
                Log::error('Upload Error: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Error uploading image: ' . $e->getMessage()
                ], 500);
            }
        }

        // Regular form update
        try {
            // Pisahkan validasi ke variable terpisah
            $validator = Validator::make($request->all(), [
                        'name' => 'required|string|max:255',
                        'email' => 'required|string|email|max:255|unique:users,email,' . Auth::user()->id,
                        'role' =>  'nullable|string|max:255',
                        'is_active' => 'nullable|integer',
                        'jk' => 'required|string',
                        'hp' => 'required|string|min:10|max:15|regex:/^([0-9\s\-\+\(\)]*)$/',
                        'nama_program_studi' => 'required|string|max:255',
                        'current_password' => 'nullable|required_with:new_password',
                        'new_password' => 'nullable|min:8|max:12|required_with:current_password',
                        'password_confirmation' => 'nullable|min:8|max:12|required_with:new_password|same:new_password'
                    ], [
                        // Pesan kustom untuk setiap aturan validasi
                        'name.required' => 'Nama harus diisi',
                        'name.max' => 'Nama maksimal 255 karakter',
                        'email.required' => 'Email harus diisi',
                        'email.email' => 'Format email tidak valid',
                        'email.unique' => 'Email sudah digunakan',
                        'jk.required' => 'Jenis kelamin harus dipilih',
                        'hp.required' => 'Nomor HP harus diisi',
                        'hp.min' => 'Nomor HP minimal 10 digit',
                        'hp.max' => 'Nomor HP maksimal 15 digit',
                        'hp.regex' => 'Format nomor HP tidak valid',
                        'nama_program_studi.required' => 'Program studi harus dipilih',
                        'new_password.min' => 'Password baru minimal 8 karakter',
                        'new_password.max' => 'Password baru maksimal 12 karakter',
                        'password_confirmation.same' => 'Konfirmasi password tidak cocok dengan password baru'
                    ]);
            // Cek jika validasi gagal
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput($request->except('password'));
            }

            $user = User::findOrFail(Auth::user()->id);

            // Process program studi data
            $getDataProgramStudi = $request->input('nama_program_studi');
            $parts = explode(',', $getDataProgramStudi);
            $idprodi = trim($parts[0]);
            
            $getNameProdiDipilih = "";
            if($idprodi) {
                $getNameProdiDipilih = Siakad::allDataProdi($idprodi);
            }

            // Update user data
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->role = $request->input('role') ?? $user->role;
            $user->is_active = $request->has('is_active') ? 1 : 0;
            $user->nik = $request->input('nik');
            $user->tempat_lahir = $request->input('tempat_lahir');
            $user->tanggal_lahir = $request->input('tanggal_lahir');
            $user->jk = $request->input('jk');
            $user->alamat = $request->input('alamat');
            $user->hp = $request->input('hp');
            $user->kodeunit = $getNameProdiDipilih ? $getNameProdiDipilih->kodeunitparent : null;
            $user->namaunit = $getNameProdiDipilih ? $getNameProdiDipilih->nama_parent : null;
            $user->kodeunitprodi = $getNameProdiDipilih ? $getNameProdiDipilih->kodeunit : null;
            $user->nama_program_studi = $getNameProdiDipilih ? $getNameProdiDipilih->nama_program_studi : null;

            // Handle password update
            if (!is_null($request->input('current_password'))) {
                if (Hash::check($request->input('current_password'), $user->password)) {
                    $user->password = Hash::make($request->input('new_password'));
                } else {
                    return redirect()->back()
                        ->withErrors(['current_password' => 'Password saat ini tidak sesuai'])
                        ->withInput($request->except('password'));
                }
            }

            $user->save();

            return redirect()->route('profile')->withSuccess('Profile berhasil diperbarui.');

        } catch (\Exception $e) {
            Log::error('Profile Update Error: ' . $e->getMessage());
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat memperbarui profile.'])
                ->withInput($request->except('password'));
        }
    }

    public function editByAdmin($id)
    {
        return $this->index($id);
    }    

    public function updateByAdmin(Request $request, $id)
    {
        // Handle AJAX image upload
        if ($request->ajax() && $request->hasFile('image')) {
            try {
                // 1. Validasi dasar Laravel
                $request->validate([
                    'image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
                ]);

                $file = $request->file('image');
                
                // 2. Double check file type dengan finfo
                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file($file->getPathname());
                $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg'];
                
                if (!in_array($mimeType, $allowedMimes)) {
                    throw new \Exception('Invalid image type detected');
                }

                // 3. Periksa signature file (magic numbers)
                $handle = fopen($file->getPathname(), 'r');
                $contents = fread($handle, 8);
                fclose($handle);

                $signatures = [
                    'jpeg' => "\xFF\xD8\xFF",
                    'jpg'  => "\xFF\xD8\xFF",
                    'png'  => "\x89\x50\x4E\x47"
                ];

                $isValidImage = false;
                foreach ($signatures as $type => $signature) {
                    if (strpos($contents, $signature) === 0) {
                        $isValidImage = true;
                        break;
                    }
                }

                if (!$isValidImage) {
                    throw new \Exception('Invalid file signature detected');
                }

                // 4. Periksa ekstensi
                $extension = strtolower($file->getClientOriginalExtension());
                if (!in_array($extension, ['jpg', 'jpeg', 'png'])) {
                    throw new \Exception('Invalid file extension');
                }

                $user = Auth::user();

                // 5. Generate nama file yang aman
                $filename = time() . '_' . uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;

                // 6. Hapus file lama
                if ($user->image) {
                    $oldPath = public_path('storage/images/' . $user->image);
                    if (file_exists($oldPath) && is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }

                // 7. Proses dan simpan gambar
                $destinationPath = public_path('storage/images');
                
                // Pastikan direktori ada dan writeable
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }

                try {
                    // Buat image resource
                    switch($mimeType) {
                        case 'image/jpeg':
                            $image = imagecreatefromjpeg($file->getPathname());
                            break;
                        case 'image/png':
                            $image = imagecreatefrompng($file->getPathname());
                            break;
                        default:
                            throw new \Exception('Unsupported image type');
                    }

                    if ($image === false) {
                        throw new \Exception('Failed to process image');
                    }

                    // Get original dimensions
                    $width = imagesx($image);
                    $height = imagesy($image);

                    // Set maksimum dimensi
                    $maxDimension = 2000;
                    
                    // Resize jika terlalu besar
                    if ($width > $maxDimension || $height > $maxDimension) {
                        if ($width > $height) {
                            $newWidth = $maxDimension;
                            $newHeight = ($height / $width) * $maxDimension;
                        } else {
                            $newHeight = $maxDimension;
                            $newWidth = ($width / $height) * $maxDimension;
                        }

                        $tempImage = imagecreatetruecolor($newWidth, $newHeight);
                        
                        // Preserve transparency untuk PNG
                        if ($mimeType === 'image/png') {
                            imagealphablending($tempImage, false);
                            imagesavealpha($tempImage, true);
                        }

                        imagecopyresampled(
                            $tempImage, $image,
                            0, 0, 0, 0,
                            $newWidth, $newHeight,
                            $width, $height
                        );

                        imagedestroy($image);
                        $image = $tempImage;
                    }

                    // Simpan gambar yang sudah diproses
                    $savePath = $destinationPath . '/' . $filename;
                    switch($mimeType) {
                        case 'image/jpeg':
                            imagejpeg($image, $savePath, 90);
                            break;
                        case 'image/png':
                            imagepng($image, $savePath, 9);
                            break;
                    }

                    // Bersihkan memory
                    imagedestroy($image);

                } catch (\Exception $e) {
                    Log::error('Image processing error: ' . $e->getMessage());
                    throw new \Exception('Failed to process image: ' . $e->getMessage());
                }

                // 8. Update database
                $user->image = $filename;
                $user->save();

                // 9. Verifikasi file tersimpan
                if (!file_exists($savePath)) {
                    throw new \Exception('Failed to save image');
                }

                // 10. Periksa file yang tersimpan
                $savedFileType = $finfo->file($savePath);
                if (!in_array($savedFileType, $allowedMimes)) {
                    unlink($savePath);
                    throw new \Exception('Saved file type verification failed');
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Gambar berhasil diupload',
                    'image_url' => Storage::url('images/' . $filename)
                ]);

            } catch (\Exception $e) {
                Log::error('Upload Error: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Error uploading image: ' . $e->getMessage()
                ], 500);
            }
        }
        
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' =>  'nullable|string|max:255',
            'is_active' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,PNG|max:2048'
        ]);

        $getDataProgramStudi =  $request->input('nama_program_studi');
        $parts = explode(',', $getDataProgramStudi);
        $idprodi = trim($parts[0]);
        if($idprodi){
            $getNameProdiDipilih = Siakad::allDataProdi($idprodi);
        }else{
            $getNameProdiDipilih = "";
        }
        
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        if($request->input('role') !== null){
            $user->role =  $request->input('role');
        }
        $user->is_active = $request->has('is_active') ? 1 : 0;
        $user->nik =  $request->input('nik');
        $user->tempat_lahir = $request->input('tempat_lahir');
        $user->tanggal_lahir = $request->input('tanggal_lahir');
        $user->jk =  $request->input('jk');
        $user->alamat =  $request->input('alamat');
        $user->hp =  $request->input('hp');
        $user->kodeunit = $getNameProdiDipilih->kodeunitparent ?? null;
        $user->namaunit = $getNameProdiDipilih->nama_parent ?? null;
        $user->kodeunitprodi = $getNameProdiDipilih->kodeunit ?? null;
        $user->nama_program_studi = $getNameProdiDipilih->nama_program_studi ?? null;

        if ($request->hasFile('image')) {
            if ($user->image) {
                Storage::delete('public/images/' . $user->image);
            }
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/images', $filename);
            $user->image = $filename;
        }

        if (!is_null($request->input('current_password'))) {
            if (Hash::check($request->input('current_password'), $user->password)) {
                $user->password = $request->input('new_password');
            } else {
                return redirect()->back()->withInput();
            }
        }else{
            if (!is_null($request->input('new_password_random'))) {
                $user->password = Hash::make($request->input('new_password_random'));
            }
        }

        $user->save();

        return redirect()->route('dfusers.index')->with('success', 'Profil pengguna berhasil diperbarui Dari Admin');
    }
}