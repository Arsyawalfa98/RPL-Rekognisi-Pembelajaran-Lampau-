<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Roles;
use App\Models\UploadBerkas;
use \Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UsersController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware(['auth', 'cek.roleuser']);
    }

    public function index(Request $request)
    {
        try {
            $query = User::query();

            if ($request->filled('role')) {
                $query->where('role', $request->role);
            }

            if ($request->filled('is_active')) {
                $query->where('is_active', $request->is_active);
            }

            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('username', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('email', 'LIKE', "%{$searchTerm}%");
                });
            }

            $dfusers = $query->paginate(10);
            $Roles = Roles::all();

            if ($request->ajax()) {
                return view('tabel_users', compact('dfusers', 'Roles'))->render();
            }

            return view('dfusers', compact('dfusers', 'Roles'));

        } catch (\Exception $e) {
            Log::error('Error in UsersController@index: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json(['error' => 'Terjadi kesalahan saat memuat data'], 500);
            }
            
            return back()->with('error', 'Terjadi kesalahan saat memuat data');
        }
    }

    public function getBerkasCount($id)
    {
        try {
            $count = UploadBerkas::where('id_user', $id)->count();
            return response()->json(['count' => $count]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal mendapatkan jumlah berkas'], 500);
        }
    }

    public function loginAs($id)
    {
        if (auth()->user()->role == '1') {  // Pastikan hanya admin yang bisa menggunakan fitur ini
            $user = User::findOrFail($id);
            auth()->logout();
            auth()->login($user);
            return redirect()->route('home')->with('success', 'Anda sekarang login sebagai ' . $user->name);
        }
        return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk melakukan ini');
    }

    public function destroy($id)
    {
        try {
            // Mulai transaction
            DB::beginTransaction();

            $user = User::findOrFail($id);

            // Cek jika user yang akan dihapus bukan user yang sedang login
            if ($user->id === auth()->id()) {
                return redirect()->back()->with('error', 'Tidak dapat menghapus akun yang sedang digunakan');
            }

            // Ambil semua berkas user
            $berkas = UploadBerkas::where('id_user', $id)->get();

            // Hapus file fisik dan record berkas
            foreach ($berkas as $file) {
                // Hapus file fisik
                if ($file->path_berkas && Storage::disk('private')->exists($file->path_berkas)) {
                    Storage::disk('private')->delete($file->path_berkas);
                }

                // Log penghapusan file
                Log::info('File deleted during user deletion', [
                    'user_id' => $id,
                    'file_path' => $file->path_berkas,
                    'deleted_by' => auth()->id()
                ]);

                // Hapus record berkas
                $file->forceDelete(); // Gunakan forceDelete jika menggunakan soft deletes
            }

            // Hapus user
            $user->delete();

            // Commit transaction
            DB::commit();

            // Log success
            Log::info('User deleted successfully', [
                'deleted_user_id' => $id,
                'deleted_by' => auth()->id(),
                'files_deleted' => $berkas->count()
            ]);

            return redirect()
                ->route('dfusers.index')
                ->with('success', 'Pengguna dan semua berkasnya berhasil dihapus');

        } catch (\Exception $e) {
            // Rollback transaction
            DB::rollBack();

            Log::error('Error deleting user: ' . $e->getMessage(), [
                'user_id' => $id,
                'error' => $e->getTraceAsString()
            ]);

            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus pengguna: ' . $e->getMessage());
        }
    }
    
}
