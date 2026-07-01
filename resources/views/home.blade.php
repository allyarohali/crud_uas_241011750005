@extends('layouts.app')

@section('title','Home')

@section('content')

<!-- ================= HERO ================= -->

<section class="hero">

<div class="container">

<div class="row align-items-center gy-5">

<div class="col-lg-6">

<span class="badge bg-primary px-3 py-2 rounded-pill mb-3">
Sistem Informasi Olahraga
</span>

<h1 class="display-4 fw-bold mb-4">

Kelola

<span class="text-primary">

Jadwal Pertandingan

</span>

dengan Mudah

</h1>

<p class="lead text-muted">

Website ini menyediakan informasi jadwal pertandingan olahraga secara
lengkap sehingga pengguna dapat mengetahui waktu pelaksanaan, lokasi,
dan informasi setiap event olahraga.

</p>

<div class="mt-4">

<a href="#jadwal" class="btn btn-primary btn-lg rounded-pill px-4 me-2">
Lihat Jadwal
</a>

<a href="#tentang" class="btn btn-outline-primary btn-lg rounded-pill px-4">
Pelajari
</a>

</div>

</div>

<div class="col-lg-6 text-center">

<img src="{{ asset('images/hero.webp') }}"
class="img-fluid hero-img">

</div>

</div>

</div>

</section>

<!-- ================= TENTANG ================= -->

<section id="tentang" class="py-5">

<div class="container">

<div class="row align-items-center gy-5">

<div class="col-lg-6">

<img src="{{ asset('images/about.webp') }}"
class="img-fluid">

</div>

<div class="col-lg-6">

<span class="text-primary fw-semibold">
Tentang Website
</span>

<h2 class="fw-bold my-3">
Sistem Informasi Jadwal Pertandingan
</h2>

<p class="text-muted">

Website ini dibuat untuk memudahkan pengguna memperoleh informasi
jadwal pertandingan olahraga secara cepat dan akurat.

</p>

<p class="text-muted">

Pengunjung dapat mengetahui nama event, tanggal pelaksanaan,
lokasi pertandingan, serta informasi penyelenggara tanpa harus
mencari informasi dari berbagai sumber.

</p>

<div class="row mt-4">

<div class="col-md-6 mb-4">

<div class="d-flex">

<i class="bi bi-calendar-event text-primary fs-2 me-3"></i>

<div>

<h6 class="fw-bold">
Informasi Jadwal
</h6>

<small class="text-muted">
Menampilkan jadwal pertandingan terbaru.
</small>

</div>

</div>

</div>

<div class="col-md-6 mb-4">

<div class="d-flex">

<i class="bi bi-geo-alt text-primary fs-2 me-3"></i>

<div>

<h6 class="fw-bold">
Lokasi Event
</h6>

<small class="text-muted">
Menampilkan tempat pertandingan berlangsung.
</small>

</div>

</div>

</div>

<div class="col-md-6">

<div class="d-flex">

<i class="bi bi-trophy text-primary fs-2 me-3"></i>

<div>

<h6 class="fw-bold">
Berbagai Cabang
</h6>

<small class="text-muted">
Futsal, Basket, Badminton dan lainnya.
</small>

</div>

</div>

</div>

<div class="col-md-6">

<div class="d-flex">

<i class="bi bi-clock-history text-primary fs-2 me-3"></i>

<div>

<h6 class="fw-bold">
Update Berkala
</h6>

<small class="text-muted">
Informasi selalu diperbarui oleh admin.
</small>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</section>

<!-- ================= JADWAL ================= -->

<section id="jadwal" class="py-5 bg-light">

<div class="container">

<div class="text-center mb-5">

<h2 class="fw-bold">

Jadwal Pertandingan Terbaru

</h2>

<p class="text-muted">

Beberapa pertandingan yang akan segera dilaksanakan.

</p>

</div>

<div class="row">

@forelse($jadwal as $item)

<div class="col-lg-4 mb-4">

