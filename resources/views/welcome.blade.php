@extends('layouts.master')

@section('title', 'Beranda')

@section('content')
<div class="container mt-4 mb-4">

    <div class="p-5 mb-4 bg-primary text-white border-0 rounded-4 shadow text-center" style="background: linear-gradient(135deg, #198754 0%, #157347 50%, #0f5132 100%) !important;">
        <div class="container-fluid py-5">

            <h1 class="display-5 fw-bold mb-3">
                Sistem Informasi Pengaduan (SIGAP)
            </h1>

            <p class="col-md-8 mx-auto fs-5 text-light">
                Sampaikan keluhan, saran, dan aspirasi Anda mengenai
                infrastruktur dan layanan publik di lingkungan kita.
                Cepat, Aman, dan Transparan.
            </p>

            <div class="mt-4">

                {{-- Tombol Utama --}}
                <a href="{{ route('user.lapor') }}"
                   class="btn btn-light text-success btn-lg px-4 gap-3 shadow-lg rounded-pill fw-bold">
                    Tulis Pengaduan Sekarang
                </a>

                {{-- Tombol daftar hanya muncul jika belum login --}}
                @guest
                    <a href="{{ route('register') }}"
                       class="btn btn-outline-light text-white btn-lg px-4 ms-2 rounded-pill fw-bold">
                        Daftar Akun Baru
                    </a>
                @endguest

            </div>

        </div>
    </div>

</div>
@endsection