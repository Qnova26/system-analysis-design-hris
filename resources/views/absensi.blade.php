@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="/css/evaluasi_kinerja.css"> {{-- Reusing general styles --}}
<div class="container-evaluasi">
    <h2>Catatan Absensi Karyawan</h2>
    <div class="toolbar">
        <input type="text" id="searchInput" placeholder="Cari nama/NIP...">
        <select id="filterStatusAbsensi">
            <option value="">Semua Status</option>
            <option value="Hadir">Hadir</option>
            <option value="Izin">Izin</option>
            <option value="Sakit">Sakit</option>
            <option value="Alfa">Alfa</option>
            <option value="Cuti">Cuti</option>
        </select>
        <input type="month" id="filterTanggal">
        <button id="exportBtn">Export CSV</button>
        <button id="addBtn">Tambah Data</button>
        <button id="importBtn">Import CSV</button> {{-- Tambahan untuk DFD --}}
        <button id="backToEvaluasiBtn" onclick="window.location.href='/evaluasi_kinerja'">Kembali ke Evaluasi</button>
    </div>
    <div id="notif" class="notif" style="display:none;"></div>
    <table id="absensiTable">
        <thead>
            <tr>
                <th>NIP</th>
                <th>Nama Karyawan</th>
                <th>Tanggal</th>
                <th>Status Absensi</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- Data akan diisi oleh JS -->
        </tbody>
    </table>
    <div id="placeholderKosong" class="placeholder-kosong" style="display:none;">Tidak ada data ditemukan.</div>
</div>

<!-- Modal Tambah/Edit Data Absensi -->
<div id="modalForm" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Tambah/Edit Absensi</h3>
        <form id="formAbsensi">
            <label>NIP</label>
            <input type="text" id="nip" required maxlength="10">
            <label>Nama Karyawan</label>
            <input type="text" id="nama" required>
            <label>Tanggal</label>
            <input type="date" id="tanggal" required>
            <label>Status Absensi</label>
            <select id="statusAbsensi" required>
                <option value="Hadir">Hadir</option>
                <option value="Izin">Izin</option>
                <option value="Sakit">Sakit</option>
                <option value="Alfa">Alfa</option>
                <option value="Cuti">Cuti</option>
            </select>
            <label>Keterangan (opsional)</label>
            <textarea id="keterangan" placeholder="Misal: Izin keluar, sakit demam..."></textarea>
            <button type="submit">Simpan</button>
        </form>
    </div>
</div>

<script>
let dataAbsensi = [
    {nip: '1001', nama: 'Budi Santoso', tanggal: '2024-06-01', status: 'Hadir', keterangan: ''},
    {nip: '1001', nama: 'Budi Santoso', tanggal: '2024-06-02', status: 'Hadir', keterangan: ''},
    {nip: '1001', nama: 'Budi Santoso', tanggal: '2024-06-03', status: 'Sakit', keterangan: 'Demam tinggi'},
    {nip: '1002', nama: 'Siti Aminah', tanggal: '2024-06-01', status: 'Hadir', keterangan: ''},
    {nip: '1002', nama: 'Siti Aminah', tanggal: '2024-06-02', status: 'Izin', keterangan: 'Keperluan keluarga'},
    {nip: '1003', nama: 'Joko Widodo', tanggal: '2024-06-01', status: 'Hadir', keterangan: ''},
    {nip: '1003', nama: 'Joko Widodo', tanggal: '2024-06-02', status: 'Alfa', keterangan: 'Tidak ada kabar'},
    {nip: '1004', nama: 'Dewi Lestari', tanggal: '2024-06-01', status: 'Cuti', keterangan: 'Cuti tahunan'},
];

