<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — ci3_auth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/pastel-auth.css') ?>" rel="stylesheet">
</head>
<body class="pastel-body">
<div class="pastel-wrapper" style="max-width:420px">
    <div class="pastel-card">
        <span class="pastel-badge">☁️ Pastel Auth</span>
        <h3>Login</h3>
        <p class="pastel-subtitle">Masuk dulu yuk ke akun kamu.</p>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

        <?php echo form_open('login'); ?>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" value="<?= set_value('email') ?>">
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password">
            </div>
            <button class="btn btn-pastel-blue w-100">Masuk</button>
        <?php echo form_close(); ?>

        <div class="pastel-links">
            <a href="<?= site_url('register') ?>">Belum punya akun? Register</a>
            <a href="<?= site_url('forgot-password') ?>">Lupa password?</a>
        </div>
    </div>
</div>
</body>
</html>