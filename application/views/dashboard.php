
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">Dashboard CI3 Auth</span>
        <a href="<?= site_url('logout'); ?>" class="btn btn-light btn-sm">
            Logout
        </a>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-body p-4">
            <h2>Selamat Datang!</h2>
            <p>Halo, <strong><?= html_escape($this->session->userdata('user_name')); ?></strong>.</p>
            <p>Login berhasil. Kamu sudah masuk ke halaman dashboard.</p>
        </div>
    </div>
</div>
</body>
</html>
