@extends('layouts.app')
@section('title', 'Detail Reservasi')
@section('content')

<div class="page-header">
    <div>
        <h1>Detail Reservasi</h1>
        <p>ID #{{ str_pad($reservation->id, 4, '0', STR_PAD_LEFT) }}</p>
    </div>
    <div style="display:flex;gap:.75rem">
        <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('reservations.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>
</div>

<div style="background:var(--surface);border:1px solid var(--border);border-radius:12px;overflow:hidden;max-width:640px">
    <table class="detail-table">
        <tr>
            <th>Nama Pelanggan</th>
            <td style="font-weight:500">{{ $reservation->nama_pelanggan }}</td>
        </tr>
        <tr>
            <th>No. Telepon</th>
            <td>{{ $reservation->no_telepon }}</td>
        </tr>
        <tr>
            <th>Jumlah Tamu</th>
            <td>{{ $reservation->jumlah_tamu }} orang</td>
        </tr>
        <tr>
            <th>Tanggal Reservasi</th>
            <td>{{ \Carbon\Carbon::parse($reservation->tanggal_reservasi)->format('d F Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <th>Meja</th>
            <td><span class="badge badge-info">{{ $reservation->table->nama }}</span>
                <span style="color:var(--muted);font-size:.85rem;margin-left:.5rem">Kapasitas {{ $reservation->table->kapasitas }} orang</span>
            </td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                @if($reservation->status === 'confirmed')
                    <span class="badge badge-success">Confirmed</span>
                @elseif($reservation->status === 'cancelled')
                    <span class="badge badge-danger">Cancelled</span>
                @else
                    <span class="badge badge-warning">Pending</span>
                @endif
            </td>
        </tr>
        <tr>
            <th>Catatan</th>
            <td style="color:{{ $reservation->catatan ? 'var(--text)' : 'var(--muted)' }}">
                {{ $reservation->catatan ?? 'Tidak ada catatan' }}
            </td>
        </tr>
        <tr>
            <th>Dibuat</th>
            <td style="color:var(--muted);font-size:.85rem">{{ $reservation->created_at->format('d M Y, H:i') }}</td>
        </tr>
    </table>
</div>

@endsection