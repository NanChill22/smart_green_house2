<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>
  <div class="container mt-5" style="max-width:500px">
    <div class="card shadow">
        <div class="card-body">
            <h4 class="mb-3 text-center">Register Akun</h4>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php foreach ($errors as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                <div class="mb-3">
                    <label>Nama</label>
                    <input class="form-control" name="nama" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input class="form-control" name="email" type="email" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <div class="input-group">
                        <input type="password" id="password" class="form-control" name="password" required>
                        <button type="button" class="btn btn-outline-secondary" onclick="toggle('password', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Konfirmasi Password</label>
                    <div class="input-group">
                        <input type="password" id="confirm" class="form-control" name="konfirmasi_password" required>
                        <button type="button" class="btn btn-outline-secondary" onclick="toggle('confirm', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button class="btn btn-success w-100">Daftar</button>
            </form>

            <p class="mt-2 text-center">
                Sudah punya akun? <a href="<?= BASE_URL ?>auth/login">Login</a>
            </p>
        </div>
    </div>
</div>

<script>
function toggle(id, btn) {
    const input = document.getElementById(id);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
</body>
</html>