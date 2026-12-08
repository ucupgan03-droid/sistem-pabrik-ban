@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-plus-circle text-primary me-2"></i> Tambah Data Ban Baru</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('bans.store') }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kode Ban <span class="text-danger">*</span></label>
                            <input type="text" name="kode_ban" class="form-control @error('kode_ban') is-invalid @enderror" value="{{ old('kode_ban') }}" placeholder="Contoh: BN-001" required>
                            @error('kode_ban') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Merek <span class="text-danger">*</span></label>
                            <input type="text" name="merek" class="form-control @error('merek') is-invalid @enderror" value="{{ old('merek') }}" placeholder="Contoh: IRC" required>
                            @error('merek') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tipe Ban <span class="text-danger">*</span></label>
                            <input type="text" name="tipe_ban" class="form-control @error('tipe_ban') is-invalid @enderror" value="{{ old('tipe_ban') }}" placeholder="Contoh: Tubeless" required>
                            @error('tipe_ban') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Ukuran <span class="text-danger">*</span></label>
                            <input type="text" name="ukuran" class="form-control @error('ukuran') is-invalid @enderror" value="{{ old('ukuran') }}" placeholder="Contoh: 80/90-14" required>
                            @error('ukuran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok') }}" placeholder="0" required>
                            @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga') }}" placeholder="150000" required>
                            @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('bans.index') }}" class="btn btn-light me-2">Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection