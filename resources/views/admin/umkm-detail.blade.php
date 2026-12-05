@extends('layouts.admin')

@section('title', 'Detail UMKM')

@section('admin_content')
<div class="page-header-box">
    <h2 class="page-header-title">Detail UMKM</h2>
    <a href="{{ route('admin.umkms') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="admin-table-card">
    <h4 class="mb-4">{{ $umkm->name }}</h4>

    <table class="table">
        <tr>
            <th width="200">Nama UMKM</th>
            <td>{{ $umkm->name }}</td>
        </tr>
        <tr>
            <th>Pemilik</th>
            <td>{{ $umkm->user->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Email Pemilik</th>
            <td>{{ $umkm->user->email ?? '-' }}</td>
        </tr>
        <tr>
            <th>Telepon</th>
            <td>{{ $umkm->phone ?? '-' }}</td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>{{ $umkm->address ?? '-' }}</td>
        </tr>
        <tr>
            <th>Deskripsi</th>
            <td>{{ $umkm->description ?? '-' }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>{{ ucfirst($umkm->status) }}</td>
        </tr>
    </table>
</div>
@endsection
