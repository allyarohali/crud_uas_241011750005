@extends('layouts.admin')

@section('title', 'Tambah Jadwal')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-1">
            Tambah Jadwal Pertandingan
        </h3>

        <p class="text-muted mb-0">
            Lengkapi data pertandingan olahraga yang akan ditampilkan pada website.
        </p>

    </div>

    <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary rounded-pill">

        <i class="bi bi-arrow-left me-2"></i>

        Kembali

    </a>

</div>

@if ($errors->any())

<div class="alert alert-danger">

    <strong>Terjadi kesalahan!</strong>

    <ul class="mb-0 mt-2">

        @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<div class="card shadow-sm border-0">

    <div class="card-body p-4">

        <form action="{{ route('jadwal.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="mb-3">

                <label class="form-label fw-semibold">

                    Nama Event

                </label>

                <input
                    type="text"
                    name="nama_event"
                    class="form-control"
                    value="{{ old('nama_event') }}"
                    placeholder="Contoh : Liga Basket Mahasiswa">

            </div>

            <div class="mb-3">

                <label class="form-label fw-semibold">

                    Cabang Olahraga

                </label>

                <select
                    name="cabang_olahraga"
                    class="form-select">

                    <option value="">-- Pilih Cabang Olahraga --</option>

                    <option value="Futsal" {{ old('cabang_olahraga')=='Futsal'?'selected':'' }}>Futsal</option>

                    <option value="Basket" {{ old('cabang_olahraga')=='Basket'?'selected':'' }}>Basket</option>

                    <option value="Badminton" {{ old('cabang_olahraga')=='Badminton'?'selected':'' }}>Badminton</option>

                    <option value="Voli" {{ old('cabang_olahraga')=='Voli'?'selected':'' }}>Voli</option>

                    <option value="Sepak Bola" {{ old('cabang_olahraga')=='Sepak Bola'?'selected':'' }}>Sepak Bola</option>

                    <option value="Renang" {{ old('cabang_olahraga')=='Renang'?'selected':'' }}>Renang</option>

                    <option value="Tenis" {{ old('cabang_olahraga')=='Tenis'?'selected':'' }}>Tenis</option>

                </select>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        Tanggal Pertandingan

                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="{{ old('tanggal') }}">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        Tempat

                    </label>

                    <input
                        type="text"
                        name="tempat"
                        class="form-control"
                        value="{{ old('tempat') }}"
                        placeholder="Masukkan lokasi pertandingan">

                </div>

            </div>

            <div class="mb-3">

                <label class="form-label fw-semibold">

                    Penanggung Jawab

                </label>

                <input
                    type="text"
                    name="penanggung_jawab"
                    class="form-control"
                    value="{{ old('penanggung_jawab') }}"
                    placeholder="Nama penanggung jawab">

            </div>

            <div class="mb-3">

                <label class="form-label fw-semibold">

                    Deskripsi

                </label>

                <textarea
                    name="deskripsi"
                    rows="5"
                    class="form-control"
                    placeholder="Masukkan deskripsi pertandingan">{{ old('deskripsi') }}</textarea>

            </div>

            <div class="mb-4">

                <label class="form-label fw-semibold">

                    Upload Poster Pertandingan

                </label>

                <input
                    type="file"
                    name="gambar"
                    class="form-control">

                <small class="text-muted">

                    Format JPG, JPEG, PNG, and Etc.

                </small>

            </div>

            <div class="d-flex gap-2">

                <button
                    type="submit"
                    class="btn btn-primary rounded-pill px-4">

                    <i class="bi bi-check-circle me-2"></i>

                    Simpan Data

                </button>

                <a
                    href="{{ route('jadwal.index') }}"
                    class="btn btn-outline-secondary rounded-pill px-4">

                    Batal

                </a>

            </div>

        </form>

    </div>

</div>

@endsection