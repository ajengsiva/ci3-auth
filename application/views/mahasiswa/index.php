<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-1: #efe7ff;
            --bg-2: #ffe5f4;
            --bg-3: #e1f8f1;
            --ink: #231d36;
            --muted: #6c6486;
            --surface: rgba(255, 255, 255, 0.90);
            --line: rgba(124, 93, 250, 0.14);
            --primary: #6f4ef2;
            --primary-2: #a86cf6;
            --rose: #e37ba8;
            --danger-soft: #ffe8ee;
            --border-soft: #e6def8;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            color: var(--ink);
            font-family: "Plus Jakarta Sans", "Inter", system-ui, -apple-system, sans-serif;
            background:
                radial-gradient(circle at 12% 14%, var(--bg-1) 0%, transparent 46%),
                radial-gradient(circle at 88% 12%, var(--bg-2) 0%, transparent 44%),
                radial-gradient(circle at 76% 90%, var(--bg-3) 0%, transparent 46%),
                #f8f6fc;
        }
        /* Topbar sama persis seperti di gambar */
        .nav-shell {
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(14px);
            background: rgba(255, 255, 255, 0.78);
            border-bottom: 1px solid var(--line);
        }
        .brand-dot {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--rose));
            color: #fff;
            font-weight: 700;
            display: grid;
            place-items: center;
            box-shadow: 0 8px 18px rgba(111, 78, 242, 0.22);
        }
        .nav-btn {
            border-radius: 999px;
            padding: 7px 16px;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.18s ease;
        }
        .nav-btn-ghost { color: var(--muted); }
        .nav-btn-ghost:hover { background: rgba(111, 78, 242, 0.08); color: var(--ink); }
        .nav-btn-active { background: var(--ink); color: #fff; }
        .btn-logout {
            background: rgba(227, 123, 168, 0.16);
            color: #9e2d5b;
            border: 0;
            border-radius: 999px;
            padding: 7px 16px;
            font-size: 0.86rem;
            font-weight: 600;
            text-decoration: none;
        }
        .btn-logout:hover { background: rgba(227, 123, 168, 0.28); color: #7c1c44; }

        .frame {
            max-width: 1040px;
            margin: 0 auto;
            padding: 32px 20px 64px;
        }
        .card-pastel {
            background: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: 22px;
            box-shadow: 0 16px 40px rgba(102, 78, 168, 0.10);
        }
        .panel-inline {
            border-radius: 18px;
            border: 1px solid var(--border-soft);
            background: #faf7ff;
            animation: slideDown 0.22s ease;
        }
        .panel-delete {
            background: var(--danger-soft);
            border-color: #f7c7d4;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .badge-pastel {
            background: #f2ecff;
            color: #7c5dfa;
            font-weight: 600;
        }
        .btn-pastel-primary {
            background: #7c5dfa;
            border-color: #7c5dfa;
            color: #fff;
        }
        .btn-pastel-primary:hover {
            background: #6747eb;
            border-color: #6747eb;
            color: #fff;
        }
        .table thead th {
            background: #f5f1ff;
            color: #4a3f73;
            border-bottom: 1px solid var(--border-soft);
        }
    </style>
</head>
<body>
<header class="nav-shell">
    <div class="container py-3 d-flex flex-wrap justify-content-between align-items-center gap-3" style="max-width: 1040px;">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-dot">A</div>
            <span class="fw-bold">Beranda</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= site_url('dashboard'); ?>" class="nav-btn nav-btn-ghost">Dashboard</a>
            <a href="<?= site_url('mahasiswa'); ?>" class="nav-btn nav-btn-active">Mahasiswa</a>
            <a href="<?= site_url('logout'); ?>" class="btn-logout">Keluar</a>
        </div>
    </div>
</header>

<main class="frame">
    <div class="card card-pastel p-4 p-md-5">
        <!-- Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <span class="badge rounded-pill badge-pastel px-3 py-2 mb-2">Modul AJAX + JSON</span>
                <h3 class="mb-1 fw-bold">Data Mahasiswa</h3>
                <div class="small text-muted">
                    Login: <strong><?= html_escape($nama ?? 'User'); ?></strong>
                    <?php if (!empty($email)): ?>
                        (<?= html_escape($email); ?>)
                    <?php endif; ?>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-light border btn-sm px-3 fw-semibold" onclick="goBack()">
                    &larr; Kembali
                </button>
                <button type="button" class="btn btn-pastel-primary btn-sm px-3" id="btnToggleCreate">
                    + Tambah Data
                </button>
                <a href="<?= site_url('logout'); ?>" class="btn btn-outline-danger btn-sm px-3">Logout</a>
            </div>
        </div>

        <!-- Alert -->
        <div id="alertBox" class="alert d-none rounded-4" role="alert"></div>

        <!-- Filter & Refresh -->
        <div class="row g-2 mb-3 align-items-center">
            <div class="col-md-7">
                <input type="text" id="searchInput" class="form-control rounded-3" placeholder="Cari NIM, nama, atau email...">
            </div>
            <div class="col-md-5 text-md-end">
                <button type="button" id="btnReload" class="btn btn-light border btn-sm px-3">Refresh Data</button>
            </div>
        </div>

        <!-- Tabel -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tabelMahasiswa">
                <thead>
                    <tr>
                        <th style="width: 70px;">ID</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Memuat data...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Panel Form Inline (Tambah / Edit) di Bawah Tabel -->
        <div id="panelForm" class="panel-inline p-4 mt-4 d-none">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <span class="badge rounded-pill badge-pastel mb-1" id="panelTag">Form AJAX</span>
                    <h5 class="mb-0 fw-semibold" id="panelTitle">Tambah Mahasiswa</h5>
                </div>
                <button type="button" class="btn-close" aria-label="Tutup" onclick="closePanels()"></button>
            </div>

            <form id="formMahasiswa" class="row g-3">
                <input type="hidden" name="id" id="mhsId">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">NIM</label>
                    <input type="text" name="nim" id="mhsNim" class="form-control" placeholder="Contoh: 2401001" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Nama</label>
                    <input type="text" name="nama" id="mhsNama" class="form-control" placeholder="Nama lengkap" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" id="mhsEmail" class="form-control" placeholder="nama@email.com" required>
                </div>
                <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                    <button type="button" class="btn btn-light border" onclick="closePanels()">Batal</button>
                    <button type="submit" class="btn btn-pastel-primary px-4" id="btnSave">Simpan</button>
                </div>
            </form>
        </div>

        <!-- Panel Konfirmasi Hapus Inline di Bawah Tabel -->
        <div id="panelDelete" class="panel-inline panel-delete p-4 mt-4 d-none">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="fw-semibold text-danger mb-1">Konfirmasi Hapus Data</div>
                    <div class="small" id="deleteText">Yakin ingin menghapus data ini?</div>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light border btn-sm px-3" onclick="closePanels()">Batal</button>
                    <button type="button" class="btn btn-danger btn-sm px-3" id="btnConfirmDelete">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
const BASE_URL = "<?= rtrim(site_url(), '/') . '/'; ?>";
const CSRF_NAME = "<?= $this->security->get_csrf_token_name(); ?>";
let CSRF_HASH = "<?= $this->security->get_csrf_hash(); ?>";

let mode = 'create';
let deleteTargetId = null;
let semuaData = [];

const panelForm = document.getElementById('panelForm');
const panelDelete = document.getElementById('panelDelete');

function goBack() {
    const ref = document.referrer;
    if (ref && ref.startsWith(window.location.origin) && window.history.length > 1) {
        window.history.back();
    } else {
        window.location.href = `${BASE_URL}dashboard`;
    }
}

function showAlert(type, msg) {
    const box = document.getElementById('alertBox');
    box.className = `alert alert-${type} rounded-4`;
    box.textContent = msg;
    box.classList.remove('d-none');
}

function closePanels() {
    panelForm.classList.add('d-none');
    panelDelete.classList.add('d-none');
    deleteTargetId = null;
}

function scrollToPanel(el) {
    el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function escapeHtml(v) {
    return String(v ?? '').replace(/[&<>"']/g, m => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));
}

function renderTable(rows) {
    const tbody = document.querySelector('#tabelMahasiswa tbody');
    if (!Array.isArray(rows) || rows.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Belum ada data mahasiswa.</td></tr>';
        return;
    }
    tbody.innerHTML = rows.map(r => `
        <tr>
            <td>${escapeHtml(r.id)}</td>
            <td>${escapeHtml(r.nim)}</td>
            <td>${escapeHtml(r.nama)}</td>
            <td>${escapeHtml(r.email)}</td>
            <td>
                <button type="button" class="btn btn-sm btn-warning" onclick="openEdit(${Number(r.id)})">Edit</button>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="openDelete(${Number(r.id)})">Hapus</button>
            </td>
        </tr>
    `).join('');
}

async function loadMahasiswa() {
    try {
        const res = await fetch(`${BASE_URL}mahasiswa/get_mahasiswa`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (res.status === 401) {
            window.location.href = `${BASE_URL}login`;
            return;
        }
        const data = await res.json();
        semuaData = Array.isArray(data) ? data : [];
        renderTable(semuaData);
    } catch (e) {
        showAlert('danger', 'Gagal memuat data mahasiswa.');
    }
}

function openCreate() {
    const alreadyOpen = mode === 'create' && !panelForm.classList.contains('d-none');
    closePanels();
    if (alreadyOpen) return;

    mode = 'create';
    document.getElementById('panelTag').textContent = 'Tambah Baru';
    document.getElementById('panelTitle').textContent = 'Tambah Mahasiswa';
    document.getElementById('btnSave').textContent = 'Simpan Data';
    document.getElementById('mhsId').value = '';
    document.getElementById('mhsNim').value = '';
    document.getElementById('mhsNama').value = '';
    document.getElementById('mhsEmail').value = '';

    panelForm.classList.remove('d-none');
    scrollToPanel(panelForm);
    document.getElementById('mhsNim').focus();
}

async function openEdit(id) {
    try {
        const res = await fetch(`${BASE_URL}mahasiswa/get_mahasiswa/${id}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if (!res.ok || data.error) {
            showAlert('warning', data.error || 'Data tidak ditemukan.');
            return;
        }
        closePanels();
        mode = 'edit';
        document.getElementById('panelTag').textContent = `Edit #${data.id}`;
        document.getElementById('panelTitle').textContent = 'Edit Mahasiswa';
        document.getElementById('btnSave').textContent = 'Simpan Perubahan';
        document.getElementById('mhsId').value = data.id;
        document.getElementById('mhsNim').value = data.nim;
        document.getElementById('mhsNama').value = data.nama;
        document.getElementById('mhsEmail').value = data.email;

        panelForm.classList.remove('d-none');
        scrollToPanel(panelForm);
        document.getElementById('mhsNim').focus();
    } catch (e) {
        showAlert('danger', 'Gagal mengambil detail mahasiswa.');
    }
}

function openDelete(id) {
    const row = semuaData.find(item => Number(item.id) === Number(id));
    closePanels();
    deleteTargetId = id;
    document.getElementById('deleteText').textContent = row
        ? `Yakin hapus mahasiswa "${row.nama}" (${row.nim})?`
        : `Yakin hapus data mahasiswa ID #${id}?`;
    panelDelete.classList.remove('d-none');
    scrollToPanel(panelDelete);
}

document.getElementById('btnToggleCreate').addEventListener('click', openCreate);

document.getElementById('btnConfirmDelete').addEventListener('click', async () => {
    if (!deleteTargetId) return;
    const params = new URLSearchParams();
    params.append('id', deleteTargetId);
    params.append(CSRF_NAME, CSRF_HASH);

    try {
        const res = await fetch(`${BASE_URL}mahasiswa/delete/${deleteTargetId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: params.toString()
        });
        const json = await res.json();
        if (json.csrf_hash) CSRF_HASH = json.csrf_hash;

        if (!res.ok || !json.status) {
            showAlert('danger', json.pesan || 'Gagal menghapus data.');
            return;
        }
        closePanels();
        showAlert('success', json.pesan);
        loadMahasiswa();
    } catch (e) {
        showAlert('danger', 'Terjadi kesalahan saat menghapus data.');
    }
});

document.getElementById('formMahasiswa').addEventListener('submit', async (e) => {
    e.preventDefault();
    const endpoint = mode === 'create' ? 'mahasiswa/store' : 'mahasiswa/update';
    const params = new URLSearchParams(new FormData(e.target));
    params.append(CSRF_NAME, CSRF_HASH);

    try {
        const res = await fetch(`${BASE_URL}${endpoint}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: params.toString()
        });
        const json = await res.json();
        if (json.csrf_hash) CSRF_HASH = json.csrf_hash;

        if (!res.ok || !json.status) {
            showAlert('danger', json.pesan || 'Gagal menyimpan data.');
            return;
        }
        closePanels();
        showAlert('success', json.pesan);
        loadMahasiswa();
    } catch (e) {
        showAlert('danger', 'Terjadi kesalahan saat menyimpan data.');
    }
});

document.getElementById('searchInput').addEventListener('input', (e) => {
    const q = e.target.value.trim().toLowerCase();
    const filtered = semuaData.filter(r =>
        String(r.nim ?? '').toLowerCase().includes(q) ||
        String(r.nama ?? '').toLowerCase().includes(q) ||
        String(r.email ?? '').toLowerCase().includes(q)
    );
    renderTable(filtered);
});

document.getElementById('btnReload').addEventListener('click', loadMahasiswa);
loadMahasiswa();
</script>
</body>
</html>