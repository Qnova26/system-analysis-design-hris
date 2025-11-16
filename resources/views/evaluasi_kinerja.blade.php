@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="/css/evaluasi_kinerja.css">
<div class="container-evaluasi">
    <h2>Evaluasi Kinerja Karyawan</h2>
    <div class="statistik-ringkas" id="statistikRingkas">
        <!-- Statistik ringkas diisi JS -->
    </div>
    <div class="toolbar">
        <input type="text" id="searchInput" placeholder="Cari nama/NIP...">
        <select id="filterJabatan">
            <option value="">Semua Jabatan</option>
        </select>
        <select id="filterSP">
            <option value="">Semua Status SP</option>
            <option value="Ya">SP: Ya</option>
            <option value="Tidak">SP: Tidak</option>
        </select>
        <input type="month" id="filterTanggal">
        <button id="exportBtn">Export CSV</button>
        <button id="absensiPageBtn" onclick="window.location.href='/absensi'">Halaman Absensi</button>
        <button id="addBtn">Tambah Data</button>
    </div>
    <div id="notif" class="notif" style="display:none;"></div>
    <table id="evaluasiTable">
        <thead>
            <tr>
                <th>NIP</th>
                <th>Nama Karyawan</th>
                <th>Jabatan</th>
                <th>Status Karyawan</th>
                <th>Penilai</th>
                <th>Nilai Evaluasi</th>
                <th>Catatan Evaluasi</th>
                <th>Tanggal</th>
                <th>Status SP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- Data dummy akan diisi oleh JS -->
        </tbody>
    </table>
    <div id="placeholderKosong" class="placeholder-kosong" style="display:none;">Tidak ada data ditemukan.</div>
</div>

<!-- Modal Tambah Data -->
<div id="modalForm" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Tambah Evaluasi Kinerja</h3>
        <form id="formTambah">
            <label>NIP</label>
            <input type="text" id="nip" required maxlength="10">
            <label>Nama Karyawan</label>
            <input type="text" id="nama" required>
            <label>Jabatan</label>
            <input type="text" id="jabatan" required>
            <label>Status Karyawan</label>
            <select id="statusKaryawan" required>
                <option value="Aktif">Aktif</option>
                <option value="Cuti">Cuti</option>
                <option value="Resign">Resign</option>
                <option value="Diperpanjang">Diperpanjang</option>
            </select>
            <label>Penilai (Manajer HR)</label>
            <input type="text" id="penilai" required>
            <label>Nilai Evaluasi</label>
            <input type="number" id="nilai" min="0" max="100" required>
            <label>Catatan Evaluasi</label>
            <textarea id="catatanEvaluasi" required placeholder="Masukkan catatan evaluasi..."></textarea>
            <label>Tanggal</label>
            <input type="date" id="tanggal" required>
            <button type="submit">Simpan</button>
        </form>
    </div>
</div>

<script>
// Data dummy
let data = [
    {nip: '1001', nama: 'Budi Santoso', jabatan: 'Staff HR', statusKaryawan: 'Aktif', penilai: 'Andi HR', nilai: 85, catatanEvaluasi: 'Kinerja sangat baik, direkomendasikan naik jabatan.', tanggal: '2024-06-01'},
    {nip: '1002', nama: 'Siti Aminah', jabatan: 'Karyawan', statusKaryawan: 'Aktif', penilai: 'Andi HR', nilai: 90, catatanEvaluasi: 'Sangat rajin dan disiplin.', tanggal: '2024-06-02'},
    {nip: '1003', nama: 'Joko Widodo', jabatan: 'Operasional', statusKaryawan: 'Cuti', penilai: 'Andi HR', nilai: 68, catatanEvaluasi: 'Perlu peningkatan komunikasi tim.', tanggal: '2024-06-03'},
    {nip: '1004', nama: 'Dewi Lestari', jabatan: 'Tour Guide', statusKaryawan: 'Aktif', penilai: 'Andi HR', nilai: 72, catatanEvaluasi: 'Perlu meningkatkan kecepatan kerja.', tanggal: '2024-06-04'},
    {nip: '1005', nama: 'Rina Putri', jabatan: 'Tour Guide', statusKaryawan: 'Resign', penilai: 'Andi HR', nilai: 60, catatanEvaluasi: 'Perlu peningkatan signifikan.', tanggal: '2024-06-05'},
    {nip: '1006', nama: 'Agus Salim', jabatan: 'Karyawan', statusKaryawan: 'Diperpanjang', penilai: 'Andi HR', nilai: 95, catatanEvaluasi: 'Kinerja luar biasa, layak menjadi contoh.', tanggal: '2024-06-06'}
];

