@extends('layouts.app')
@section('content')
<h2>Daftar Menu</h2>
<div class="row">
    @foreach($menus as $menu)
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $menu->nama }}</h5>
                <p class="card-text">{{ $menu->deskripsi }}</p>
                <span class="badge bg-info">{{ $menu->kategori }}</span>
                <p class="mt-2"><strong>Rp {{ number_format($menu->harga, 0, ',', '.') }}</strong></p>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection