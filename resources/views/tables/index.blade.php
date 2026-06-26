@extends('layouts.app')
@section('content')
<h2>Daftar Meja</h2>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr><th>No</th><th>Nama</th><th>Kapasitas</th><th>Status</th></tr>
    </thead>
    <tbody>
        @foreach($tables as $i => $table)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $table->nama }}</td>
            <td>{{ $table->kapasitas }} orang</td>
            <td>
                <span class="badge bg-{{ $table->status=='tersedia'?'success':($table->status=='dipesan'?'warning':'danger') }}">
                    {{ $table->status }}
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection