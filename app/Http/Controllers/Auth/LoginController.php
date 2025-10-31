<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;
use App\Models\Siakad;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except(['logout', 'loginDenganMitraDariPMB']);
        $this->middleware('guest')->except('logout');
        $this->middleware('throttle.login')->only('login');
    }

    protected function redirectTo()
    {
        session()->flash('success', 'Selamat Datang Di RPL Unipa Surabaya!');
        return $this->redirectTo;
    }

    public function loginDenganMitraDariPMB($username)
    {
        // Cari user berdasarkan username di database lokal
        $user = User::where('username', $username)->first();
        
        // Jika user ditemukan di lokal
        if ($user) {
            // Cek apakah user aktif
            if ($user->is_active != 1) {
                return redirect()->route('login')
                    ->withErrors(['username' => 'Akun Anda belum aktif. Silahkan hubungi admin di kontak.']);
            }
    
            // Login user
            Auth::login($user, true); // true untuk "remember"
    
            // Update remember token jika perlu
            if (is_null($user->remember_token)) {
                $rememberToken = Str::random(60);
                $user->remember_token = $rememberToken;
                $user->save();
            }
    
            // Set cookie dan session
            Cookie::queue('remember_token', $user->remember_token, 120);
            Session::put('user_id', $user->id);
            Session::put('user_name', $user->name);
            Session::put('user_role', $user->role);
            config(['session.lifetime' => 120]);
    
            // Flash success message
            session()->flash('success', 'Selamat Datang Di RPL Unipa Surabaya!');
    
            // Redirect ke halaman utama
            return redirect()->intended(RouteServiceProvider::HOME);
        } 
        // Jika user tidak ditemukan di lokal, cek di Siakad
        else {
            try {
                // Dapatkan data user dari Siakad menggunakan fungsi yang tersedia
                $siakadUser = Siakad::findByUsername($username);
                
                if (!$siakadUser) {
                    return redirect()->route('login')
                        ->withErrors(['username' => 'Pengguna tidak ditemukan di sistem.']);
                }
    
                // Dapatkan data lengkap user dari Siakad
                $getAllDataUserMitra = Siakad::allDataUserMitra($siakadUser->idpegawai);
                
                if (!$getAllDataUserMitra) {
                    return redirect()->route('login')
                        ->withErrors(['username' => 'Data pengguna tidak lengkap di sistem.']);
                }
                
                $getKodeUnitandNameUnit = Siakad::allDataUnit($getAllDataUserMitra->idunit);
    
                // Cek apakah ada user dengan idpegawai yang sama di lokal
                $ceklocalDataUserIdpegawai = User::where('idpegawai', $getAllDataUserMitra->idpegawai)->first();
    
                if (!$ceklocalDataUserIdpegawai) {
                    // Jika tidak ada user dengan idpegawai tersebut, cek berdasarkan username
                    $ceklocalDataUserUsername = User::where('username', $getAllDataUserMitra->username)->first();
    
                    if (!$ceklocalDataUserUsername) {
                        // Buat user baru jika tidak ada
                        $user = User::create([
                            'username' => $getAllDataUserMitra->username,
                            'name' => $getAllDataUserMitra->userdesc,
                            'tempat_lahir' => $getAllDataUserMitra->tmplahir ?? '',
                            'tanggal_lahir' => $getAllDataUserMitra->tgllahir ?? null,
                            'jk' => $getAllDataUserMitra->jeniskelamin ?? '',
                            'role' => '2',
                            'kodeunit' => $getKodeUnitandNameUnit->kodeunit ?? '',
                            'namaunit' => $getKodeUnitandNameUnit->namaunit ?? '',
                            'email_verified_at' => now(),
                            'email' => $getAllDataUserMitra->email ?? $getAllDataUserMitra->emailpribadi ?? '',
                            'is_active' => '1',
                            'idpegawai' => $getAllDataUserMitra->idpegawai,
                        ]);
                    } else {
                        // Jika ada user dengan username tersebut, periksa role
                        if (in_array($ceklocalDataUserUsername->role, ['3', '4', '5'])) {
                            if (is_null($ceklocalDataUserUsername->idpegawai)) {
                                $ceklocalDataUserUsername->idpegawai = $getAllDataUserMitra->idpegawai;
                            }
                            $ceklocalDataUserUsername->save();
                            $user = $ceklocalDataUserUsername;
                        } else {
                            return redirect()->route('login')
                                ->withErrors(['username' => 'Ada kesalahan di akun Anda. Silahkan hubungi admin.']);
                        }
                    }
                } else {
                    // Jika ada user dengan idpegawai yang sama, update data
                    $user = User::updateOrCreate(
                        ['idpegawai' => $getAllDataUserMitra->idpegawai],
                        [
                            'username' => $getAllDataUserMitra->username,
                            'name' => $getAllDataUserMitra->userdesc,
                            'tempat_lahir' => $getAllDataUserMitra->tmplahir ?? '',
                            'tanggal_lahir' => $getAllDataUserMitra->tgllahir ?? null,
                            'jk' => $getAllDataUserMitra->jeniskelamin ?? '',
                            'kodeunit' => $getKodeUnitandNameUnit->kodeunit ?? '',
                            'namaunit' => $getKodeUnitandNameUnit->namaunit ?? '',
                            'email_verified_at' => now(),
                            'email' => $getAllDataUserMitra->email ?? $getAllDataUserMitra->emailpribadi ?? '',
                        ]
                    );
                }
    
                // Generate/update remember token
                if (is_null($user->remember_token)) {
                    $rememberToken = Str::random(60);
                    $user->remember_token = $rememberToken;
                    $user->save();
                }
    
                // Login user dan set session
                Auth::login($user, true);
                Cookie::queue('remember_token', $user->remember_token, 120);
                Session::put('user_id', $user->id);
                Session::put('user_name', $user->name);
                Session::put('user_role', $user->role);
                config(['session.lifetime' => 120]);
    
                session()->flash('success', 'Selamat Datang Di RPL Unipa Surabaya!');
                return redirect()->intended(RouteServiceProvider::HOME);
            } catch (\Exception $e) {
                // Tambahkan logging untuk melacak error
                \Log::error('Error in loginDenganMitraDariPMB: ' . $e->getMessage());
                \Log::error($e->getTraceAsString());
                
                return redirect()->route('login')
                    ->withErrors(['username' => 'Terjadi kesalahan sistem. Silahkan hubungi admin.']);
            }
        }
    }
}
