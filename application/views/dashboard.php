<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-1: #efe7ff;
            --bg-2: #ffe5f4;
            --bg-3: #e1f8f1;
            --ink: #231d36;
            --muted: #6c6486;
            --surface: rgba(255, 255, 255, 0.86);
            --line: rgba(124, 93, 250, 0.14);
            --primary: #6f4ef2;
            --primary-2: #a86cf6;
            --rose: #e37ba8;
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

        .nav-shell {
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(14px);
            background: rgba(255, 255, 255, 0.72);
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

        .nav-btn-ghost {
            color: var(--muted);
        }

        .nav-btn-ghost:hover {
            background: rgba(111, 78, 242, 0.08);
            color: var(--ink);
        }

        .nav-btn-active {
            background: var(--ink);
            color: #fff;
        }

        .frame {
            max-width: 1020px;
            margin: 0 auto;
            padding: 36px 20px 64px;
        }

        .hero {
            position: relative;
            overflow: hidden;
            border-radius: 28px;
            padding: 42px 40px;
            color: #fff;
            background: linear-gradient(125deg, #5d43d6 0%, #9b67ec 55%, #e58ac4 100%);
            box-shadow: 0 24px 55px rgba(93, 67, 214, 0.22);
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            right: -70px;
            bottom: -90px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.28), transparent 70%);
            pointer-events: none;
        }

        .hero-badge {
            width: 84px;
            height: 84px;
            border-radius: 26px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.35);
            backdrop-filter: blur(8px);
            display: grid;
            place-items: center;
            font-size: 1.75rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .panel {
            background: var(--surface);
            backdrop-filter: blur(12px);
            border: 1px solid var(--line);
            border-radius: 24px;
            padding: 28px;
            box-shadow: 0 14px 34px rgba(42, 29, 82, 0.05);
        }

        .stat-tile {
            background: #faf8ff;
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 18px 20px;
        }

        .btn-cta {
            background: linear-gradient(135deg, var(--primary), var(--primary-2));
            color: #fff;
            border: 0;
            border-radius: 14px;
            padding: 12px 22px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 12px 24px rgba(111, 78, 242, 0.24);
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }

        .btn-cta:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 16px 28px rgba(111, 78, 242, 0.3);
        }

        .btn-logout {
            background: rgba(227, 123, 168, 0.14);
            color: #9e2d5b;
            border: 0;
            border-radius: 999px;
            padding: 7px 15px;
            font-size: 0.86rem;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: rgba(227, 123, 168, 0.26);
            color: #7c1c44;
        }
    </style>
</head>
<body>
<header class="nav-shell">
    <div class="container py-3 d-flex flex-wrap justify-content-between align-items-center gap-3" style="max-width: 1020px;">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-dot">A</div>
            <span class="fw-bold">Beranda</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= site_url('dashboard'); ?>" class="nav-btn nav-btn-active">Dashboard</a>
            <a href="<?= site_url('mahasiswa'); ?>" class="nav-btn nav-btn-ghost">Mahasiswa</a>
            <a href="<?= site_url('logout'); ?>" class="btn-logout">Keluar</a>
        </div>
    </div>
</header>

<main class="frame">
    <section class="hero mb-4 d-flex justify-content-between align-items-center gap-4">
        <div style="max-width: 620px;">
            <div class="small fw-semibold mb-2" style="opacity: 0.85; letter-spacing: 0.06em;">HALO, <?= strtoupper(html_escape($nama ?? 'PENGGUNA')); ?></div>
            <h1 class="fw-bold mb-2" style="font-size: clamp(2rem, 4vw, 2.75rem); letter-spacing: -0.03em;">Selamat Datang</h1>
            <p class="mb-0" style="opacity: 0.92; line-height: 1.6;">
                Ruang kerja pribadi untuk melihat profil akun dan mengelola data mahasiswa secara langsung.
            </p>
        </div>
        <div class="hero-badge d-none d-sm-grid">
            <?= strtoupper(substr(trim($nama ?? 'U'), 0, 1)); ?>
        </div>
    </section>

    <div class="row g-4">
        <div class="col-lg-5">
            <section class="panel h-100 d-flex flex-column justify-content-between gap-4">
                <div>
                    <div class="small text-muted fw-semibold mb-1">Profil</div>
                    <h2 class="h5 fw-bold mb-3"><?= html_escape($nama ?? 'Pengguna'); ?></h2>
                    <div class="stat-tile mb-3">
                        <div class="small text-muted">Email</div>
                        <div class="fw-semibold text-break"><?= html_escape($email ?? '-'); ?></div>
                    </div>
                    <div class="stat-tile">
                        <div class="small text-muted">Status</div>
                        <div class="fw-semibold" style="color: #167c5c;">Aktif</div>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-lg-7">
            <section class="panel h-100 d-flex flex-column justify-content-between gap-4">
                <div>
                    <div class="small text-muted fw-semibold mb-1">Menu Utama</div>
                    <h2 class="h4 fw-bold mb-2" style="letter-spacing: -0.02em;">Data Mahasiswa</h2>
                    <p class="text-muted mb-0" style="line-height: 1.65;">
                        Buka daftar mahasiswa untuk mencari, menambah data baru, mengubah detail, atau menghapus data dengan panel form yang muncul tepat di bawah tabel.
                    </p>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-3 pt-2">
                    <a href="<?= site_url('mahasiswa'); ?>" class="btn-cta">
                        Buka Halaman Mahasiswa &rarr;
                    </a>
                </div>
            </section>
        </div>
    </div>
</main>
</body>
</html>