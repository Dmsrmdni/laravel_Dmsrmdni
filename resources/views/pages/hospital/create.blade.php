@extends('layouts.app')

@section('title', 'Tambah Data Rumah Sakit')

@section('content')
<div class="d-flex flex-row justify-content-between align-items-end mb-3">
    <div>
        <p class="fs-3 mb-0 fw-semibold">Tambah Data Rumah Sakit</p>
        <p class="text-secondary">Memberikan informasi lengkap untuk mendukung layanan kesehatan terbaik.</p>
    </div>
</div>
<div class="card shadow p-4">
   <form action="{{ route('hospitals.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Rumah Sakit</label>
            <input type="text" name="name" class="form-control" placeholder="Nama Rumah Sakit" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="address" class="form-control" required placeholder="Alamat Rumah Sakit"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">No. Telp</label>
            <input type="text" name="phone" class="form-control" placeholder="No. Telp" required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
        </div>
        <button type="submit" class="btn btn-dark px-3">Simpan</button>
        <a href="{{ route('hospitals.index') }}" class="btn btn-secondary px-3">Kembali</a>
    </form>
</div>
@endsection
