@extends('layouts.admin')

@section('title','Detail Jadwal')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold">

            Detail Jadwal Pertandingan

        </h3>

        <p class="text-muted">

            Informasi lengkap mengenai pertandingan.

        </p>

    </div>

    <a href="{{ route('jadwal.index') }}"
        class="btn btn-outline-secondary rounded-pill">

        <i class="bi bi-arrow-left me-2"></i>

        Kembali

    </a>

</div>

<div class="card border-0 shadow-sm">

    <div class="row g-0">

        <div class="col-lg-5">

            <img
                src="{{ asset('storage/'.$jadwal->gambar) }}"
                class="img-fluid rounded-start w-100"
                style="height:100%; object-fit:cover;">

        </div>

        <div class="col-lg-7">

            <div class="card-body p-4">

                <h2 class="fw-bold">

                    {{ $jadwal->nama_event }}

                </h2>

                <span class="badge bg-primary rounded-pill mb-4">

                    {{ $jadwal->cabang_olahraga }}

                </span>

                <table class="table">

                    <tr>

                        <th width="220">

                            Tanggal

                        </th>

                        <td>

                            {{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d F Y') }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Tempat

                        </th>

                        <td>

                            {{ $jadwal->tempat }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Penanggung Jawab

                        </th>

                        <td>

                            {{ $jadwal->penanggung_jawab }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Deskripsi

                        </th>

                        <td>

                            {{ $jadwal->deskripsi }}

                        </td>

                    </tr>

                </table>

                <a
                    href="{{ route('jadwal.edit',$jadwal->id) }}"
                    class="btn btn-warning rounded-pill">

                    <i class="bi bi-pencil-square me-2"></i>

                    Edit Jadwal

                </a>

            </div>

        </div>

    </div>

</div>

@endsection