<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- File CSS custom -->
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css">

<div class="container-fluid">
    <h1 class="h2 mb-4 text-center"><?= htmlspecialchars($title) ?></h1>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Tanaman berhasil dihapus!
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


    <div class="card mb-4">
        <div class="card-body">
            <form action="<?= BASE_URL ?>sensor/hapusTanamanSubmit" method="POST">
                <div class="mb-3">
                    <label for="tanaman_id" class="form-label">Pilih Tanaman yang ingin dihapus:</label>
                    <select name="tanaman_id" id="tanaman_id" class="form-select" required>
                        <option value="">-- Pilih Tanaman --</option>
                        <?php
                        // Koneksi database
                        $pdo = new PDO("mysql:host=localhost;dbname=smart_green_house;charset=utf8mb4", "root", "");
                        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                        // Ambil data tanaman dari tabel control_settings
                        $stmt = $pdo->query("SELECT id, jenis_tanaman FROM control_settings ORDER BY jenis_tanaman ASC");
                        $tanamans = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($tanamans as $tanaman):
                        ?>
                            <option value="<?= htmlspecialchars($tanaman['id']) ?>">
                                <?= htmlspecialchars(ucfirst($tanaman['jenis_tanaman'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="text-center mt-3">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Hapus Tanaman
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
