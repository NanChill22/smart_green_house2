<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontrol Smart Green House</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }
        .card { border-radius: 14px; }
    </style>
</head>
<body>

<div class="container-fluid py-4">
    <h1 class="h3 mb-4 text-center">🌱 Kontrol Smart Green House</h1>
        <div class="container my-5 text-center">
            <div class="d-inline-flex gap-3">
                <a href="<?= BASE_URL . 'dashboard/tambahTanaman' ?>" class="btn btn-primary btn-lg action-btn">
                    <i class="bi bi-plus-circle"></i> Tambah Tanaman
                </a>
                <a href="<?= BASE_URL . 'dashboard/hapusTanaman' ?>" class="btn btn-danger btn-lg action-btn">
                    <i class="bi bi-trash"></i> Hapus Tanaman
                </a>
            </div>
        </div>
    <div class="row g-4">
        <!-- MODE & PRESET -->
        <div class="col-md-6">
            <div class="card shadow h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-sliders"></i> Mode & Preset
                    </h5>
                </div>
                <div class="card-body">

                    <label class="form-label">Pilih Mode:</label>
                    <select id="mode" class="form-select form-select-lg">
                        <?php foreach ($preset as $row): ?>
                                <option value="<?= strtolower($row['jenis_tanaman']) ?>"
                                    <?= $row['is_active'] == 1 ? 'selected' : '' ?>>
                                    <?= ucfirst($row['jenis_tanaman']) ?>
                                </option>
                        <?php endforeach; ?>
                    </select>

                    <div class="alert alert-info mt-3">
                        Mode akan otomatis mengatur suhu & kelembaban ideal.<br>
                    </div>
                    <div class="alert alert-info mt-3">

                        <p>mode aktif : <?= $preset_active['jenis_tanaman'] ?></p>
                        <p>suhu :<?= $preset_active['batas_suhu'] ?> °c</p>
                        <p>kelembapan : <?= $preset_active['batas_soil'] ?>%</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- TARGET -->
        <div class="col-md-6">
            <div class="card shadow h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-thermometer-half"></i> Target Lingkungan
                    </h5>
                </div>
                <div class="card-body">

                    <!-- SUHU -->
                    <div class="mb-4">
                        <label class="form-label">
                            Target Suhu:
                            <span id="suhuValue" class="badge bg-danger fs-6"><?= $preset_active['batas_suhu'] ?></span> °C
                        </label>
                        <input type="range"
                               id="suhuRange"
                               class="form-range"
                               min="0" max="50" value="30">
                    </div>

                    <!-- SOIL -->
                    <div class="mb-4">
                        <label class="form-label">
                            Kelembaban Tanah:
                            <span id="soilValue" class="badge bg-success fs-6"><?= $preset_active['batas_soil'] ?></span> %
                        </label>
                        <input type="range"
                               id="soilRange"
                               class="form-range"
                               min="0" max="100" value="50">
                    </div>

                    <div class="alert alert-warning">
                        Slider bisa disesuaikan manual setelah preset aktif.
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const BASE_URL = '<?= BASE_URL ?>';

    const modeSelect = document.getElementById('mode');
    const suhuRange  = document.getElementById('suhuRange');
    const soilRange  = document.getElementById('soilRange');
    const suhuValue  = document.getElementById('suhuValue');
    const soilValue  = document.getElementById('soilValue');

    // =========================
    // PRESET TANAMAN
    // =========================
    const preset = {
        auto:   { suhu: 30, soil: 50 },
        tomat:  { suhu: 27, soil: 60 },
        selada: { suhu: 22, soil: 65 },
        bayam:  { suhu: 30, soil: 55 }
    };

    function setSlider(suhu, soil) {
        suhuRange.value = suhu;
        soilRange.value = soil;
        suhuValue.textContent = suhu;
        soilValue.textContent = soil;
    }

    function loadStatus() {
        fetch(BASE_URL + 'sensor/getControlStatus')
            .then(r => r.json())
            .then(data => {
                let mode = '<?= $preset_active['jenis_tanaman'] ?? 'auto' ?>';
                let suhu = <?= $preset_active['batas_suhu'] ?? 30 ?>;
                let soil = <?= $preset_active['batas_soil'] ?? 50 ?>;

                if (data?.response) {
                    const d = data.response;
                    mode = d.mode ?? mode;
                    suhu = d.batas_suhu ?? suhu;
                    soil = d.batas_soil ?? soil;
                }

                modeSelect.value = mode;
                setSlider(suhu, soil);
            })
            .catch(console.error);
    }


    // =========================
    // KIRIM KE SERVER
    // =========================
    function sendUpdate() {
        const fd = new FormData();
        fd.append('mode', modeSelect.value);
        // fd.append('batas_suhu', suhuRange.value);
        // fd.append('batas_soil', soilRange.value);

        fetch(BASE_URL + 'sensor/setControlStatus', {
            method: 'POST',
            body: fd
        }).catch(console.error);
        // console.log(mode);
    }

    // =========================
    // MODE CHANGE
    // =========================
    modeSelect.addEventListener('change', () => {
        const mode = modeSelect.value;
        // console.log(mode);

        // if (preset[mode]) {
        //     setSlider(preset[mode].suhu, preset[mode].soil);
        // }

        sendUpdate();
    });

    // =========================
    // SLIDER MANUAL
    // =========================
    suhuRange.addEventListener('input', () => suhuValue.textContent = suhuRange.value);
    soilRange.addEventListener('input', () => soilValue.textContent = soilRange.value);

    suhuRange.addEventListener('change', sendUpdate);
    soilRange.addEventListener('change', sendUpdate);

    loadStatus();
});
</script>

</body>
</html>