function renderTable() {
    const tbody = document.querySelector('#absensiTable tbody');
    tbody.innerHTML = '';
    let filterSearch = document.getElementById('searchInput').value.toLowerCase();
    let filterStatus = document.getElementById('filterStatusAbsensi').value;
    let filterBulan = document.getElementById('filterTanggal').value;

    let filtered = dataAbsensi.filter(row => {
        let cocok = (row.nama.toLowerCase().includes(filterSearch) || row.nip.includes(filterSearch));
        if (filterStatus && row.status !== filterStatus) cocok = false;
        if (filterBulan && !row.tanggal.startsWith(filterBulan)) cocok = false;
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
                <td>${row.tanggal}</td>
                <td>${row.status}</td>
                <td>${row.keterangan || '-'}</td>
                <td>
                    <button onclick="editData(${getDataIndex(row)})" class="edit-btn">Edit</button>
                    <button onclick="hapusData(${getDataIndex(row)})" class="hapus-btn">Hapus</button>
                </td>
            </tr>
        `;
    });
}

function getDataIndex(row) {
    return dataAbsensi.findIndex(d => d.nip === row.nip && d.tanggal === row.tanggal);
}

function hapusData(idx) {
    if(confirm('Yakin ingin menghapus data absensi ini?')) {
        dataAbsensi.splice(idx, 1);
        showNotif('Data absensi berhasil dihapus', true);
        renderTable();
    }
}

document.getElementById('addBtn').onclick = function() {
    document.getElementById('formAbsensi').reset();
    delete document.getElementById('formAbsensi').dataset.editIndex;
    document.getElementById('modalForm').style.display = 'block';
}

document.querySelector('.close').onclick = function() {
    document.getElementById('modalForm').style.display = 'none';
}

document.getElementById('formAbsensi').onsubmit = function(e) {
    e.preventDefault();
    let nip = document.getElementById('nip').value.trim();
    let nama = document.getElementById('nama').value.trim();
    let tanggal = document.getElementById('tanggal').value;
    let status = document.getElementById('statusAbsensi').value;
    let keterangan = document.getElementById('keterangan').value.trim();

    if(!nip || !nama || !tanggal || !status) {
        showNotif('NIP, Nama, Tanggal, dan Status Absensi wajib diisi', false);
        return;
    }

    const editIndex = this.dataset.editIndex;
    if (editIndex !== undefined) {
        // Edit mode
        if(dataAbsensi[editIndex].nip !== nip || dataAbsensi[editIndex].tanggal !== tanggal) {
            if(dataAbsensi.some((d, i) => i !== parseInt(editIndex) && d.nip === nip && d.tanggal === tanggal)) {
                showNotif('Data absensi dengan NIP dan tanggal ini sudah ada', false);
                return;
            }
        }
        dataAbsensi[editIndex] = {nip, nama, tanggal, status, keterangan};
        showNotif('Data absensi berhasil diperbarui', true);
        delete this.dataset.editIndex;
    } else {
        // Add mode
        if(dataAbsensi.some(d => d.nip === nip && d.tanggal === tanggal)) {
            showNotif('Data absensi dengan NIP dan tanggal ini sudah ada', false);
            return;
        }
        dataAbsensi.push({nip, nama, tanggal, status, keterangan});
        showNotif('Data absensi berhasil ditambahkan', true);
    }
    
    renderTable();
    document.getElementById('modalForm').style.display = 'none';
    this.reset();
}

document.getElementById('searchInput').oninput = renderTable;
document.getElementById('filterStatusAbsensi').onchange = renderTable;
document.getElementById('filterTanggal').onchange = renderTable;

window.onclick = function(event) {
    if (event.target == document.getElementById('modalForm')) {
        document.getElementById('modalForm').style.display = 'none';
    }
}

function showNotif(msg, sukses) {
    let notif = document.getElementById('notif');
    notif.innerText = msg;
    notif.style.display = 'block';
    notif.className = 'notif ' + (sukses ? 'notif-sukses' : 'notif-gagal');
    setTimeout(() => notif.style.display = 'none', 2000);
}

document.getElementById('exportBtn').onclick = function() {
    let filterSearch = document.getElementById('searchInput').value.toLowerCase();
    let filterStatus = document.getElementById('filterStatusAbsensi').value;
    let filterBulan = document.getElementById('filterTanggal').value;

    let filtered = dataAbsensi.filter(row => {
        let cocok = (row.nama.toLowerCase().includes(filterSearch) || row.nip.includes(filterSearch));
        if (filterStatus && row.status !== filterStatus) cocok = false;
        if (filterBulan && !row.tanggal.startsWith(filterBulan)) cocok = false;
        return cocok;
    });

    if(filtered.length === 0) {
        showNotif('Tidak ada data untuk diexport', false);
        return;
    }
    let csv = 'NIP,Nama Karyawan,Tanggal,Status Absensi,Keterangan\n';
    csv += filtered.map(r => `${r.nip},${r.nama},${r.tanggal},${r.status},"${r.keterangan || ''}"`).join('\n');
    let blob = new Blob([csv], {type: 'text/csv;charset=utf-8;'}, { endings: 'native' });
    let url = URL.createObjectURL(blob);
    let a = document.createElement('a');
    a.href = url;
    a.download = 'catatan_absensi.csv';
    a.click();
    URL.revokeObjectURL(url);
    showNotif('Export CSV berhasil', true);
}

// TODO: Implement Import CSV button (future work)
document.getElementById('importBtn').onclick = function() {
    showNotif('Fitur Import CSV belum diimplementasikan.', false);
}

function editData(idx) {
    const row = dataAbsensi[idx];
    document.getElementById('nip').value = row.nip;
    document.getElementById('nama').value = row.nama;
    document.getElementById('tanggal').value = row.tanggal;
    document.getElementById('statusAbsensi').value = row.status;
    document.getElementById('keterangan').value = row.keterangan;
    
    const form = document.getElementById('formAbsensi');
    form.dataset.editIndex = idx;
    document.getElementById('modalForm').style.display = 'block';
}

renderTable();
</script>
@endsection 