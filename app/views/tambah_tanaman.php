<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- File CSS custom -->
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css">

<div class="container-fluid">
    <h1 class="h1 mb-4 text-center"><?= htmlspecialchars($title) ?></h1>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            tanaman berhasil ditambahkan!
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

    <!-- tambah tanaman -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="<?= BASE_URL ?>sensor/tambahTanaman" method="POST">
                <!-- <div class="mb-3">
                    <label for="nama_" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required>
                </div> -->
                <div class="mb-3">
                    <label for="nama_tanaman" class="form-label">nama_tanaman</label>
                    <input type="text" class="form-control" id="nama_tanaman" name="nama_tanaman" required>
                </div>
                <hr>
                    <div class="mb-3">
                        <label for="text" class="form-label">batas suhu</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="batas_suhu" name="batas_suhu">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="text" class="form-label">batas soil</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="batas_soil" name="batas_soil">
                        </div>
                    </div>
                <!-- <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button> -->
                <div class="text-center mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
            <div class="container my-4 text-center">
                <a href="http://127.0.0.1/smart_green_house/dashboard/kontrolsensor" 
                class="btn btn-secondary btn-lg back-btn">
                    <i class="bi bi-arrow-left-circle"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
