@extends('layouts.admin')

@section('main-content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">{{ __('SERTIFIKAT') }}</h1>
    
    <!-- Alert Messages -->
    @if (session('success'))
        <div class="alert alert-success border-left-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger" style="text-align: center">
            <b style="font-size: 20px"> {{ session('error') }} </b>
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success border-left-success" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <!-- User Information -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Data Peserta</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nama:</strong> {{ Auth::user()->name }}</p>
                            <p><strong>Username:</strong> {{ Auth::user()->username }}</p>
                            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Tempat Lahir:</strong> {{ Auth::user()->tempat_lahir }}</p>
                            <p><strong>Tanggal Lahir:</strong> {{ Auth::user()->tanggal_lahir }}</p>
                            <p><strong>Program Studi:</strong> {{ Auth::user()->kodeunitprodi }} {{ Auth::user()->nama_program_studi ?: 'Belum memilih program studi' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(!Auth::user()->kodeunitprodi && Auth::user()->role === '2')
        <div class="alert alert-warning text-center">
            <h5>Sertifikat tidak dapat ditampilkan karena Anda belum memilih program studi</h5>
        </div>
    @else
        <!-- File Links -->
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Dokumen Sertifikat</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Dokumen</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $documents = [
                                            'E.1' => ['name' => 'Sertifikat Pelaksaan RPL - E.1' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1aKXHX9xnIPHSaJsI-CVgKMMH04ameXcO/view?usp=drive_link'],
                                            'E.2' => ['name' => 'Sertifikat Pelaksaan RPL - E.2' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1pMxlwGtRyoAyVlcIE0mYjLNKuUiZkkIP/view?usp=drive_link'],
                                            'E.3' => ['name' => 'Sertifikat Pelaksaan RPL - E.3' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1K4vy9VFZd3UsZ5KPr13O5ZzEDTgmIGft/view?usp=drive_link'],
                                            'E.4' => ['name' => 'Sertifikat Pelaksaan RPL - E.4' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/18pRIKBlWiq78l8S9OqrfHOT7Bw7wV5VW/view?usp=drive_link'],
                                            'E.6' => ['name' => 'Sertifikat Pelaksaan RPL - E.6' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1pz8rk6Y5DaQfFNwzxqdDur6Ce5Ro-3mk/view?usp=drive_link'],
                                            'E.7' => ['name' => 'Sertifikat Pelaksaan RPL - E.7' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1OON3YSup8T5yUii2vpusNdnLBfs7TP84/view?usp=drive_link'],
                                            'E.8' => ['name' => 'Sertifikat Pelaksaan RPL - E.8' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1M0L2eD-wCQ0dtN1urHaZFzz9m66YrQSf/view?usp=drive_link'],
                                            'E.9' => ['name' => 'Sertifikat Pelaksaan RPL - E.9' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1y5vuyKPK3pIRtXcB4UBMc0AqVL1zAYej/view?usp=drive_link'],
                                            'E.10' => ['name' => 'Sertifikat Pelaksaan RPL - E.10' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1ILeRQT2lzQLpmPHi3edTDUDvzutP_FDg/view?usp=drive_link'],
                                            'E.11' => ['name' => 'Sertifikat Pelaksaan RPL - E.11' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1qj1LNX8kOOnAXnj7_Q4NHT4aXfr6Uw40/view?usp=drive_link'],
                                            'E.14' => ['name' => 'Sertifikat Pelaksaan RPL - E.14' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1U8ZCtLaCzpKuYQUO7mTzYl_BbJKN7JTt/view?usp=drive_link'],
                                            'E.15' => ['name' => 'Sertifikat Pelaksaan RPL - E.15' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/13qbTsIBOK1HNGfXccV_AmT2dVC_pkAgL/view?usp=drive_link'],
                                            'F.1' => ['name' => 'Sertifikat Pelaksaan RPL - F.1' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/12yHnRtrqIpaLw7dJxG2fQaUCABEFMLly/view?usp=drive_link'],
                                            'F.2' => ['name' => 'Sertifikat Pelaksaan RPL - F.2' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1xIpPSgFv8Td-4t9Djclw9rxTFGHhIJx6/view?usp=drive_link'],
                                            'G.1' => ['name' => 'Sertifikat Pelaksaan RPL - G.1' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1lG1-clXlggTv3wUaZ76JNM45cHjnkVMy/view?usp=drive_link'],
                                            'G.2' => ['name' => 'Sertifikat Pelaksaan RPL - G.2' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1PBL3B7dgkLgG1_038RDh9gZUOe8ihDRg/view?usp=drive_link'],
                                            'H.1' => ['name' => 'Sertifikat Pelaksaan RPL - H.1' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1Fo-cIc7gRDLI26zuaPAn7smelk6E6WDA/view?usp=drive_link'],
                                            'H.2' => ['name' => 'Sertifikat Pelaksaan RPL - H.2' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1kgAqsDc_aduuZ-vJxh1c6f7WlCH-_JjP/view?usp=drive_link'],
                                            'I.1' => ['name' => 'Sertifikat Pelaksaan RPL - I.1' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1TSeO7v_JSKOPLYLF9rQ-I6InenJTaeeI/view?usp=drive_link'],
                                            'I.2' => ['name' => 'Sertifikat Pelaksaan RPL - I.2' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1t5pMiVo3qFs4g6ipzAyswzNbKrvI_qtv/view?usp=drive_link'],
                                            'K.2' => ['name' => 'Sertifikat Pelaksaan RPL - K.2' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/1cw_laIxFPKmBm7BGysiwOk5oGTHGRKyX/view?usp=drive_link'],
                                            'E.5' => ['name' => 'Sertifikat Pelaksaan RPL - E.5' . Auth::user()->nama_program_studi, 'link' => 'https://drive.google.com/file/d/17Uq3OeeI1H0gaJOfN5jpyBf3JPHUxheg/view?usp=drive_link']
                                        ];
                                    @endphp
                                

                                    @foreach($documents as $code => $doc)
                                        @if(Auth::user()->role === '1' || Auth::user()->role === '3' || Auth::user()->role === '5')
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $doc['name'] }}</td>
                                                <td>
                                                    <a href="{{ $doc['link'] }}" 
                                                    target="_blank" 
                                                    class="btn btn-success btn-sm">
                                                        <i class="fas fa-link fa-sm"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                        @else
                                            @if($code === Auth::user()->kodeunitprodi)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $doc['name'] }}</td>
                                                    <td>
                                                        <a href="{{ $doc['link'] }}" 
                                                        target="_blank" 
                                                        class="btn btn-success btn-sm">
                                                            <i class="fas fa-link fa-sm"></i> View
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection