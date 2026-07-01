@extends('layouts.app')

@section('title', $jadwal->nama_event)

@section('content')

<section class="py-5 bg-light">

    <div class="container">

        <div class="mb-4">

            <a href="{{ route('home') }}" class="btn btn-outline-primary rounded-pill">
                <i class="bi bi-arrow-left me-2"></i>
                Kembali
            </a>

        </div>

        <div class="card border-0 shadow-lg overflow-hidden">

            <div class="row g-0">

                <div class="col-lg-6">

                    <img
                        src="{{ asset('storage/'.$jadwal->gambar) }}"
                        class="img-fluid w-100"
                        style="height:100%;min-height:420px;object-fit:cover;">

                </div>

                <div class="col-lg-6">

                    <div class="card-body p-5">

                        <span class="badge bg-primary rounded-pill px-3 py-2 mb-3">

                            {{ $jadwal->cabang_olahraga }}

                        </span>

                        <h2 class="fw-bold mb-4">

                            {{ $jadwal->nama_event }}

                        </h2>

                        <table class="table table-borderless">

                            <tr>

                                <th width="180">

                                    <i class="bi bi-calendar-event text-primary me-2"></i>

                                    Tanggal

                                </th>

                                <td>

                                    {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d F Y') }}

                                </td>

                            </tr>

                            <tr>

                                <th>

                                    <i class="bi bi-geo-alt text-danger me-2"></i>

                                    Tempat

                                </th>

                                <td>

                                    {{ $jadwal->tempat }}

                                </td>

                            </tr>

                            <tr>

                                <th>

                                    <i class="bi bi-person text-success me-2"></i>

                                    Penanggung Jawab

                                </th>

                                <td>

                                    {{ $jadwal->penanggung_jawab }}

                                </td>

                            </tr>

                        </table>

                        <hr>

                        <h5 class="fw-bold mb-3">

                            Deskripsi Pertandingan

                        </h5>

                        <p class="text-muted lh-lg">

                            {{ $jadwal->deskripsi }}

                        </p>

                        <div class="mt-4">

                            <a href="{{ route('home') }}"
                                class="btn btn-primary rounded-pill px-4">

                                <i class="bi bi-house-door me-2"></i>

                                Kembali ke Beranda

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection