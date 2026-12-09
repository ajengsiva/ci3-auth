<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi — ci3_auth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/pastel-auth.css') ?>" rel="stylesheet">
</head>
<body class="pastel-body">
<div class="pastel-wrapper" style="max-width:480px">
    <div class="pastel-card">
        <span class="pastel-badge">✨ Akun Baru</span>
        <h3>Registrasi Akun</h3>
        <p class="pastel-subtitle">Buat akun baru dengan data yang valid.</p>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

        <?php echo form_open('register'); ?>
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="<?= set_value('name') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= set_value('email') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="passconf" class="form-control">
            </div>
            <button class="btn btn-pastel-blue w-100">Daftar</button>
        <?php echo form_close(); ?>

        <div class="pastel-links">
            <a href="<?= site_url('login') ?>">Sudah punya akun? Login</a>
        </div>
    </div>
</div>
</body>
</html>