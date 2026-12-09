<?php

namespace App\Http\Controllers;

use App\Http\Requests\barberRequest;
use App\Models\Barber;
use App\Models\BarberSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BarberController extends Controller
{
    public function index()
    {
        $hariIni = Carbon::now('Asia/Jakarta')->toDateString();

        return view('admin.dashboard', [
            'barbers' => Barber::with(['schedules' => fn ($q) => $q->whereDate('schedule_date', $hariIni)])
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function store(barberRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('photo')) {
            $data['photo'] = $this->simpanUpload($request->file('photo'), 'barbers');
        } else {
            unset($data['photo']);
        }

        Barber::create($data);

        return redirect()->route('admin.dashboard')->with('pesan_sukses', 'Barber berhasil ditambahkan!');
    }

    public function update(barberRequest $request, Barber $barber)
    {
        $data = $request->validated();
        if ($request->hasFile('photo')) {
            $this->hapusUpload($barber->photo);
            $data['photo'] = $this->simpanUpload($request->file('photo'), 'barbers');
        } else {
            unset($data['photo']);
        }

        $barber->update($data);

        return redirect()->route('admin.dashboard')->with('pesan_sukses', 'Barber berhasil diperbarui!');
    }

    public function toggleShift(Request $request, Barber $barber)
    {
        $hariIni = Carbon::now('Asia/Jakarta')->toDateString();

        $schedule = BarberSchedule::where('barber_id', $barber->id)
            ->whereDate('schedule_date', $hariIni)
            ->first();

        if ($schedule) {
            $next = ! $schedule->is_active;
            $schedule->update(['is_active' => $next]);
        } else {
            $next = true;
            BarberSchedule::create([
                'barber_id' => $barber->id,
                'schedule_date' => $hariIni,
                'start_time' => '09:00',
                'end_time' => '21:00',
                'slot_quota' => 12,
                'is_active' => true,
            ]);
        }

        if ($next && $barber->status !== 'active') {
            $barber->update(['status' => 'active']);
        }

        $pesan = $barber->name . ' sekarang ' . ($next ? 'ON shift' : 'OFF shift') . ' untuk hari ini.';

        if ($request->input('from') === 'jadwal') {
            return redirect()->to(route('admin.dashboard') . '#jadwal')->with('pesan_jadwal', $pesan);
        }

        return redirect()->to(route('admin.dashboard') . '#barber')->with('pesan_sukses', $pesan);
    }

    public function destroy(Barber $barber)
    {
        $this->hapusUpload($barber->photo);
        $barber->delete();

        return redirect()->route('admin.dashboard')->with('pesan_sukses', 'Barber berhasil dihapus!');
    }
}
