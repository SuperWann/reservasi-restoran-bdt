@extends('layouts.app')
@section('title', 'Edit Reservasi')
@section('content')

<div class="page-header">
    <div>
        <h1>Edit Reservasi</h1>
        <p>{{ $reservation->nama_pelanggan }} — ID #{{ str_pad($reservation->id, 4, '0', STR_PAD_LEFT) }}</p>
    </div>
    <a href="{{ route('reservations.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="form-card">
    <form action="{{ route('reservations.update', $reservation) }}" method="POST">
        @csrf @method('PUT')

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.2rem">
            <div class="form-group">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control"
                    value="{{ old('nama_pelanggan', $reservation->nama_pelanggan) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control"
                    value="{{ old('no_telepon', $reservation->no_telepon) }}" required>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.2rem">
            <div class="form-group">
                <label class="form-label">Jumlah Tamu</label>
                <input type="number" name="jumlah_tamu" class="form-control" min="1"
                    value="{{ old('jumlah_tamu', $reservation->jumlah_tamu) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal & Waktu</label>
                <input type="datetime-local" name="tanggal_reservasi" class="form-control"
                    value="{{ old('tanggal_reservasi', \Carbon\Carbon::parse($reservation->tanggal_reservasi)->format('Y-m-d\TH:i')) }}" required>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.2rem">
            <div class="form-group">
                <label class="form-label">Meja</label>
                <select name="table_id" class="form-control" required>
                    @foreach($tables as $table)
                        <option value="{{ $table->id }}"
                            {{ old('table_id', $reservation->table_id) == $table->id ? 'selected' : '' }}>
                            {{ $table->nama }} — Kapasitas {{ $table->kapasitas }} orang
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="pending"   {{ old('status', $reservation->status) === 'pending'    ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ old('status', $reservation->status) === 'confirmed'  ? 'selected' : '' }}>Confirmed</option>
                    <option value="cancelled" {{ old('status', $reservation->status) === 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Catatan <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--muted)">(opsional)</span></label>
            <textarea name="catatan" class="form-control" rows="3">{{ old('catatan', $reservation->catatan) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection