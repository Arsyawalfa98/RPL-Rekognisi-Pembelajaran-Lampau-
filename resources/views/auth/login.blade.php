@extends('layouts.auth')

@section('main-content')
<!-- Tambahkan script untuk SweetAlert2 -->
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            showConfirmButton: true,
            confirmButtonColor: '#4e73df',
            timer: 5000,
            timerProgressBar: true,
            customClass: {
                container: 'my-swal'
            }
        });
    });
</script>
@endif

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            html: `<ul class="pl-4 my-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
                </ul>`,
            showConfirmButton: true,
            confirmButtonColor: '#4e73df',
            customClass: {
                container: 'my-swal'
            }
        });
    });
</script>
@endif
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="row">
                        <!-- Hapus d-none d-lg-block agar tampil di mobile -->
                        <div class="col-lg-6 col-md-12 text-center" style="background-color: #2e2f30;">
                            <div class="d-flex flex-column align-items-center justify-content-center py-4">
                                <img src="{{ Storage::disk('private')->url('files/unipalogoterbaru.png') }}" 
                                     alt="Logo" 
                                     style="max-width: 60%; height: auto; object-fit: contain; margin-bottom: 20px; margin-top:30%;"
                                     class="img-fluid"> <!-- Tambah class img-fluid -->
                                
                                <a href="https://s.id/kaprodiadibuana" 
                                   target="_blank" 
                                   class="btn btn-primary mb-4" 
                                   style="background: linear-gradient(to right, #4e73df, #36b9cc); 
                                          border: none; 
                                          padding: 10px 30px; 
                                          font-size: 16px;
                                          border-radius: 5px;
                                          color: white;
                                          text-decoration: none;
                                          transition: all 0.3s ease;">
                                    Kontak
                                </a>
                            </div>
                        </div>
                        <di<div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-4">{{ __('Login') }}</h1>
                                </div>
                                @if (session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                @if ($errors->any())
                                    <div class="alert alert-danger border-left-danger" role="alert">
                                        <ul class="pl-4 my-2">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('login') }}" class="user">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                    <div class="form-group">
                                        <input type="text" class="form-control form-control-user" name="username" placeholder="{{ __('Input Username') }}" value="{{ old('username') }}" required autofocus>
                                    </div>

                                    <div class="form-group">
                                        <input type="password" class="form-control form-control-user" name="password" placeholder="{{ __('Password') }}" required>
                                    </div>

                                    {{-- <div class="form-group">
                                        <div class="custom-control custom-checkbox small">
                                            <input type="checkbox" class="custom-control-input" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="remember">{{ __('Remember Me') }}</label>
                                        </div>
                                    </div> --}}
                                    {{-- Tambahkan reCAPTCHA di sini --}}
                                    <div class="form-group">
                                        {!! NoCaptcha::renderJs() !!}
                                        {!! NoCaptcha::display() !!}
                                        @error('g-recaptcha-response')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary btn-user btn-block">
                                            {{ __('Login') }}
                                        </button>
                                    </div>
                                </form>

                                <hr>

                                {{-- @if (Route::has('password.request'))
                                    <div class="text-center">
                                        <a class="small" href="{{ route('password.request') }}">
                                            {{ __('Forgot Password?') }}
                                        </a>
                                    </div>
                                @endif
                                --}}
                                @if (Route::has('register'))
                                    <div class="text-center">
                                        <a class="small" href="{{ route('register') }}">{{ __('Buat Akun RPL!') }}</a>
                                    </div>
                                @endif 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Tambahkan CSS responsif -->
<style>
    @media (max-width: 991.98px) {
        .card {
            margin: 0 !important;
            border-radius: 0;
        }
        
        .card-body {
            padding: 0;
        }
        
        .row {
            margin: 0;
        }
        
        .col-lg-6 {
            padding: 0;
        }
        
        .img-fluid {
            max-width: 80% !important;
        }
        
        .p-5 {
            padding: 2rem !important;
        }
    }
    </style>
@endsection
