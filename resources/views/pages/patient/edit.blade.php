@extends('layouts.app')

@section('title', 'Edit Data Pasien')

@section('content')
    <div class="d-flex flex-row justify-content-between align-items-end mb-3">
        <div>
            <p class="fs-3 mb-0 fw-semibold">Edit Data Pasien</p>
            <p class="text-secondary">Memberikan informasi lengkap untuk mendukung layanan kesehatan terbaik.</p>
        </div>
    </div>
    <div class="card shadow p-4">
        <form action="{{ route('patients.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Pasien</label>
                <input type="text" name="name" class="form-control" placeholder="Nama Pasien" required value="{{ $patient->name }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" required placeholder="Alamat Pasien">{{ $patient->address }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telp</label>
                <input type="text" name="phone" class="form-control" placeholder="No. Telp" required
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="{{ $patient->phone }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Rumah Sakit</label>
                <select name="hospital_id" class="form-control" required>
                    <option value="">Pilih Rumah Sakit</option>
                    @foreach ($hospitals as $id => $name)
                        <option value="{{ $id }}" {{ $patient->hospital_id == $id ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
                @error('hospital_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-dark px-3">Simpan</button>
            <a href="{{ route('patients.index') }}" class="btn btn-secondary px-3">Kembali</a>
        </form>
    </div>
@endsection
