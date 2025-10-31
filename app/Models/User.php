<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string $image
 * @property string $role
 * @property int $is_active
 * @property string $nik
 * @property string $tempat_lahir
 * @property string $tanggal_lahir
 * @property string $jk
 * @property string $alamat
 * @property string $hp
 * @property string $kodeunit
 * @property string $namaunit
 * @property string $kodeunitprodi
 * @property string $nama_program_studi
 * @method static \App\Models\User findOrFail($id)
 * @method bool save()
 */

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'username', 
        'last_name',
        'role', 
        'hp',
        'email', 
        'email_verified_at', 
        'is_active',
        'password',
        'idpegawai',
        'tempat_lahir',
        'tanggal_lahir',
        'jk',
        'kodeunit',
        'namaunit',
        'kodeunitprodi',
        'nama_program_studi',
        'statuspenerimaan',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get the user's full name.
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        if (is_null($this->last_name)) {
            return "{$this->name}";
        }

        return "{$this->name} {$this->last_name}";
    }

    /**
     * Set the user's password.
     *
     * @param string $value
     * @return void
     */
    public function setPasswordAttribute($value)
    {
        // Hanya hash jika value tidak null dan tidak kosong
        if (!is_null($value) && $value !== '') {
            $this->attributes['password'] = bcrypt($value);
        } else {
            // Jika null atau kosong, simpan sebagai null
            $this->attributes['password'] = null;
        }
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}