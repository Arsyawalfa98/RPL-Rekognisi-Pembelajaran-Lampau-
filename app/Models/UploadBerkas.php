<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UploadBerkas extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'upload_berkas';
    protected $primaryKey = 'id_upload';
    
    protected $casts = [
        'waktu_upload' => 'datetime',
        'waktu_verifikasi' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    protected $fillable = [
        'id_pengupload',
        'id_user',
        'kode_file',
        'nama_berkas',
        'path_berkas',
        'tipe_berkas',
        'ukuran_berkas',
        'status',
        'keterangan',
        'hash_file'
    ];

    // Relasi ke user pengupload
    public function pengupload()
    {
        return $this->belongsTo(User::class, 'id_pengupload');
    }

    // Relasi ke user pemilik berkas
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Get nama form berdasarkan kode
    public static function getNamaForm($kode)
    {
        $forms = [
            '1' => 'FORMULIR DAFTAR RIWAYAT HIDUP (CURRICULUM VITAE)',
            '2' => 'FORMULIR APLIKASI RPL TIPE A (Form 2/F02)',
            '3' => 'FORMULIR EVALUASI DIRI RPL TIPE A (Form 3/F03)'
        ];

        return $forms[$kode] ?? 'Unknown Form';
    }
}