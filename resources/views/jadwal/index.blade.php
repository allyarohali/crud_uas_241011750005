@extends('layouts.admin')

@section('title','Data Jadwal')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-1">
            Data Jadwal Pertandingan
        </h3>

        <p class="text-muted mb-0">
            Kelola seluruh jadwal pertandingan olahraga.
        </p>

    </div>

    <a href="{{ route('jadwal.create') }}"
        class="btn btn-primary rounded-pill px-4">

        <i class="bi bi-plus-circle me-2"></i>

        Tambah Jadwal

    </a>

</div>

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    <i class="bi bi-check-circle-fill me-2"></i>

    {{ session('success') }}

    <button
        type="button"
        class="btn-close"
        data-bs-dismiss="alert">
    </button>

</div>

@endif


<div class="card border-0 shadow-sm mb-4">

    <div class="card-body">

        <form action="{{ route('jadwal.index') }}" method="GET">

            <div class="row g-2">

                <div class="col-md-10">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama event, cabang olahraga, tempat..."
                        value="{{ request('search') }}">

                </div>

                <div class="col-md-2 d-grid">

                    <button class="btn btn-primary">

                        <i class="bi bi-search me-2"></i>

                        Cari

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>


<div class="card border-0 shadow-sm">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th width="60">No</th>

                        <th width="100">Poster</th>

                        <th>Nama Event</th>

                        <th>Cabang</th>

                        <th>Tanggal</th>

                        <th>Tempat</th>

                        <th width="190" class="text-center">

                            Aksi

                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($jadwal as $item)

                <tr>

                    <td>

                        {{ $jadwal->firstItem() + $loop->index }}

                    </td>

                    <td>

                        <img
                            src="{{ asset('storage/'.$item->gambar) }}"
                            width="85"
                            height="60"
                            class="rounded shadow-sm"
                            style="object-fit:cover;">

                    </td>

                    <td>

                        <div class="fw-semibold">

                            {{ $item->nama_event }}

                        </div>

                        <small class="text-muted">

                            PJ :
                            {{ $item->penanggung_jawab }}

                        </small>

                    </td>

                    <td>

                        <span class="badge bg-primary rounded-pill">

                            {{ $item->cabang_olahraga }}

                        </span>

                    </td>

                    <td>

                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}

                    </td>

                    <td>

                        {{ $item->tempat }}

                    </td>

                    <td class="text-center">

                        <a
                            href="{{ route('jadwal.show',$item->id) }}"
                            class="btn btn-success btn-sm"
                            title="Detail">

                            <i class="bi bi-eye"></i>

                        </a>

                        <a
                            href="{{ route('jadwal.edit',$item->id) }}"
                            class="btn btn-warning btn-sm"
                            title="Edit">

                            <i class="bi bi-pencil-square"></i>

                        </a>

                        <form
                            action="{{ route('jadwal.destroy',$item->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus jadwal ini?')">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7">

                        <div class="text-center py-5">

                            <i class="bi bi-calendar-x display-1 text-secondary"></i>

                            <h4 class="mt-3">

                                Belum Ada Jadwal Pertandingan

                            </h4>

                            <p class="text-muted">

                                Silakan tambahkan jadwal pertandingan terlebih dahulu.

                            </p>

                            <a
                                href="{{ route('jadwal.create') }}"
                                class="btn btn-primary rounded-pill">

                                <i class="bi bi-plus-circle me-2"></i>

                                Tambah Jadwal

                            </a>

                        </div>

                    </td>

                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


@if($jadwal->count())

<div class="d-flex justify-content-between align-items-center mt-4 flex-wrap">

    <small class="text-muted mb-2">

        Menampilkan

        <strong>{{ $jadwal->firstItem() }}</strong>

        -

        <strong>{{ $jadwal->lastItem() }}</strong>

        dari

        <strong>{{ $jadwal->total() }}</strong>

        data

    </small>

    {{ $jadwal->links() }}

</div>

@endif

@endsection