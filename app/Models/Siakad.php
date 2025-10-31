<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siakad extends Model
{
    use HasFactory;

    protected $connection = 'siakad';
    // Tambahkan atribut lain yang diperlukan
    public function __construct()
    {
        $this->connection = 'siakad';
        
    }

    public static function authenticateUserMitra($username, $password)
    {
        $user = self::findByUsername($username);
        if ($user && $user->password === md5($password)) {
            return $user;
        }
        return null;
    }

    public static function findByUsername($username)
    {
        return DB::connection('siakad')
            ->table('gate.sc_user')
            ->where('username', $username)
            ->first();
    }

    public static function allDataUserMitra($idpegawai)
    {
        $query = DB::connection('siakad')
            ->table('gate.sc_user as u')
            ->join('sdm.ms_pegawai as p', 'u.idpegawai', '=', 'p.idpegawai')
            ->where('u.idpegawai', $idpegawai)
            ->first();
        return $query;
    }

    public static function allDataUnit($idunit)
    {
        $query = DB::connection('siakad')
            ->table('sdm.ms_unit as mu')
            ->where('mu.idunit', $idunit)
            ->first();
        return $query;
    }

    public static function allDataProdi($idprodi = null)
    {
        if($idprodi != null || $idprodi != ''){
                $parentProdi = DB::connection('siakad')
                ->table('akademik.ak_prodi as ap')
                ->select('ap.nama_program_studi', 'u.kodeunit', 'u.kodeunitparent', 'parent.namaunit as nama_parent')
                ->join('gate.ms_unit as u', 'u.kodeunit', '=', 'ap.kodeunit')
                ->leftJoin('gate.ms_unit as parent', 'parent.kodeunit', '=', 'u.kodeunitparent')
                ->where('u.kodeunit', $idprodi)
                ->get()->first();
            
            return $parentProdi;
        
        }else{
            $excludedKodeunits = [
                'J.1', 'J.2', 'J.3', 'J.4', 'KS.LN', 'E.13', 'E.16', 'PMM.A', 'V', 'E.12', 'E', 'R',
                '7E1', '7E2', '7E3', 'V.5', 'V.6', 'V.7', 'V.8', 'K.8', 'K.1', 'K.7', 'K.9' , 'V.9', 'E.17'
            ];

            $prodi = DB::connection('siakad')
                ->table('akademik.ak_prodi as ap')
                ->select('ap.nama_program_studi', 'u.kodeunit')
                ->join('gate.ms_unit as u', 'u.kodeunit', '=', 'ap.kodeunit')
                ->whereNotIn('ap.kodeunit', $excludedKodeunits)
                ->get();

            // Transformasi data ke format yang diinginkan
            $transformedProdi = $prodi->map(function ($item) {
                return [
                    'prodi_yang_ditempuh' => $item->kodeunit . ' , ' . $item->nama_program_studi
                ];
            })->values()->toArray();

            return $transformedProdi;
        }
    }

    /**
     * Search users from Siakad by name (userdesc)
     * Untuk fitur autocomplete di form sinkronisasi
     */
    public static function searchUsersByName($searchTerm)
    {
        return DB::connection('siakad')
            ->table('gate.sc_user as u')
            ->join('sdm.ms_pegawai as p', 'u.idpegawai', '=', 'p.idpegawai')
            ->select(
                'u.username',
                'u.userdesc',
                'u.idpegawai',
                'p.tmplahir',
                'p.tgllahir',
                'p.jeniskelamin',
                'p.email',
                'p.emailpribadi',
                'p.idunit'
            )
            ->where('u.userdesc', 'LIKE', '%' . $searchTerm . '%')
            ->limit(10) // Batasi hasil untuk performance
            ->get();
    }

    /**
     * Get complete user data by idpegawai untuk sinkronisasi
     * Gabungan dari beberapa method yang sudah ada
     */
    public static function getCompleteUserData($idpegawai)
    {
        // Ambil data user dan pegawai
        $userData = DB::connection('siakad')
            ->table('gate.sc_user as u')
            ->join('sdm.ms_pegawai as p', 'u.idpegawai', '=', 'p.idpegawai')
            ->where('u.idpegawai', $idpegawai)
            ->select(
                'u.username',
                'u.userdesc',
                'u.idpegawai',
                'p.tmplahir',
                'p.tgllahir', 
                'p.jeniskelamin',
                'p.email',
                'p.emailpribadi',
                'p.idunit'
            )
            ->first();

        if (!$userData) {
            return null;
        }

        // Ambil data unit
        $unitData = self::allDataUnit($userData->idunit);
        
        // Gabungkan data
        $completeData = (object) array_merge((array) $userData, [
            'kodeunit' => $unitData->kodeunit ?? null,
            'namaunit' => $unitData->namaunit ?? null,
        ]);

        return $completeData;
    }

    /**
     * Check if user exists in local database
     * Untuk validasi sebelum sinkronisasi
     */
    public static function checkUserExistsLocal($username = null, $idpegawai = null)
    {
        $query = \App\Models\User::query();
        
        if ($username) {
            $query->where('username', $username);
        }
        
        if ($idpegawai) {
            $query->orWhere('idpegawai', $idpegawai);
        }
        
        return $query->first();
    }
}