function getStatusSP(nilai) {
    return nilai < 70 ? 'Ya' : 'Tidak';
}

function getNilaiClass(nilai) {
    if (nilai > 80) return 'nilai-hijau';
    if (nilai >= 70) return 'nilai-kuning';
    return 'nilai-merah';
}

function renderTable() {
    const tbody = document.querySelector('#evaluasiTable tbody');
    tbody.innerHTML = '';
    let filter = document.getElementById('searchInput').value.toLowerCase();
    let jabatan = document.getElementById('filterJabatan').value;
    let sp = document.getElementById('filterSP').value;
    let bulan = document.getElementById('filterTanggal').value;
    let filtered = data.filter(row => {
        let cocok = (row.nama.toLowerCase().includes(filter) || row.nip.includes(filter));
        if (jabatan && row.jabatan !== jabatan) cocok = false;
        if (sp && getStatusSP(row.nilai) !== sp) cocok = false;
        if (bulan && !row.tanggal.startsWith(bulan)) cocok = false;
        return cocok;
    });
    if(filtered.length === 0) {
        document.getElementById('placeholderKosong').style.display = 'block';
    } else {
        document.getElementById('placeholderKosong').style.display = 'none';
    }
    filtered.forEach((row, idx) => {
        tbody.innerHTML += `
            <tr>
                <td>${row.nip}</td>
                <td>${row.nama}</td>
                <td>${row.jabatan}</td>
                <td>${row.statusKaryawan}</td>
                <td>${row.penilai}</td>
                <td class="${getNilaiClass(row.nilai)}">${row.nilai}</td>
                <td>${row.catatanEvaluasi}</td>
                <td>${row.tanggal}</td>
                <td>${getStatusSP(row.nilai)}</td>
                <td>
                    <button onclick="editData(${getDataIndex(row)})" class="edit-btn">Edit</button>
                    <button onclick="hapusData(${getDataIndex(row)})" class="hapus-btn">Hapus</button>
                </td>
            </tr>
        `;
    });
    renderStatistik(filtered);
}

function getDataIndex(row) {
    return data.findIndex(d => d.nip === row.nip && d.tanggal === row.tanggal);
}

function hapusData(idx) {
    if(confirm('Yakin ingin menghapus data ini?')) {
        data.splice(idx, 1);
        showNotif('Data berhasil dihapus', true);
        renderTable();
        updateJabatanFilter();
    }
}

document.getElementById('addBtn').onclick = function() {
    document.getElementById('modalForm').style.display = 'block';
}
document.querySelector('.close').onclick = function() {
    document.getElementById('modalForm').style.display = 'none';
}
document.getElementById('formTambah').onsubmit = function(e) {
    e.preventDefault();
    let nip = document.getElementById('nip').value.trim();
    let nama = document.getElementById('nama').value.trim();
    let jabatan = document.getElementById('jabatan').value.trim();
    let statusKaryawan = document.getElementById('statusKaryawan').value;
    let penilai = document.getElementById('penilai').value.trim();
    let nilai = parseInt(document.getElementById('nilai').value);
    let catatanEvaluasi = document.getElementById('catatanEvaluasi').value.trim();
    let tanggal = document.getElementById('tanggal').value;
    
    if(!nip || !nama || !jabatan || !penilai || isNaN(nilai) || !tanggal || !catatanEvaluasi) {
        showNotif('Semua field wajib diisi', false);
        return;
    }

    const editIndex = this.dataset.editIndex;
    if (editIndex !== undefined) {
        // Edit mode
        if(data[editIndex].nip !== nip || data[editIndex].tanggal !== tanggal) {
            if(data.some((d, i) => i !== parseInt(editIndex) && d.nip === nip && d.tanggal === tanggal)) {
                showNotif('Data dengan NIP dan tanggal ini sudah ada', false);
                return;
            }
        }
        data[editIndex] = {nip, nama, jabatan, statusKaryawan, penilai, nilai, catatanEvaluasi, tanggal};
        showNotif('Data berhasil diperbarui', true);
        delete this.dataset.editIndex;
    } else {
        // Add mode
        if(data.some(d => d.nip === nip && d.tanggal === tanggal)) {
            showNotif('Data dengan NIP dan tanggal ini sudah ada', false);
            return;
        }
        data.push({nip, nama, jabatan, statusKaryawan, penilai, nilai, catatanEvaluasi, tanggal});
        showNotif('Data berhasil ditambahkan', true);
    }
    
    renderTable();
    updateJabatanFilter();
    document.getElementById('modalForm').style.display = 'none';
    this.reset();
}

