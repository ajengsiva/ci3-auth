<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — ci3_auth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/pastel-auth.css') ?>" rel="stylesheet">
</head>
<body class="pastel-body">
<div class="pastel-wrapper" style="max-width:520px">
    <div class="pastel-card">
        <span class="pastel-badge">Dashboard Session</span>
        <h3>Dashboard</h3>
        <div class="pastel-info-box">
            <p class="mb-1">Selamat datang, <b><?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?></b></p>
            <p class="mb-0">Email: <b><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></b></p>
        </div>
        <a href="<?= site_url('logout') ?>" class="btn btn-pastel-pink">Logout</a>
    </div>
</div>
</body>
</html>