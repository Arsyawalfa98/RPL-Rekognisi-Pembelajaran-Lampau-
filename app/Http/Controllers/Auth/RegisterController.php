<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use App\Models\Siakad;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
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
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        $customRegex = [
            'lowercase' => '/[a-z]/',
            'uppercase' => '/[A-Z]/',
            'number' => '/[0-9]/',
            'special' => '/[@$!%*#?&]/'
        ];
        $bannedEmails = [
            '@administrator',
            '@admin',
            '@superadmin',
            '@cpanel',
            '@root'
        ];

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255',
                function ($attribute, $value, $fail) use ($customRegex) {
                    if (!preg_match($customRegex['lowercase'], $value)) {
                        $fail('Username harus mengandung minimal satu huruf kecil');
                    }
                    if (!preg_match($customRegex['uppercase'], $value)) {
                        $fail('Username harus mengandung minimal satu huruf besar');
                    }
                    if (!preg_match($customRegex['number'], $value)) {
                        $fail('Username harus mengandung minimal satu angka');
                    }
                }
            ],
            'nama_program_studi' => ['required', 'string', 'max:255'],
            'hp' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'email' => [
                'required', 
                'string', 
                'email', 
                'max:255', 
                'unique:users',
                function ($attribute, $value, $fail) use ($bannedEmails) {
                    foreach ($bannedEmails as $banned) {
                        if (str_contains(strtolower($value), $banned)) {
                            $fail('Email dengan kata "' . trim($banned, '@') . '" tidak diperbolehkan');
                        }
                    }
                }
            ],
            'nama_program_studi' => ['required', 'string', 'max:255'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                function ($attribute, $value, $fail) use ($customRegex) {
                    if (!preg_match($customRegex['lowercase'], $value)) {
                        $fail('Password harus mengandung minimal satu huruf kecil');
                    }
                    if (!preg_match($customRegex['uppercase'], $value)) {
                        $fail('Password harus mengandung minimal satu huruf besar');
                    }
                    if (!preg_match($customRegex['number'], $value)) {
                        $fail('Password harus mengandung minimal satu angka');
                    }
                    if (!preg_match($customRegex['special'], $value)) {
                        $fail('Password harus mengandung minimal satu karakter spesial (@$!%*#?&)');
                    }
                }
            ],
        ];

        $messages = [
            'name.required' => 'Nama wajib diisi',
            'name.string' => 'Nama harus berupa teks',
            'name.max' => 'Nama maksimal 255 karakter',
            
            'username.required' => 'Username wajib diisi',
            'username.string' => 'Username harus berupa teks',
            'username.max' => 'Username maksimal 255 karakter',
            
            'email.required' => 'Email wajib diisi',
            'email.string' => 'Email harus berupa teks',
            'email.email' => 'Format email tidak valid',
            'email.max' => 'Email maksimal 255 karakter',
            'email.unique' => 'Email sudah digunakan',
            
            'password.required' => 'Password wajib diisi',
            'password.string' => 'Password harus berupa teks',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ];

        return Validator::make($data, $rules, $messages);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    //controller lama
    // protected function create(array $data)
    // {
    //     return User::create([
    //         'name' => $data['name'],
    //         'username' => $data['username'],
    //         'role' => '2',
    //         // 'last_name' => $data['last_name'],
    //         'email' => $data['email'],
    //         'password' => $data['password'],
    //     ]);
    // }
    protected function create(array $data)
    {
        // Process program studi data
        $getDataProgramStudi = $data['nama_program_studi'];
        $parts = explode(',', $getDataProgramStudi);
        $idprodi = trim($parts[0]);
        
        $getNameProdiDipilih = null;
        if($idprodi) {
            $getNameProdiDipilih = Siakad::allDataProdi($idprodi);
        }

        return User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'role' => '2',
            'hp' => $data['hp'],
            'email' => $data['email'],
            'password' => $data['password'],
            'kodeunit' => $getNameProdiDipilih ? $getNameProdiDipilih->kodeunitparent : null,
            'namaunit' => $getNameProdiDipilih ? $getNameProdiDipilih->nama_parent : null,
            'kodeunitprodi' => $getNameProdiDipilih ? $getNameProdiDipilih->kodeunit : null,
            'nama_program_studi' => $getNameProdiDipilih ? $getNameProdiDipilih->nama_program_studi : null,
        ]);
    }
}
