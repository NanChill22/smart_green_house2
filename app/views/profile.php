<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<div class="container-fluid">
    <h1 class="h2 mb-4"><?= htmlspecialchars($title) ?></h1>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Profil berhasil diperbarui!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Form Ubah Profil -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Ubah Data Diri</h5>
        </div>
        <div class="card-body">
            <form action="<?= BASE_URL ?>dashboard/updateProfile" method="POST">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($user['username'] ?? '') ?>" required>
                </div>
                <hr>
                <p class="text-muted">Ubah Password (opsional)</p>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="konfirmasi_password" class="form-label">Konfirmasi Password Baru</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('konfirmasi_password', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <!-- Zona Berbahaya -->
    <div class="card border-danger">
        <div class="card-header bg-danger text-white">
            <h5 class="card-title mb-0"><i class="bi bi-exclamation-triangle-fill"></i> Zona Berbahaya</h5>
        </div>
        <div class="card-body">
            <h6 class="card-title text-danger">Hapus Akun Anda</h6>
            <p>Tindakan ini bersifat permanen dan tidak dapat diurungkan. Seluruh data yang terkait dengan akun Anda akan dihapus.</p>
            <form action="<?= BASE_URL ?>dashboard/hapusAkun" method="POST" onsubmit="return confirm('PERINGATAN: Apakah Anda benar-benar yakin ingin menghapus akun Anda? Tindakan ini tidak dapat dibatalkan.');">
                <div class="mb-3">
                        <label for="password=akun" class="form-label">Password Baru</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password=akun" name="password">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password=akun', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-danger">Hapus Akun Saya Secara Permanen</button>
            </form>
        </div>
    </div>
</div>
<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>
