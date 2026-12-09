<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password — ci3_auth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/pastel-auth.css') ?>" rel="stylesheet">
</head>
<body class="pastel-body">
<div class="pastel-wrapper" style="max-width:440px">
    <div class="pastel-card">
        <span class="pastel-badge">🌸 Pemulihan Akun</span>
        <h3>Lupa Password</h3>
        <p class="pastel-subtitle">Masukkan email terdaftar untuk membuat link reset.</p>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('reset_link')): ?>
            <div class="alert alert-info">
                Link reset password: <br>
                <a href="<?= $this->session->flashdata('reset_link') ?>"><?= $this->session->flashdata('reset_link') ?></a>
            </div>
        <?php endif; ?>

        <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

        <?php echo form_open('forgot-password'); ?>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Masukkan email terdaftar" value="<?= set_value('email') ?>">
            </div>
            <button class="btn btn-pastel-blue w-100">Kirim Link Reset</button>
        <?php echo form_close(); ?>

        <div class="pastel-links">
            <a href="<?= site_url('login') ?>">Kembali ke Login</a>
        </div>
    </div>
</div>
</body>
</html>