<!DOCTYPE html>
<html>
<head>
    <title>Form Pendaftaran RPL</title>
    <style>
        /* A4 size styling */
        @page {
            size: A4;
            margin: 0;
        }
        
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            min-height: 100vh;
            background-color: #f5f5f5;
        }

        /* Main container */
        .main-container {
            width: 210mm; /* Lebar A4 */
            background: white;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin: 20px auto;
        }

        /* Header styling */
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding: 0 40px;
        }
        
        .header img {
            height: 70px;
            margin-bottom: 10px;
        }
        
        .header h2 {
            margin: 10px 0;
            font-size: 16px;
            font-weight: bold;
            line-height: 1.4;
        }

        /* Data container styling */
        .data-container {
            width: 100%;
            padding: 0 40px;
            margin-bottom: 20px;
        }
        
        .data-row {
            margin: 8px 0;
            display: flex;
            align-items: baseline;
        }
        
        .data-row label {
            width: 140px;
            font-weight: bold;
            flex-shrink: 0;
        }
        
        .data-row span {
            flex: 1;
        }

        /* Checkbox container styling */
        .checkbox-container {
            width: 100%;
            
            text-align: center;
        }
        
        .checkbox-group {
            margin: 15px 0;
        }
        
        .checkbox-group p {
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .checkbox-options {
            display: flex;
            justify-content: center;
            gap: 60px;
            margin: 10px 0;
        }
        
        .checkbox-option {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .checkbox-option input[type="checkbox"] {
            width: 16px;
            height: 16px;
        }

        /* Date and Signature styling */
        .date {
            text-align: right;
            padding: 0 60px;
            margin: 30px 0;
            font-size: 14px;
        }
        
        .signature-container {
            display: flex;
            justify-content: space-between;
            padding: 0 100px;
            margin-top: 80px;
        }
        
        .signature {
            text-align: center;
            width: 180px;
        }
        
        .signature p:first-child {
            margin-bottom: 70px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .signature .line {
            width: 180px;
            border-bottom: 1px solid #000;
            margin: 0 auto;
        }
        
        .signature p.nip {
            margin-top: 5px;
            font-size: 12px;
        }

        /* Print specific styling */
        @media print {
            body {
                background-color: white;
            }
            
            .main-container {
                box-shadow: none;
                margin: 0;
                padding: 30px;
            }
            
            .no-print {
                display: none;
            }
            
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .checkbox-option input[type="checkbox"] {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .signature-container {
                page-break-inside: avoid;
            }
        }

        /* Tombol print & close */
        .no-print button {
            padding: 8px 16px;
            margin: 20px;
            font-size: 14px;
            cursor: pointer;
            background: #4e73df;
            color: white;
            border: none;
            border-radius: 4px;
        }

        .no-print button:hover {
            background: #2e59d9;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header">
            <img src="{{ Storage::disk('private')->url('files/unipalogoterbaru.png') }}" alt="Logo">
            <h2>PENDAFTARAN MAHASISWA JALUR REKOGNISI PEMBELAJARAN LAMPAU (RPL)</h2>
        </div>

        <div class="data-container">
            <div class="data-row">
                <label>Nama:</label>
                <span>{{ $user->name }}</span>
            </div>
            <div class="data-row">
                <label>Email:</label>
                <span>{{ $user->email }}</span>
            </div>
            <div class="data-row">
                <label>NIK:</label>
                <span>{{ $user->nik }}</span>
            </div>
            <div class="data-row">
                <label>Fakultas:</label>
                <span>{{ $user->namaunit }}</span>
            </div>
            <div class="data-row">
                <label>Prodi:</label>
                <span>{{ $user->nama_program_studi }}</span>
            </div>
            <div class="data-row">
                <label>No Telp:</label>
                <span>{{ $user->hp }}</span>
            </div>
            <div class="data-row">
                <label>Tempat Lahir:</label>
                <span>{{ $user->tempat_lahir }}</span>
            </div>
            <div class="data-row">
                <label>Tanggal Lahir:</label>
                <span>{{ $user->tanggal_lahir }}</span>
            </div>
            <div class="data-row">
                <label>Jenis Kelamin:</label>
                <span>{{ $user->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
            </div>
            <div class="data-row">
                <label>Alamat:</label>
                <span>{{ $user->alamat }}</span>
            </div>
        </div>

        <div class="checkbox-container">
            <div class="checkbox-group">
                <p>Pilih dan checklist salah satu dari jalur RPL calon mahasiswa tersebut:</p>
                <div class="checkbox-options">
                    <div class="checkbox-option">
                        <input type="checkbox" id="transfer" name="jalur" value="transfer">
                        <label for="transfer">Jalur RPL Transfer SKS</label>
                    </div>
                    <div class="checkbox-option">
                        <input type="checkbox" id="perolehan" name="jalur" value="perolehan">
                        <label for="perolehan">Jalur RPL Perolehan SKS</label>
                    </div>
                </div>
            </div>

            <div class="checkbox-group">
                <p>Berdasarkan hasil wawancara pada calon mahasiswa jalur Rekognisi Pembelajaran Lampau (RPL) tersebut, maka dengan ini dinyatakan:</p>
                <div class="checkbox-options">
                    <div class="checkbox-option">
                        <input type="checkbox" id="lulus" name="status" value="lulus">
                        <label for="lulus">LULUS</label>
                    </div>
                    <div class="checkbox-option">
                        <input type="checkbox" id="tidak_lulus" name="status" value="tidak_lulus">
                        <label for="tidak_lulus">TIDAK LULUS</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="date">
            Surabaya, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}
        </div>

        <div class="signature-container">
            <div class="signature">
                <p>Petugas PMB</p>
                <div class="line"></div>
                {{-- <p style="margin-top: 10px;">____________________</p> --}}
                {{-- <p class="nip">NIP.</p> --}}
            </div>
            <div class="signature">
                <p>Tim RPL Fakultas</p>
                <div class="line"></div>
                {{-- <p style="margin-top: 10px;">____________________</p> --}}
                {{-- <p class="nip">NIP.</p> --}}
            </div>
        </div>

        <div class="no-print">
            <button onclick="window.print()">Print</button>
            <button onclick="window.close()">Close</button>
        </div>
    </div>

    <script>
        // Make checkboxes mutually exclusive for each group
        document.querySelectorAll('input[name="jalur"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                document.querySelectorAll('input[name="jalur"]')
                    .forEach(cb => cb !== this ? cb.checked = false : null);
            });
        });

        document.querySelectorAll('input[name="status"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                document.querySelectorAll('input[name="status"]')
                    .forEach(cb => cb !== this ? cb.checked = false : null);
            });
        });
    </script>
</body>
</html>