document.getElementById('searchInput').oninput = renderTable;
document.getElementById('filterJabatan').onchange = renderTable;
document.getElementById('filterSP').onchange = renderTable;
document.getElementById('filterTanggal').onchange = renderTable;

window.onclick = function(event) {
    if (event.target == document.getElementById('modalForm')) {
        document.getElementById('modalForm').style.display = 'none';
    }
}

function updateJabatanFilter() {
    let select = document.getElementById('filterJabatan');
    let jabatans = [...new Set(data.map(d => d.jabatan))];
    let current = select.value;
    select.innerHTML = '<option value="">Semua Jabatan</option>' + jabatans.map(j => `<option value="${j}">${j}</option>`).join('');
    select.value = current;
}

function renderStatistik(filtered) {
    let total = filtered.length;
    let rata2 = total ? (filtered.reduce((a,b) => a + b.nilai, 0) / total).toFixed(2) : 0;
    let sp = filtered.filter(d => getStatusSP(d.nilai) === 'Ya').length;
    let rendah = filtered.filter(d => d.nilai < 70).length;
    document.getElementById('statistikRingkas').innerHTML = `
        <div><b>Total Data:</b> ${total}</div>
        <div><b>Rata-rata Nilai:</b> ${rata2}</div>
        <div><b>Jumlah SP:</b> ${sp}</div>
        <div><b>Nilai < 70:</b> ${rendah}</div>
    `;
}

function showNotif(msg, sukses) {
    let notif = document.getElementById('notif');
    notif.innerText = msg;
    notif.style.display = 'block';
    notif.className = 'notif ' + (sukses ? 'notif-sukses' : 'notif-gagal');
    setTimeout(() => notif.style.display = 'none', 2000);
}

document.getElementById('exportBtn').onclick = function() {
    let filter = document.getElementById('searchInput').value.toLowerCase();
    let jabatan = document.getElementById('filterJabatan').value;
    let sp = document.getElementById('filterSP').value;
    let bulan = document.getElementById('filterTanggal').value;
    let filtered = data.filter(row => {
        let cocok = (row.nama.toLowerCase().includes(filter) || row.nip.includes(filter));
        if (jabatan && row.jabatan !== jabatan) cocok = false;
        if (sp && getStatusSP(row.nilai) !== sp) cocok = false;
        if (bulan && !row.tanggal.startsWith(bulan)) cocok = false;
        return cocok;
    });
    if(filtered.length === 0) {
        showNotif('Tidak ada data untuk diexport', false);
        return;
    }
    let csv = 'NIP,Nama Karyawan,Jabatan,Status Karyawan,Penilai,Nilai Evaluasi,Catatan Evaluasi,Tanggal,Status SP\n';
    csv += filtered.map(r => `${r.nip},${r.nama},${r.jabatan},${r.statusKaryawan},${r.penilai},${r.nilai},${r.catatanEvaluasi},${r.tanggal},${getStatusSP(r.nilai)}`).join('\n');
    let blob = new Blob([csv], {type: 'text/csv'});
    let url = URL.createObjectURL(blob);
    let a = document.createElement('a');
    a.href = url;
    a.download = 'evaluasi_kinerja.csv';
    a.click();
    URL.revokeObjectURL(url);
    showNotif('Export CSV berhasil', true);
}

function editData(idx) {
    const row = data[idx];
    document.getElementById('nip').value = row.nip;
    document.getElementById('nama').value = row.nama;
    document.getElementById('jabatan').value = row.jabatan;
    document.getElementById('statusKaryawan').value = row.statusKaryawan;
    document.getElementById('penilai').value = row.penilai;
    document.getElementById('nilai').value = row.nilai;
    document.getElementById('catatanEvaluasi').value = row.catatanEvaluasi;
    document.getElementById('tanggal').value = row.tanggal;
    
    const form = document.getElementById('formTambah');
    form.dataset.editIndex = idx;
    document.getElementById('modalForm').style.display = 'block';
}

updateJabatanFilter();
renderTable();
</script>
@endsection 