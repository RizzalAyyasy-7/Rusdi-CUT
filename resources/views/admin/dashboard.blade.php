<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial; background-color: #f4f4f4; padding: 20px; }
        .navbar { background: black; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; gap: 20px; }
        .navbar-left { display: flex; align-items: center; gap: 15px; }
        .navbar h2 { margin: 0; color: white; white-space: nowrap; }
        .tabs { display: flex; gap: 10px; }
        .tab-btn { background: white; font-weight: bold; color: black; border: none; padding: 10px 16px; border-radius: 4px; cursor: pointer; font-size: 14px; white-space: nowrap; }
        .tab-btn.active, .tab-btn:hover { background: gray; }
        .navbar-right { display: flex; align-items: center; gap: 15px; white-space: nowrap; }
        .logout-btn { background: red; font-weight: bold; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; }
        .logout-btn:hover { background: darkred; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h2 { margin-bottom: 20px; color: #333; }
        .btn-primary { background: black; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; display: inline-block; margin-bottom: 15px; }
        .btn-primary:hover { background: grey; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #333; color: white; }
        tr:hover { background: #f9f9f9; }
        .btn-sm { padding: 5px 10px; margin: 2px; font-size: 12px; text-decoration: none; display: inline-block; border-radius: 3px; cursor: pointer; border: none; }
        .btn-edit { background: black; color: white; }
        .btn-delete { background: red; color: white; }
        .btn-delete:hover { background: darkred; }
        .btn-confirm { background: green; color: white; }
        .btn-detail { background: #17a2b8; color: white; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .status-pending { background: #fff3cd; color: #856404; padding: 5px 10px; border-radius: 4px; }
        .status-confirmed { background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 4px; }
        .status-done { background: #d1ecf1; color: #0c5460; padding: 5px 10px; border-radius: 4px; }
        .status-rejected, .status-cancelled { background: #f8d7da; color: #721c24; padding: 5px 10px; border-radius: 4px; }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
        .alert-ok { background: #d4edda; color: #155724; }
        .alert-err { background: #f8d7da; color: #721c24; }
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 1000; justify-content: center; align-items: center; }
        .modal-overlay.active { display: flex; }
        .modal-content { background: white; padding: 30px; border-radius: 8px; width: 100%; max-width: 400px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); position: relative; max-height: 95vh; overflow-y: auto; }
        .close-btn { position: absolute; top: 15px; right: 15px; cursor: pointer; font-size: 20px; font-weight: bold; color: #999; border: none; background: transparent; }
        .close-btn:hover { color: red; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 5px; color: #333; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        .detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee; font-size: 14px; }
        .detail-label { color: #666; font-weight: bold; }
        .detail-value { color: #000; font-weight: bold; }
        .detail-notes { background: #f9f9f9; padding: 10px; border-radius: 4px; border: 1px solid #ddd; margin-top: 10px; font-size: 13px; color: #555; min-height: 50px; }
        .empty { text-align: center; padding: 20px; color: gray; }
    </style>
</head>
<body>
@php
    $barbers      = $barbers      ?? [];
    $schedules    = $schedules    ?? [];
    $reservations = $reservations ?? [];

    $statusLabel = [
        'pending'   => 'Menunggu',
        'confirmed' => 'Dikonfirmasi',
        'rejected'  => 'Ditolak',
        'done'      => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
@endphp

    <div class="navbar">
        <div class="navbar-left">
            <h2>Admin Dashboard</h2>
            <div class="tabs">
                <button class="tab-btn active" data-tab="pencukur">Kelola Pencukur</button>
                <button class="tab-btn" data-tab="jadwal">Kelola Jadwal</button>
                <button class="tab-btn" data-tab="reservasi">Pantau Reservasi</button>
            </div>
        </div>
        <div class="navbar-right">
            <span style="font-weight: bold;">{{ auth()->user()->username }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    @if (session('pesan_sukses'))
        <div class="alert alert-ok">{{ session('pesan_sukses') }}</div>
    @endif
    @if (session('pesan_error'))
        <div class="alert alert-err">{{ session('pesan_error') }}</div>
    @endif

    <div id="pencukur" class="tab-content active">
        <div class="container">
            <h2>Kelola Pencukur</h2>
            <button onclick="openModal('barberModal')" class="btn-primary">+ Tambah Pencukur Baru</button>

            @if (count($barbers))
                <table>
                    <thead>
                        <tr><th>NO</th><th>NAMA BARBER</th><th>SPESIALISASI</th><th>NO. TELEPON</th><th>STATUS</th><th>AKSI</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($barbers as $b)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $b['name'] }}</td>
                                <td>{{ $b['specialization'] ?? '-' }}</td>
                                <td>{{ $b['phone'] }}</td>
                                <td>{{ $b['status'] ?? '-' }}</td>
                                <td>
                                    <form method="POST" action="#" style="display:inline" onsubmit="return confirm('Yakin hapus?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-sm btn-delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>Belum ada barber.</p>
            @endif
        </div>
    </div>

    <div id="jadwal" class="tab-content">
        <div class="container">
            <h2>Kelola Jadwal Pencukur</h2>
            <button onclick="openModal('tambahJadwalModal')" class="btn-primary">+ Tambah Jadwal Baru</button>

            @if (count($schedules))
                <table>
                    <thead>
                        <tr><th>NO</th><th>PENCUKUR</th><th>TANGGAL</th><th>JAM MULAI</th><th>JAM SELESAI</th><th>STATUS</th><th>AKSI</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($schedules as $s)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $s['barber_name'] }}</td>
                                <td>{{ $s['schedule_date'] }}</td>
                                <td>{{ substr($s['start_time'], 0, 5) }}</td>
                                <td>{{ substr($s['end_time'], 0, 5) }}</td>
                                <td>{{ $s['is_active'] ? 'Aktif' : 'Tidak' }}</td>
                                <td>
                                    <a href="#" class="btn-sm btn-edit" onclick="openJadwalModal({{ json_encode($s) }}); return false;">Edit</a>
                                    <form method="POST" action="#" style="display:inline" onsubmit="return confirm('Yakin hapus?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-sm btn-delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>Belum ada jadwal yang dikelola.</p>
            @endif
        </div>
    </div>

    <div id="reservasi" class="tab-content">
        <div class="container">
            <h2>Log Reservasi Pelanggan (Admin)</h2>

            <table>
                <thead>
                    <tr><th>NO</th><th>ID BOOKING</th><th>NAMA USER</th><th>BARBER</th><th>TANGGAL</th><th>JAM</th><th>STATUS RESERVASI</th><th>AKSI</th></tr>
                </thead>
                <tbody>
                    @forelse ($reservations as $res)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>#RSV-{{ str_pad($res['id'], 3, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $res['username'] }}</td>
                            <td>{{ $res['barber_name'] }}</td>
                            <td>{{ $res['reservation_date'] }}</td>
                            <td>{{ substr($res['time_slot'], 0, 5) }}</td>
                            <td><span class="status-{{ $res['status'] }}">{{ $statusLabel[$res['status']] ?? $res['status'] }}</span></td>
                            <td style="display:flex; gap:5px;">
                                @if ($res['status'] === 'pending')
                                    <form method="POST" action="#" style="margin:0">
                                        @csrf
                                        <input type="hidden" name="action" value="confirm">
                                        <button type="submit" class="btn-sm btn-confirm">Konfirmasi</button>
                                    </form>
                                @endif

                                <a href="#" class="btn-sm btn-detail" onclick="openDetailModal({{ json_encode($res) }}); return false;">Detail</a>

                                <form method="POST" action="#" style="margin:0" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?');">
                                    @csrf
                                    <input type="hidden" name="action" value="cancel">
                                    <button type="submit" class="btn-sm btn-delete" @disabled(in_array($res['status'], ['cancelled', 'rejected'])) style="{{ in_array($res['status'], ['cancelled', 'rejected']) ? 'opacity:.5;cursor:not-allowed;' : '' }}">Batalkan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="empty">Belum ada reservasi.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <p style="margin-top:15px; text-align:right; font-size:12px; color:#999;">
                Menampilkan {{ count($reservations) }} transaksi reservasi
            </p>
        </div>
    </div>

    <div id="barberModal" class="modal-overlay">
        <div class="modal-content">
            <button class="close-btn" onclick="closeModal('barberModal')">×</button>
            <h2>Tambah Barber Baru</h2>
            <form method="POST" action="#">
                @csrf
                <div class="form-group"><label>Nama Barber</label><input type="text" name="name" required placeholder="Masukkan nama barber"></div>
                <div class="form-group"><label>Spesialisasi</label><input type="text" name="specialization" placeholder="Contoh: Classic Cut & Fade"></div>
                <div class="form-group"><label>No. Telepon</label><input type="text" name="phone" required placeholder="Contoh: 0812-1111-2222"></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" placeholder="Contoh: barber@example.com"></div>
                <button type="submit" class="btn-primary" style="width:100%; margin-bottom:0;">Simpan Barber</button>
            </form>
        </div>
    </div>

    <div id="tambahJadwalModal" class="modal-overlay">
        <div class="modal-content">
            <button class="close-btn" onclick="closeModal('tambahJadwalModal')">×</button>
            <h2>Tambah Jadwal Baru</h2>
            <form method="POST" action="#">
                @csrf
                <div class="form-group">
                    <label>Pilih Barber</label>
                    <select name="barber_id" required>
                        <option value="">-- Pilih Barber --</option>
                        @foreach ($barbers as $b)
                            <option value="{{ $b['id'] }}">{{ $b['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group"><label>Tanggal Jadwal</label><input type="date" name="schedule_date" required></div>
                <div class="form-group">
                    <label>Jam Mulai</label>
                    <select name="start_time" required>
                        @for ($h = 9; $h < 21; $h++)<option value="{{ sprintf('%02d:00', $h) }}">{{ sprintf('%02d:00', $h) }}</option>@endfor
                    </select>
                </div>
                <div class="form-group">
                    <label>Jam Selesai</label>
                    <select name="end_time" required>
                        @for ($h = 10; $h <= 21; $h++)<option value="{{ sprintf('%02d:00', $h) }}">{{ sprintf('%02d:00', $h) }}</option>@endfor
                    </select>
                </div>
                <button type="submit" class="btn-primary" style="width:100%; margin-bottom:0;">Simpan Jadwal</button>
            </form>
        </div>
    </div>

    <div id="jadwalModal" class="modal-overlay">
        <div class="modal-content">
            <button class="close-btn" onclick="closeModal('jadwalModal')">×</button>
            <h2 style="margin-bottom:5px;">Edit Jadwal</h2>
            <p id="jadwal-info" style="font-size:12px; color:#666; margin-bottom:20px;"></p>
            <form method="POST" action="#" id="jadwal-form">
                @csrf @method('PUT')
                <div class="form-group">
                    <label>Jam Mulai</label>
                    <select name="start_time" id="jadwal-start" required>
                        @for ($h = 9; $h < 21; $h++)<option value="{{ sprintf('%02d:00', $h) }}">{{ sprintf('%02d:00', $h) }}</option>@endfor
                    </select>
                </div>
                <div class="form-group">
                    <label>Jam Selesai</label>
                    <select name="end_time" id="jadwal-end" required>
                        @for ($h = 10; $h <= 21; $h++)<option value="{{ sprintf('%02d:00', $h) }}">{{ sprintf('%02d:00', $h) }}</option>@endfor
                    </select>
                </div>
                <button type="submit" class="btn-primary" style="width:100%; margin-bottom:0;">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <div id="detailModal" class="modal-overlay">
        <div class="modal-content">
            <button class="close-btn" onclick="closeModal('detailModal')">×</button>
            <h2>Detail Lengkap Reservasi</h2>
            <div class="detail-row"><span class="detail-label">ID Booking:</span><span class="detail-value" id="det-id"></span></div>
            <div class="detail-row"><span class="detail-label">Nama User:</span><span class="detail-value" id="det-user"></span></div>
            <div class="detail-row"><span class="detail-label">Pencukur (Barber):</span><span class="detail-value" id="det-barber"></span></div>
            <div class="detail-row"><span class="detail-label">Tanggal Kunjungan:</span><span class="detail-value" id="det-date"></span></div>
            <div class="detail-row"><span class="detail-label">Jam / Slot Waktu:</span><span class="detail-value" id="det-time"></span></div>
            <div class="detail-row"><span class="detail-label">Status Reservasi:</span><span class="detail-value" id="det-status" style="text-transform:uppercase;"></span></div>
            <div style="margin-top:15px;">
                <span class="detail-label">Catatan Pelanggan:</span>
                <div class="detail-notes" id="det-notes"></div>
            </div>
            <button onclick="closeModal('detailModal')" class="btn-primary" style="width:100%; margin-top:20px; margin-bottom:0;">Tutup Jendela</button>
        </div>
    </div>

    <script>
        const STATUS_LABEL = @json($statusLabel);

        function switchTab(name) {
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(name).classList.add('active');
            document.querySelector('.tab-btn[data-tab="' + name + '"]').classList.add('active');
            history.replaceState(null, '', '#' + name);
        }
        document.querySelectorAll('.tab-btn').forEach(b => b.addEventListener('click', () => switchTab(b.dataset.tab)));
        const startTab = location.hash.replace('#', '');
        if (document.getElementById(startTab)) switchTab(startTab);

        function openModal(id)  { document.getElementById(id).classList.add('active'); }
        function closeModal(id) { document.getElementById(id).classList.remove('active'); }

        function openJadwalModal(s) {
            document.getElementById('jadwal-info').textContent = s.barber_name + ' - ' + s.schedule_date;
            document.getElementById('jadwal-start').value = s.start_time.slice(0, 5);
            document.getElementById('jadwal-end').value = s.end_time.slice(0, 5);
            openModal('jadwalModal');
        }

        function openDetailModal(r) {
            document.getElementById('det-id').textContent = '#RSV-' + String(r.id).padStart(3, '0');
            document.getElementById('det-user').textContent = r.username;
            document.getElementById('det-barber').textContent = r.barber_name;
            document.getElementById('det-date').textContent = r.reservation_date;
            document.getElementById('det-time').textContent = r.time_slot.substring(0, 5) + ' WIB';
            document.getElementById('det-status').textContent = STATUS_LABEL[r.status] || r.status;
            document.getElementById('det-notes').textContent = (r.notes && r.notes.trim() !== '') ? r.notes : 'Tidak ada catatan tambahan.';
            openModal('detailModal');
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') document.querySelectorAll('.modal-overlay.active').forEach(m => m.classList.remove('active'));
        });
    </script>
</body>
</html>
