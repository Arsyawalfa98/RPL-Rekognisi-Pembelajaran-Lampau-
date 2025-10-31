@extends('layouts.admin')

@section('main-content')

    <!-- Page Heading -->
    {{-- <h1 class="h3 mb-4 text-gray-800">{{ __('JALUR') }}</h1> --}}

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
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center">
                    <img src="{{ Storage::disk('private')->url('files/AlurRPL.png') }}" alt="Logo" style="width: 100%; max-width: 800px; height: auto;">
                </div>
            </div>
        </div>
    </div>
@endsection
