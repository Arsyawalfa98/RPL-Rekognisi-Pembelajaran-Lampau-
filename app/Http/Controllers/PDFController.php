<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Crypt;

class PDFController extends Controller
{
    public function view($encrypted)
    {
        try {
            $path = Crypt::decryptString($encrypted);
            
            // Validasi path untuk mencegah directory traversal
            if (!$this->isValidPath($path)) {
                return abort(404);
            }

            if (Storage::disk('private')->exists($path)) {
                $file = Storage::disk('private')->get($path);
                $response = Response::make($file, 200);
                $response->header('Content-Type', 'application/pdf');
                $response->header('Content-Disposition', 'inline');
                // Mencegah clickjacking
                $response->header('X-Frame-Options', 'SAMEORIGIN');
                // Mencegah MIME-type sniffing
                $response->header('X-Content-Type-Options', 'nosniff');
                return $response;
            }
            return abort(404);
        } catch (\Exception $e) {
            return abort(404);
        }
    }

    public function download($encrypted)
    {
        try {
            $path = Crypt::decryptString($encrypted);
            
            // Validasi path
            if (!$this->isValidPath($path)) {
                return abort(404);
            }

            if (Storage::disk('private')->exists($path)) {
                return Storage::disk('private')->download($path);
            }
            return abort(404);
        } catch (\Exception $e) {
            return abort(404);
        }
    }

    private function isValidPath($path)
    {
        // Mengambil kode prodi user yang sedang login
        $kodeProdi = Auth::user()->kodeunitprodi;
        
        // File yang selalu diizinkan (seperti pedoman umum)
        $allowedPaths = [
            'files/PEDOMAN RPL UNIVERSITAS PGRI ADI BUANA SURABAYA_TERBARU.pdf',
            'files/6.Formulir_Daftar_Riwayat_Hidup_Pemohon_(Form_7_F07).pdf',
            'files/2.Formulir_Aplikasi_RPL_Tipe_A_(Form_2_F02).pdf'
        ];

        // Cek apakah file ada dalam daftar yang selalu diizinkan
        if (in_array($path, $allowedPaths)) {
            return true;
        }

        // Cek apakah file dimulai dengan kode prodi user
        $fileName = basename($path);
        return str_starts_with($fileName, $kodeProdi . '_') || 
               str_starts_with($fileName, $kodeProdi . '.');
    }
}