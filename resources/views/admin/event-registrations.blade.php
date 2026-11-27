@extends('layouts.app')

@section('title', 'Peserta Event')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Peserta Event</h3>
            <p class="text-muted mb-0">Daftar seluruh peserta yang mendaftar event budaya.</p>
        </div>
        <a href="{{ route('admin.events') }}" class="btn btn-secondary">
            Kembali ke Kelola Event
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Peserta</th>
                            <th>Event</th>
                            <th>Nomor HP</th>
                            <th>Catatan</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $registration)
                            <tr>
                                <td>{{ $registrations->firstItem() + $loop->index }}</td>
                                <td>{{ $registration->name }}</td>
                                <td>{{ $registration->event->name ?? '-' }}</td>
                                <td>{{ $registration->phone }}</td>
                                <td>{{ $registration->notes ?? '-' }}</td>
                                <td>
                                    <form action="{{ route('admin.event-registrations.update', $registration->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('PUT')

                                        <select name="status" class="form-select form-select-sm mb-2">
                                            <option value="pending" {{ $registration->status == 'pending' ? 'selected' : '' }}>
                                                Pending
                                            </option>
                                            <option value="approved" {{ $registration->status == 'approved' ? 'selected' : '' }}>
                                                Approved
                                            </option>
                                            <option value="rejected" {{ $registration->status == 'rejected' ? 'selected' : '' }}>
                                                Rejected
                                            </option>
                                        </select>

                                        <button type="submit" class="btn btn-sm btn-primary">
                                            Simpan Status
                                        </button>
                                    </form>
                                </td>
                                <td>{{ $registration->created_at->format('d-m-Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada peserta yang mendaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $registrations->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
