@extends('layouts.admin')

@section('title','Edit Jadwal')

@section('content')

<h3 class="fw-bold mb-4">

    Edit Jadwal Pertandingan

</h3>

<div class="card shadow-sm border-0">

<div class="card-body">

<form
action="{{ route('jadwal.update',$jadwal->id) }}"
method="POST"
enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="mb-3">

<label>Nama Event</label>

<input
type="text"
name="nama_event"
class="form-control"
value="{{ old('nama_event',$jadwal->nama_event) }}">

</div>

<div class="mb-3">

<label>Cabang Olahraga</label>

<select
name="cabang_olahraga"
class="form-select">

@php

$cabang = [

'Futsal',

'Basket',

'Badminton',

'Voli',

'Sepak Bola',

'Renang',

'Tenis'

];

@endphp

@foreach($cabang as $item)

<option
value="{{ $item }}"
{{ $jadwal->cabang_olahraga==$item?'selected':'' }}>

{{ $item }}

</option>

@endforeach

</select>

</div>

<div class="row">

<div class="col-md-6">

<div class="mb-3">

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
value="{{ $jadwal->tanggal }}">

</div>

</div>

<div class="col-md-6">

<div class="mb-3">

<label>Tempat</label>

<input
type="text"
name="tempat"
class="form-control"
value="{{ $jadwal->tempat }}">

</div>

</div>

</div>

<div class="mb-3">

<label>Penanggung Jawab</label>

<input
type="text"
name="penanggung_jawab"
class="form-control"
value="{{ $jadwal->penanggung_jawab }}">

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
rows="5"
class="form-control">{{ $jadwal->deskripsi }}</textarea>

</div>

<div class="mb-3">

<label>Poster Saat Ini</label>

<br>

<img
src="{{ asset('storage/'.$jadwal->gambar) }}"
width="180"
class="rounded shadow">

</div>

<div class="mb-4">

<label>Ganti Poster</label>

<input
type="file"
name="gambar"
class="form-control">

</div>

<button
class="btn btn-primary rounded-pill">

<i class="bi bi-check-circle me-2"></i>

Update

</button>

<a
href="{{ route('jadwal.index') }}"
class="btn btn-secondary rounded-pill">

Batal

</a>

</form>

</div>

</div>

@endsection