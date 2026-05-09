<x-app-layout>
<style>
/* CSS Reset and layout */
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
body { background: #EEF3F8; }
.dashboard { display: flex; min-height: 100vh; }
.main { flex: 1; padding: 30px; overflow-x: auto; }

/* ... header styles ... */
.page-header {
    display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;
    background: #fff; padding: 20px 25px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03);
}

.stats-container { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 24px; }
.stat-box { background: #fff; padding: 20px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border-left: 5px solid #3b82f6; display: flex; align-items: center; gap: 15px; }
.stat-box.red { border-left-color: #ef4444; }
.stat-box.yellow { border-left-color: #f59e0b; }
.stat-box.green { border-left-color: #10b981; }

.stat-icon { font-size: 24px; width: 50px; height: 50px; border-radius: 12px; display: flex; justify-content: center; align-items: center; }
.stat-box .stat-icon { background: #eff6ff; color: #3b82f6; }
.stat-box.red .stat-icon { background: #fef2f2; color: #ef4444; }
.stat-box.yellow .stat-icon { background: #fffbeb; color: #f59e0b; }
.stat-box.green .stat-icon { background: #ecfdf5; color: #10b981; }

.table-card { background: #fff; border-radius: 16px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
.table-card h2 { font-size: 18px; color: #1e293b; margin-bottom: 20px; font-weight: 700; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
th { background: #f8fafc; color: #64748b; font-weight: 600; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; }
tr:hover { background: #f8fafc; }
.badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; }
.badge-active { background: #dbeafe; color: #1d4ed8; }
</style>

<div class="dashboard">
    @include('layouts.sidebar-perawat')
    <div class="main">
        <div class="page-header">
            <div>
                <h1 style="color: #0A3D91; font-size: 24px; font-weight: 800;">📡 Monitoring Pasien</h1>
                <p style="color: #64748b; font-size: 14px; margin-top: 5px;">Statistik pasien hari ini & daftar pantauan pasien perawat.</p>
            </div>
        </div>

        <div class="stats-container">
            <div class="stat-box">
                <div class="stat-icon">👥</div>
                <div><h3 style="font-size:24px; font-weight:800; color:#1e293b;">{{ count($rekamMedis ?? []) }}</h3><p style="font-size:12px; color:#64748b; font-weight:600;">Total Pasien Dipantau</p></div>
            </div>
            <div class="stat-box red">
                <div class="stat-icon">🚨</div>
                <div><h3 style="font-size:24px; font-weight:800; color:#1e293b;">2</h3><p style="font-size:12px; color:#64748b; font-weight:600;">Triage Merah</p></div>
            </div>
            <div class="stat-box yellow">
                <div class="stat-icon">⚠️</div>
                <div><h3 style="font-size:24px; font-weight:800; color:#1e293b;">5</h3><p style="font-size:12px; color:#64748b; font-weight:600;">Triage Kuning</p></div>
            </div>
            <div class="stat-box green">
                <div class="stat-icon">✅</div>
                <div><h3 style="font-size:24px; font-weight:800; color:#1e293b;">{{ max(0, count($rekamMedis ?? []) - 7) }}</h3><p style="font-size:12px; color:#64748b; font-weight:600;">Triage Hijau</p></div>
            </div>
        </div>

        <div class="table-card">
            <h2>📋 Daftar Pasien Dalam Pantauan</h2>
            <table>
                <thead>
                    <tr>
                        <th>Waktu Masuk</th>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Keluhan Utama</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekamMedis ?? [] as $rm)
                    <tr>
                        <td style="color:#64748b; font-weight:600;">{{ $rm->created_at->format('H:i') }}</td>
                        <td style="font-weight:700;">{{ $rm->no_rm }}</td>
                        <td>{{ $rm->nama_pasien }}</td>
                        <td>{{ Str::limit($rm->keluhan_utama ?? '-', 40) }}</td>
                        <td><span class="badge badge-active">Sedang Dipantau</span></td>
                        <td><button style="padding:6px 12px; background:#eff6ff; color:#3b82f6; border:none; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer;">Detail</button></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:30px; color:#94a3b8;">Belum ada pasien yang dipantau hari ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</x-app-layout>