<div class="card border-0 shadow-sm h-100">

<img src="{{ asset('storage/'.$item->gambar) }}"
class="card-img-top"
style="height:220px;object-fit:cover;">

<div class="card-body">

<span class="badge bg-primary mb-3">

{{ $item->cabang_olahraga }}

</span>

<h5 class="fw-bold">

{{ $item->nama_event }}

</h5>

<p>

<i class="bi bi-calendar-event"></i>

{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}

</p>

<p>

<i class="bi bi-geo-alt"></i>

{{ $item->tempat }}

</p>

<a href="{{ route('detail',$item->id) }}"
class="btn btn-outline-primary w-100 rounded-pill">

Lihat Detail

</a>

</div>

</div>

</div>

@empty

<div class="col-12">

<div class="alert alert-info">

Belum ada jadwal pertandingan.

</div>

</div>

@endforelse

</div>

</div>

</section>

<!-- ================= STATISTIK ================= -->

<section class="py-5">

    <div class="container">

        <div class="row g-4 text-center">

            <div class="col-md-3">

                <div class="card border-0 shadow-sm p-4 h-100">

                    <i class="bi bi-calendar-event text-primary fs-1 mb-3"></i>

                    <h2 class="fw-bold">120+</h2>

                    <p class="text-muted mb-0">
                        Jadwal Pertandingan
                    </p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card border-0 shadow-sm p-4 h-100">

                    <i class="bi bi-trophy text-warning fs-1 mb-3"></i>

                    <h2 class="fw-bold">8</h2>

                    <p class="text-muted mb-0">
                        Cabang Olahraga
                    </p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card border-0 shadow-sm p-4 h-100">

                    <i class="bi bi-geo-alt text-danger fs-1 mb-3"></i>

                    <h2 class="fw-bold">15</h2>

                    <p class="text-muted mb-0">
                        Lokasi Pertandingan
                    </p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card border-0 shadow-sm p-4 h-100">

                    <i class="bi bi-people text-success fs-1 mb-3"></i>

                    <h2 class="fw-bold">500+</h2>

                    <p class="text-muted mb-0">
                        Peserta
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= CTA ================= -->

<section class="py-5">

    <div class="container">

        <div class="bg-primary text-white rounded-4 p-5 text-center shadow">

            <h2 class="fw-bold mb-3">
                Jangan Lewatkan Jadwal Pertandingan Terbaru
            </h2>

            <p class="mb-4">

                Dapatkan informasi pertandingan olahraga dengan cepat,
                akurat, dan selalu diperbarui.

            </p>

            <a href="#jadwal" class="btn btn-light btn-lg rounded-pill px-5">

                Lihat Jadwal

            </a>

        </div>

    </div>

</section>

<!-- ================= KONTAK ================= -->

<section id="kontak" class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <span class="text-primary fw-semibold">
                HUBUNGI KAMI
            </span>

            <h2 class="fw-bold mt-2">
                Informasi Kontak
            </h2>

            <p class="text-muted">
                Jika memiliki pertanyaan mengenai jadwal pertandingan,
                silakan hubungi kami melalui informasi berikut.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="card border-0 shadow-sm text-center p-4 h-100">

                    <i class="bi bi-geo-alt-fill text-danger fs-1 mb-3"></i>

                    <h5>Alamat</h5>

                    <p class="text-muted mb-0">
                        Universitas Pamulang<br>
                        Jl. Surya Kencana No.1<br>
                        Tangerang Selatan
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-0 shadow-sm text-center p-4 h-100">

                    <i class="bi bi-envelope-fill text-primary fs-1 mb-3"></i>

                    <h5>Email</h5>

                    <p class="text-muted mb-0">
                        info@jadwalpertandingan.com
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-0 shadow-sm text-center p-4 h-100">

                    <i class="bi bi-telephone-fill text-success fs-1 mb-3"></i>

                    <h5>Telepon</h5>

                    <p class="text-muted mb-0">
                        +62 812-3456-7890
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
