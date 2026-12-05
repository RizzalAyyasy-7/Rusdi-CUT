<?php

namespace App\Http\Controllers;

use App\Http\Requests\barberRequest;
use App\Models\Barber;
use Illuminate\Http\Request;

class BarberController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'barbers' => Barber::orderBy('id')->get(),
        ]);
    }

    public function store(barberRequest $request)
    {
        Barber::create($request->validated());

        return redirect()->route('admin.dashboard')->with('pesan_sukses', 'Barber berhasil ditambahkan!');
    }
    public function update(barberRequest $request, Barber $barber)
    {
        $barber->update($request->validated());

        return redirect()->route('admin.dashboard')->with('pesan_sukses', 'Barber berhasil diperbarui!');
    }
    public function destroy(Barber $barber)
    {
        $barber->delete();

        return redirect()->route('admin.dashboard')->with('pesan_sukses', 'Barber berhasil dihapus!');
    }
}
