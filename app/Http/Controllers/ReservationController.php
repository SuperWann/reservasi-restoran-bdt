<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Table;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('table')->orderBy('tanggal_reservasi', 'desc')->get();
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $tables = Table::where('status', 'tersedia')->get();
        return view('reservations.create', compact('tables'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan'   => 'required|string|max:100',
            'no_telepon'       => 'required|string|max:20',
            'jumlah_tamu'      => 'required|integer|min:1',
            'tanggal_reservasi' => 'required|date',
            'table_id'         => 'required|exists:tables,id',
            'catatan'          => 'nullable|string',
        ]);

        Reservation::create($request->all());

        Table::where('id', $request->table_id)
            ->update(['status' => 'dipesan']);

        return redirect()->route('reservations.index')
            ->with('success', 'Reservasi berhasil dibuat!');
    }

    public function show(Reservation $reservation)
    {
        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $tables = Table::all();
        return view('reservations.edit', compact('reservation', 'tables'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $request->validate([
            'nama_pelanggan'   => 'required|string|max:100',
            'no_telepon'       => 'required|string|max:20',
            'jumlah_tamu'      => 'required|integer|min:1',
            'tanggal_reservasi' => 'required|date',
            'table_id'         => 'required|exists:tables,id',
            'status'           => 'required|in:pending,confirmed,cancelled',
            'catatan'          => 'nullable|string',
        ]);

        $reservation->update($request->all());

        return redirect()->route('reservations.index')
            ->with('success', 'Reservasi berhasil diupdate!');
    }

    public function destroy(Reservation $reservation)
    {
        Table::where('id', $reservation->table_id)
            ->update(['status' => 'tersedia']);

        $reservation->delete();

        return redirect()->route('reservations.index')
            ->with('success', 'Reservasi berhasil dihapus!');
    }
}
