@extends('layouts.admin')

@section('title','Dashboard')

@section('content')

<h3 class="fw-bold mb-4">

Dashboard Admin

</h3>

<div class="row g-4">

    <div class="col-lg-4">

        <div class="card border-0 shadow-sm">

            <div class="card-body text-center">

                <i class="bi bi-calendar-event display-5 text-primary"></i>

                <h2 class="fw-bold mt-3">

                    {{ $totalJadwal }}

                </h2>

                <p class="text-muted">

                    Total Jadwal

                </p>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card border-0 shadow-sm">

            <div class="card-body text-center">

                <i class="bi bi-trophy display-5 text-warning"></i>

                <h2 class="fw-bold mt-3">

                    {{ $totalCabang }}

                </h2>

                <p class="text-muted">

                    Cabang Olahraga

                </p>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card border-0 shadow-sm">

            <div class="card-body text-center">

                <i class="bi bi-person-check display-5 text-success"></i>

                <h2 class="fw-bold mt-3">

                    1

                </h2>

                <p class="text-muted">

                    Admin Aktif

                </p>

            </div>

        </div>

    </div>

</div>

<div class="row mt-5">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white">

                <h5 class="fw-bold mb-0">

                    Jadwal Pertandingan Terbaru

                </h5>

            </div>

            <div class="card-body">

                <table class="table table-hover">

                    <thead>

                        <tr>

                            <th>Event</th>

                            <th>Cabang</th>

                            <th>Tanggal</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($jadwalTerbaru as $item)

                        <tr>

                            <td>{{ $item->nama_event }}</td>

                            <td>

                                <span class="badge bg-primary">

                                    {{ $item->cabang_olahraga }}

                                </span>

                            </td>

                            <td>

                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="3" class="text-center">

                                Belum ada data.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white">

                <h5 class="fw-bold mb-0">

                    Event Terdekat

                </h5>

            </div>

            <div class="card-body">

                @if($eventTerdekat)

                    <img
                        src="{{ asset('storage/'.$eventTerdekat->gambar) }}"
                        class="img-fluid rounded mb-3">

                    <h5>

                        {{ $eventTerdekat->nama_event }}

                    </h5>

                    <p>

                        <i class="bi bi-calendar-event"></i>

                        {{ \Carbon\Carbon::parse($eventTerdekat->tanggal)->format('d F Y') }}

                    </p>

                    <p>

                        <i class="bi bi-geo-alt"></i>

                        {{ $eventTerdekat->tempat }}

                    </p>

                @else

                    <p class="text-muted">

                        Belum ada event.

                    </p>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection