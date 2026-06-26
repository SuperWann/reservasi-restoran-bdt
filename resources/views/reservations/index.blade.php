@extends('layouts.app')
@section('title', 'Reservasi')
@section('content')

<div class="page-header">
    <div>
        <h1>Reservasi</h1>
        <p>Kelola seluruh reservasi meja restoran</p>
    </div>
    <a href="{{ route('reservations.create') }}" class="btn btn-primary">
        + Buat Reservasi
    </a>
</div>

<div class="stats-row">
    <div class="stat-card">
        <div class="stat-label">Total</div>
        <div class="stat-value">{{ $reservations->count() }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pending</div>
        <div class="stat-value">{{ $reservations->where('status','pending')->count() }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Confirmed</div>
        <div class="stat-value">{{ $reservations->where('status','confirmed')->count() }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Cancelled</div>
        <div class="stat-value">{{ $reservations->where('status','cancelled')->count() }}</div>
    </div>
</div>

<div class="table-wrap">
    @if($reservations->isEmpty())
        <div class="empty-state">
            <div class="icon">🍽️</div>
            <p>Belum ada reservasi. <a href="{{ route('reservations.create') }}" style="color:var(--gold)">Buat yang pertama.</a></p>
        </div>
    @else
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Tamu</th>
                <th>Telepon</th>
                <th>Tamu</th>
                <th>Tanggal</th>
                <th>Meja</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservations as $i => $r)
            <tr>
                <td style="color:var(--muted);font-size:.8rem">{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</td>
                <td style="font-weight:500">{{ $r->nama_pelanggan }}</td>
                <td style="color:var(--muted)">{{ $r->no_telepon }}</td>
                <td style="color:var(--muted)">{{ $r->jumlah_tamu }} orang</td>
                <td style="color:var(--muted);font-size:.85rem">
                    {{ \Carbon\Carbon::parse($r->tanggal_reservasi)->format('d M Y, H:i') }}
                </td>
                <td>
                    <span class="badge badge-info">{{ $r->table->nama }}</span>
                </td>
                <td>
                    @if($r->status === 'confirmed')
                        <span class="badge badge-success">Confirmed</span>
                    @elseif($r->status === 'cancelled')
                        <span class="badge badge-danger">Cancelled</span>
                    @else
                        <span class="badge badge-warning">Pending</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:.4rem;justify-content:flex-end">
                        <a href="{{ route('reservations.show', $r) }}" class="btn btn-ghost btn-sm">Detail</a>
                        <a href="{{ route('reservations.edit', $r) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form action="{{ route('reservations.destroy', $r) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus reservasi ini?')">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

@endsection