<?php

namespace App\Http\Controllers;

use App\Models\BarberSchedule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BarberScheduleController extends Controller
{
    public function index()
    {
        return $this->kembali();
    }

    public function store(Request $request)
    {
        BarberSchedule::create($this->validated($request));

        return $this->kembali('Jadwal berhasil disimpan.');
    }

    public function update(Request $request, BarberSchedule $schedule)
    {
        $schedule->update($this->validated($request, $schedule));

        return $this->kembali('Jadwal berhasil diperbarui.');
    }

    public function destroy(BarberSchedule $schedule)
    {
        $schedule->delete();

        return $this->kembali('Jadwal berhasil dihapus.');
    }

    private function kembali(?string $pesan = null)
    {
        $redirect = redirect()->to(route('admin.dashboard') . '#jadwal');

        return $pesan ? $redirect->with('pesan_jadwal', $pesan) : $redirect;
    }

    private function validated(Request $request, ?BarberSchedule $schedule = null): array
    {
        $data = $request->validateWithBag('jadwal', [
            'barber_id' => ['required', 'exists:barbers,id'],
            'schedule_date' => [
                'required', 'date',
                Rule::unique('barber_schedules', 'schedule_date')
                    ->where('barber_id', $request->barber_id)
                    ->ignore($schedule?->id),
            ],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time'   => ['required', 'date_format:H:i', 'after:start_time'],

        ], [
            'schedule_date.unique' => 'Barber ini sudah punya jadwal di tanggal tersebut.',
            'end_time.after'       => 'Jam selesai harus setelah jam mulai.',
        ]);
        [$sh, $sm] = array_map('intval', explode(':', $data['start_time']));
        [$eh, $em] = array_map('intval', explode(':', $data['end_time']));

        $data['slot_quota'] = intdiv(($eh * 60 + $em) - ($sh * 60 + $sm), 60);

        if ($data['slot_quota'] < 1) {
            throw ValidationException::withMessages(['end_time' => 'Durasi jadwal minimal 1 jam.',])->errorBag('jadwal');
}
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
