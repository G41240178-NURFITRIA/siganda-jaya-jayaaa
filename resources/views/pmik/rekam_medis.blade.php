<x-app-layout>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
body { background: #EEF3F8; }

.dashboard { display: flex; min-height: 100vh; }

/* SIDEBAR */
.sidebar {
    width: 240px;
    background: #F5F8FC;
    padding: 20px;
    box-shadow: 2px 0 10px rgba(0,0,0,0.05);
    flex-shrink: 0;
}
.logo { text-align: center; margin-bottom: 25px; }
.logo img { width: 80px; margin-bottom: 8px; }
.logo h3 { color: #0A3D91; font-size: 16px; }
.logo .role-badge {
    display: inline-block;
    background: #6A1B9A;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
    margin-top: 5px;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.menu a {
    display: flex; align-items: center; gap: 10px;
    padding: 11px 12px; margin: 6px 0;
    border-radius: 10px; text-decoration: none;
    color: #333; font-weight: 500; font-size: 14px;
    transition: 0.2s;
}
.menu a:hover, .menu a.active { background: #F3E5F5; transform: translateX(4px); color: #6A1B9A; }
.menu-label {
    font-size: 10px; font-weight: 700; color: #aaa;
    text-transform: uppercase; letter-spacing: 1px;
    margin: 16px 12px 4px;
}

/* MAIN */
.main { flex: 1; padding: 30px; overflow-x: auto; }

.page-header {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 24px;
}
.page-header h1 { color: #0A3D91; font-size: 22px; }
.page-header p { color: #888; font-size: 13px; margin-top: 3px; }

/* FORM & TABLE CARD */
.card {
    background: #fff; border-radius: 16px; padding: 25px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.07);
    margin-bottom: 20px;
}

.form-group { margin-bottom: 15px; }
.form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #555; }
.form-group input, .form-group select, .form-group textarea {
    width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-size: 13px; outline: none;
}
.form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: #6A1B9A; }

.btn { padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 600; color: #fff; }
.btn-primary { background: #6A1B9A; }
.btn-primary:hover { background: #4a148c; }
.btn-danger { background: #dc3545; }
.btn-danger:hover { background: #c82333; }
.btn-warning { background: #ffc107; color: #000; }
.btn-warning:hover { background: #e0a800; }

table { width: 100%; border-collapse: collapse; margin-top: 15px; }
th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; font-size: 13px; }
th { background: #F8FAFC; color: #555; text-transform: uppercase; font-size: 11px; }
tr:hover { background: #f9f9f9; }

.alert { padding: 15px; background: #d4edda; color: #155724; border-radius: 8px; margin-bottom: 20px; }

/* MODAL */
.modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
.modal-content { background-color: #fefefe; margin: 10% auto; padding: 20px; border-radius: 12px; width: 50%; box-shadow: 0 4px 20px rgba(0,0,0,0.2); }
.close { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
.close:hover { color: black; }
</style>

<div class="dashboard">

    {{-- SIDEBAR --}}
    @include('layouts.sidebar-' . auth()->user()->role)

    {{-- MAIN CONTENT --}}
    <div class="main">
        <div class="page-header">
            <div>
                <h1>📋 Kelola Rekam Medis</h1>
                <p>Tambah, ubah, dan hapus data rekam medis pasien</p>
            </div>
            <button class="btn btn-primary" onclick="openModal('addModal')">+ Tambah Pasien Baru</button>
        </div>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert" style="background: #f8d7da; color: #721c24;">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Tanggal Lahir</th>
                        <th>L/P</th>
                        <th>Keluhan Utama</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $rm)
                        <tr>
                            <td><strong>{{ $rm->no_rm }}</strong></td>
                            <td>{{ $rm->nama_pasien }}</td>
                            <td>{{ \Carbon\Carbon::parse($rm->tanggal_lahir)->format('d M Y') }}</td>
                            <td>{{ $rm->jenis_kelamin }}</td>
                            <td>{{ Str::limit($rm->keluhan_utama, 30) }}</td>
                            <td>
                                <button class="btn btn-warning" onclick="editData({{ $rm }})">✏️ Edit</button>
                                <form action="{{ route('rekam.medis.destroy', $rm->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Hapus data ini?')">🗑️ Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: #aaa;">Belum ada data rekam medis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('addModal')">&times;</span>
        <h2 style="margin-bottom: 20px; color:#0A3D91;">Tambah Rekam Medis</h2>
        <form action="{{ route('rekam.medis.store') }}" method="POST">
            @csrf
            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label>No. RM</label>
                    <input type="text" name="no_rm" required>
                </div>
                <div class="form-group" style="flex: 2;">
                    <label>Nama Pasien</label>
                    <input type="text" name="nama_pasien" required>
                </div>
            </div>
            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" required>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Keluhan Utama</label>
                <textarea name="keluhan_utama" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Riwayat Penyakit (Opsional)</label>
                <textarea name="riwayat_penyakit" rows="2"></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Simpan Data</button>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('editModal')">&times;</span>
        <h2 style="margin-bottom: 20px; color:#0A3D91;">Edit Rekam Medis</h2>
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <input type="hidden" name="id" id="edit_id">
            
            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label>No. RM</label>
                    <input type="text" name="no_rm" id="edit_no_rm" required>
                </div>
                <div class="form-group" style="flex: 2;">
                    <label>Nama Pasien</label>
                    <input type="text" name="nama_pasien" id="edit_nama_pasien" required>
                </div>
            </div>
            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="edit_tanggal_lahir" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="edit_jenis_kelamin" required>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Keluhan Utama</label>
                <textarea name="keluhan_utama" id="edit_keluhan_utama" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Riwayat Penyakit (Opsional)</label>
                <textarea name="riwayat_penyakit" id="edit_riwayat_penyakit" rows="2"></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Perbarui Data</button>
        </form>
    </div>
</div>

<script>
    function openModal(id) { document.getElementById(id).style.display = "block"; }
    function closeModal(id) { document.getElementById(id).style.display = "none"; }
    
    function editData(data) {
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_no_rm').value = data.no_rm;
        document.getElementById('edit_nama_pasien').value = data.nama_pasien;
        document.getElementById('edit_tanggal_lahir').value = data.tanggal_lahir;
        document.getElementById('edit_jenis_kelamin').value = data.jenis_kelamin;
        document.getElementById('edit_keluhan_utama').value = data.keluhan_utama;
        document.getElementById('edit_riwayat_penyakit').value = data.riwayat_penyakit;
        
        // Update form action URL dynamically
        document.getElementById('editForm').action = "/rekam-medis/" + data.id;
        
        openModal('editModal');
    }

    // Close modal if user clicks outside
    window.onclick = function(event) {
        if (event.target.className === "modal") {
            event.target.style.display = "none";
        }
    }
</script>

</x-app-layout>
