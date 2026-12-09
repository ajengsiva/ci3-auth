<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — ci3_auth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/pastel-auth.css') ?>" rel="stylesheet">
</head>
<body class="pastel-body">
<div class="pastel-wrapper" style="max-width:440px">
    <div class="pastel-card">
        <span class="pastel-badge">🌿 Password Baru</span>
        <h3>Reset Password</h3>
        <p class="pastel-subtitle">Atur password baru minimal 6 karakter.</p>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

        <?php echo form_open('reset-password/' . $token); ?>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password Baru (min. 6 karakter)">
            </div>
            <div class="mb-3">
                <input type="password" name="passconf" class="form-control" placeholder="Konfirmasi Password Baru">
            </div>
            <button class="btn btn-pastel-mint w-100">Simpan Password Baru</button>
        <?php echo form_close(); ?>

        <div class="pastel-links">
            <a href="<?= site_url('login') ?>">Kembali ke Login</a>
        </div>
    </div>
</div>
</body>
</html>