@extends('layouts.landing')

@section('content')
<div class="hero-section">
    <div class="container">
        <h1 class="display-4">Selamat Datang di MyApp</h1>
        <p class="lead">Manajemen proyek lebih mudah, cepat, dan efisien.</p>
        <a href="{{ route('login') }}" class="btn btn-light btn-lg mt-3">Mulai Sekarang</a>
    </div>
</div>

<div class="container mt-5" id="fitur">
    <h2 class="text-center mb-4">Fitur Unggulan</h2>
    <div class="row">
        <div class="col-md-4 text-center">
            <i class="fas fa-tasks fa-3x mb-2 text-primary"></i>
            <h5>Manajemen Tugas</h5>
            <p>Atur proyek dan tugas dengan mudah dalam satu tempat.</p>
        </div>
        <div class="col-md-4 text-center">
            <i class="fas fa-chart-line fa-3x mb-2 text-success"></i>
            <h5>Statistik Proyek</h5>
            <p>Lihat progres proyek secara real-time dan terstruktur.</p>
        </div>
        <div class="col-md-4 text-center">
            <i class="fas fa-users fa-3x mb-2 text-warning"></i>
            <h5>Kolaborasi Tim</h5>
            <p>Bekerja sama dengan tim tanpa hambatan.</p>
        </div>
    </div>
</div>

<div class="container my-5" id="tentang">
    <h2 class="text-center mb-4">Tentang Kami</h2>
    <p class="text-center">MyApp adalah platform manajemen proyek modern untuk meningkatkan efisiensi dan kolaborasi dalam tim kerja Anda.</p>
</div>
@endsection
