@extends('layouts.app')
@section('title', 'Buat Reservasi')
@section('content')

<div class="page-header">
    <div>
        <h1>Buat Reservasi</h1>
        <p>Isi detail pemesanan meja baru</p>
    </div>
    <a href="{{ route('reservations.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="form-card">
    <form action="{{ route('reservations.store') }}" method="POST">
        @csrf

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.2rem">
            <div class="form-group">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control"
                    placeholder="cth. Budi Santoso"
                    value="{{ old('nama_pelanggan') }}" required>
                @error('nama_pelanggan')<p style="color:#e57368;font-size:.8rem;margin-top:.3rem">{{ $message }}</p>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control"
                    placeholder="cth. 08123456789"
                    value="{{ old('no_telepon') }}" required>
                @error('no_telepon')<p style="color:#e57368;font-size:.8rem;margin-top:.3rem">{{ $message }}</p>@enderror
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.2rem">
            <div class="form-group">
                <label class="form-label">Jumlah Tamu</label>
                <input type="number" name="jumlah_tamu" class="form-control"
                    placeholder="cth. 4" min="1"
                    value="{{ old('jumlah_tamu') }}" required>
                @error('jumlah_tamu')<p style="color:#e57368;font-size:.8rem;margin-top:.3rem">{{ $message }}</p>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal & Waktu</label>
                <input type="datetime-local" name="tanggal_reservasi" class="form-control"
                    value="{{ old('tanggal_reservasi') }}" required>
                @error('tanggal_reservasi')<p style="color:#e57368;font-size:.8rem;margin-top:.3rem">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Pilih Meja</label>
            <select name="table_id" class="form-control" required>
                <option value="" disabled selected>— Pilih meja tersedia —</option>
                @foreach($tables as $table)
                    <option value="{{ $table->id }}" {{ old('table_id') == $table->id ? 'selected' : '' }}>
                        {{ $table->nama }} — Kapasitas {{ $table->kapasitas }} orang
                    </option>
                @endforeach
            </select>
            @error('table_id')<p style="color:#e57368;font-size:.8rem;margin-top:.3rem">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
            <label class="form-label">Catatan <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--muted)">(opsional)</span></label>
            <textarea name="catatan" class="form-control" rows="3"
                placeholder="Permintaan khusus, alergi makanan, dll.">{{ old('catatan') }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Reservasi</button>
            <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection