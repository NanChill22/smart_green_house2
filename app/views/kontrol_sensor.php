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

    <div class="row g-4">

        <!-- MODE & TANAMAN -->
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
                        <option value="auto">Auto (Default)</option>
                        <option value="tomat">Tomat</option>
                        <option value="selada">Selada</option>
                        <option value="bayam">Bayam</option>
                    </select>

                    <div class="alert alert-info mt-3">
                        Mode akan otomatis mengatur suhu dan kelembaban tanah ideal.
                    </div>
                </div>
            </div>
        </div>

        <!-- KONTROL TARGET -->
        <div class="col-md-6">
            <div class="card shadow h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-thermometer-half"></i> Target Lingkungan
                    </h5>
                </div>
                <div class="card-body">

                    <div class="mb-4">
                        <label class="form-label">
                            Target Suhu:
                            <span id="suhuValue" class="badge bg-danger fs-6">30</span> °C
                        </label>
                        <input type="range" id="suhuRange" class="form-range"
                               min="0" max="50" value="30">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            Kelembaban Tanah:
                            <span id="soilValue" class="badge bg-success fs-6">50</span> %
                        </label>
                        <input type="range" id="soilRange" class="form-range"
                               min="0" max="100" value="50">
                    </div>

                    <div class="alert alert-warning">
                        Slider dapat disesuaikan setelah preset diterapkan.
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
    const suhuRange = document.getElementById('suhuRange');
    const soilRange = document.getElementById('soilRange');
    const suhuValue = document.getElementById('suhuValue');
    const soilValue = document.getElementById('soilValue');

    // =========================
    // PRESET MODE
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
        suhuValue.innerText = suhu;
        soilValue.innerText = soil;
    }

    // =========================
    // LOAD STATUS
    // =========================
    function loadStatus() {
        fetch(BASE_URL + 'sensor/getControlStatus')
            .then(res => res.json())
            .then(data => {
                if (!data?.response) return;

                const d = data.response;
                modeSelect.value = d.mode ?? 'auto';
                setSlider(d.batas_suhu, d.batas_soil);
            })
            .catch(console.error);
    }

    // =========================
    // SEND UPDATE
    // =========================
    function sendUpdate() {
        const fd = new FormData();
        fd.append('mode', modeSelect.value);
        fd.append('batas_suhu', suhuRange.value);
        fd.append('batas_soil', soilRange.value);

        fetch(BASE_URL + 'sensor/setControlStatus', {
            method: 'POST',
            body: fd
        })
        .then(() => loadStatus())
        .catch(console.error);
    }

    // =========================
    // EVENT MODE
    // =========================
    modeSelect.addEventListener('change', () => {
        const p = preset[modeSelect.value];
        setSlider(p.suhu, p.soil);
        sendUpdate();
    });

    // =========================
    // EVENT SLIDER
    // =========================
    suhuRange.addEventListener('input', () => suhuValue.innerText = suhuRange.value);
    soilRange.addEventListener('input', () => soilValue.innerText = soilRange.value);

    suhuRange.addEventListener('change', sendUpdate);
    soilRange.addEventListener('change', sendUpdate);

    loadStatus();
});
</script>

</body>
</html>
