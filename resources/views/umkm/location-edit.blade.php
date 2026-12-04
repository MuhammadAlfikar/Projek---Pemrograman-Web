@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Edit Lokasi Toko</h5>
                </div>

                <div class="card-body">
                    <p class="text-muted">
                        Masukkan koordinat lokasi toko
                        {{ $umkm->name }} agar tampil di Peta Interaktif.
                    </p>

                    <form action="{{ route('umkm.location.update') }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="latitude" class="form-label">
                                Latitude
                            </label>
                            <input
                                type="number"
                                step="any"
                                name="latitude"
                                id="latitude"
                                class="form-control"
                                value="{{ old('latitude', $umkm->latitude) }}"
                                required
                            >
                            @error('latitude')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="longitude" class="form-label">
                                Longitude
                            </label>
                            <input
                                type="number"
                                step="any"
                                name="longitude"
                                id="longitude"
                                class="form-control"
                                value="{{ old('longitude', $umkm->longitude) }}"
                                required
                            >
                            @error('longitude')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Simpan Lokasi
                        </button>

                        <a href="{{ route('umkm.dashboard') }}"
                           class="btn btn-secondary">
                            Batal
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
