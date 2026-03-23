<?php
include 'koneksi.php';

$msg = '';
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM setting WHERE id = 1"));
$galeri_rows = mysqli_query($conn, "SELECT * FROM galeri ORDER BY urutan ASC");
$galeri_list = [];
while ($g = mysqli_fetch_assoc($galeri_rows)) $galeri_list[] = $g;

function uploadFile($input_name, $folder, $allowed) {
    if (empty($_FILES[$input_name]['name'])) return null;
    $file = $_FILES[$input_name];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return false;
    if ($file['size'] > 10 * 1024 * 1024) return false;
    if (!is_dir($folder)) mkdir($folder, 0755, true);
    $filename = uniqid() . '.' . $ext;
    $dest = $folder . '/' . $filename;
    if (move_uploaded_file($file['tmp_name'], $dest)) return $dest;
    return false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = [
        'nama_pria', 'nama_lengkap_pria', 'anak_ke_pria', 'ayah_pria', 'ibu_pria',
        'nama_wanita', 'nama_lengkap_wanita', 'anak_ke_wanita', 'ayah_wanita', 'ibu_wanita',
        'tanggal_akad', 'hari_akad', 'lokasi_akad',
        'tanggal_resepsi', 'hari_resepsi', 'lokasi_resepsi',
        'maps_link',
        'bank1', 'no_rekening1', 'nama_rekening1',
        'bank2', 'no_rekening2', 'nama_rekening2'
    ];

    $sets = [];
    foreach ($fields as $f) {
        $val = mysqli_real_escape_string($conn, $_POST[$f] ?? '');
        $sets[] = "$f = '$val'";
    }

    $musik     = uploadFile('musik',      'Assets/music',  ['mp3','ogg','wav']);
    $foto_depan = uploadFile('foto_depan', 'Assets/images', ['jpg','jpeg','png','webp']);
    $foto_pria  = uploadFile('foto_pria',  'Assets/images', ['jpg','jpeg','png','webp']);
    $foto_wanita= uploadFile('foto_wanita','Assets/images', ['jpg','jpeg','png','webp']);

    if ($musik)      $sets[] = "musik = '"      . mysqli_real_escape_string($conn, $musik)      . "'";
    if ($foto_depan) $sets[] = "foto_depan = '" . mysqli_real_escape_string($conn, $foto_depan) . "'";
    if ($foto_pria)  $sets[] = "foto_pria = '"  . mysqli_real_escape_string($conn, $foto_pria)  . "'";
    if ($foto_wanita)$sets[] = "foto_wanita = '". mysqli_real_escape_string($conn, $foto_wanita). "'";

    $ok = mysqli_query($conn, "UPDATE setting SET " . implode(', ', $sets) . " WHERE id = 1");

    if (!empty($_FILES['galeri']['name'][0])) {
        mysqli_query($conn, "DELETE FROM galeri");
        $urutan = 1;
        foreach ($_FILES['galeri']['name'] as $i => $name) {
            if (empty($name)) continue;
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png','webp'])) continue;
            if ($_FILES['galeri']['size'][$i] > 10 * 1024 * 1024) continue;
            if (!is_dir('Assets/images')) mkdir('Assets/images', 0755, true);
            $dest = 'Assets/images/galeri_' . uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['galeri']['tmp_name'][$i], $dest)) {
                $p = mysqli_real_escape_string($conn, $dest);
                mysqli_query($conn, "INSERT INTO galeri (path, urutan) VALUES ('$p', $urutan)");
                $urutan++;
            }
        }
    }

    if ($ok) {
        $msg = 'success';
        $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM setting WHERE id = 1"));
        $gr = mysqli_query($conn, "SELECT * FROM galeri ORDER BY urutan ASC");
        $galeri_list = [];
        while ($g = mysqli_fetch_assoc($gr)) $galeri_list[] = $g;
    } else {
        $msg = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setting Undangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .card-section { border-left: 4px solid #c0392b; }
        .section-title { font-size: 14px; font-weight: 600; color: #c0392b; text-transform: uppercase; letter-spacing: .5px; }
        .preview-img { width: 90px; height: 90px; object-fit: cover; border-radius: 8px; border: 1px solid #dee2e6; display: block; margin-bottom: 8px; }
        .galeri-wrap { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 10px; }
        .galeri-wrap img { width: 80px; height: 80px; object-fit: cover; border-radius: 6px; border: 1px solid #dee2e6; }
        .btn-save { background: #c0392b; border: none; }
        .btn-save:hover { background: #a93226; }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <h4 class="text-center fw-bold mb-4">⚙️ Setting Undangan Pernikahan</h4>

            <div class="d-flex justify-content-end mb-3 gap-2">
                <a href="/" target="_blank" class="btn btn-outline-secondary btn-sm">👁️ Preview Index</a>
                <a href="/core.php" target="_blank" class="btn btn-outline-secondary btn-sm">👁️ Preview Core</a>
                <a href="/kehadiran.php" target="_blank" class="btn btn-outline-primary btn-sm">📋 Kehadiran</a>
            </div>

            <?php if ($msg === 'success'): ?>
                <div class="alert alert-success text-center">Data berhasil disimpan.</div>
            <?php elseif ($msg === 'error'): ?>
                <div class="alert alert-danger text-center">Gagal menyimpan data.</div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <!-- PENGANTIN PRIA -->
                <div class="card mb-3 card-section">
                    <div class="card-body">
                        <p class="section-title mb-3">Pengantin Pria</p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Panggilan</label>
                                <input type="text" class="form-control" name="nama_pria" value="<?= htmlspecialchars($data['nama_pria']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama_lengkap_pria" value="<?= htmlspecialchars($data['nama_lengkap_pria']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Anak Ke</label>
                                <input type="text" class="form-control" name="anak_ke_pria" value="<?= htmlspecialchars($data['anak_ke_pria']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Nama Ayah</label>
                                <input type="text" class="form-control" name="ayah_pria" value="<?= htmlspecialchars($data['ayah_pria']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Nama Ibu</label>
                                <input type="text" class="form-control" name="ibu_pria" value="<?= htmlspecialchars($data['ibu_pria']) ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PENGANTIN WANITA -->
                <div class="card mb-3 card-section">
                    <div class="card-body">
                        <p class="section-title mb-3">Pengantin Wanita</p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Panggilan</label>
                                <input type="text" class="form-control" name="nama_wanita" value="<?= htmlspecialchars($data['nama_wanita']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama_lengkap_wanita" value="<?= htmlspecialchars($data['nama_lengkap_wanita']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Anak Ke</label>
                                <input type="text" class="form-control" name="anak_ke_wanita" value="<?= htmlspecialchars($data['anak_ke_wanita']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Nama Ayah</label>
                                <input type="text" class="form-control" name="ayah_wanita" value="<?= htmlspecialchars($data['ayah_wanita']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Nama Ibu</label>
                                <input type="text" class="form-control" name="ibu_wanita" value="<?= htmlspecialchars($data['ibu_wanita']) ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- AKAD -->
                <div class="card mb-3 card-section">
                    <div class="card-body">
                        <p class="section-title mb-3">Akad Nikah</p>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Tanggal</label>
                                <input type="date" class="form-control" name="tanggal_akad" value="<?= htmlspecialchars($data['tanggal_akad']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Hari</label>
                                <input type="text" class="form-control" name="hari_akad" value="<?= htmlspecialchars($data['hari_akad']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Lokasi</label>
                                <input type="text" class="form-control" name="lokasi_akad" value="<?= htmlspecialchars($data['lokasi_akad']) ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RESEPSI -->
                <div class="card mb-3 card-section">
                    <div class="card-body">
                        <p class="section-title mb-3">Resepsi Pernikahan</p>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Tanggal</label>
                                <input type="date" class="form-control" name="tanggal_resepsi" value="<?= htmlspecialchars($data['tanggal_resepsi']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Hari</label>
                                <input type="text" class="form-control" name="hari_resepsi" value="<?= htmlspecialchars($data['hari_resepsi']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Lokasi</label>
                                <input type="text" class="form-control" name="lokasi_resepsi" value="<?= htmlspecialchars($data['lokasi_resepsi']) ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MAPS -->
                <div class="card mb-3 card-section">
                    <div class="card-body">
                        <p class="section-title mb-3">Lokasi Maps</p>
                        <label class="form-label">Link Google Maps</label>
                        <input type="text" class="form-control" name="maps_link" value="<?= htmlspecialchars($data['maps_link']) ?>" placeholder="https://maps.app.goo.gl/...">
                    </div>
                </div>

                <!-- REKENING -->
                <div class="card mb-3 card-section">
                    <div class="card-body">
                        <p class="section-title mb-3">Rekening / Hadiah</p>
                        <p class="text-muted small mb-2">Rekening 1</p>
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Jenis Bank</label>
                                <input type="text" class="form-control" name="bank1" value="<?= htmlspecialchars($data['bank1']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">No. Rekening</label>
                                <input type="text" class="form-control" name="no_rekening1" value="<?= htmlspecialchars($data['no_rekening1']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Atas Nama</label>
                                <input type="text" class="form-control" name="nama_rekening1" value="<?= htmlspecialchars($data['nama_rekening1']) ?>">
                            </div>
                        </div>
                        <p class="text-muted small mb-2">Rekening 2</p>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Jenis Bank</label>
                                <input type="text" class="form-control" name="bank2" value="<?= htmlspecialchars($data['bank2']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">No. Rekening</label>
                                <input type="text" class="form-control" name="no_rekening2" value="<?= htmlspecialchars($data['no_rekening2']) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Atas Nama</label>
                                <input type="text" class="form-control" name="nama_rekening2" value="<?= htmlspecialchars($data['nama_rekening2']) ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MUSIK -->
                <div class="card mb-3 card-section">
                    <div class="card-body">
                        <p class="section-title mb-3">Musik</p>
                        <?php if (!empty($data['musik'])): ?>
                            <audio controls class="w-100 mb-2" src="<?= htmlspecialchars($data['musik']) ?>"></audio>
                            <p class="text-muted small mb-2">File saat ini: <?= htmlspecialchars($data['musik']) ?></p>
                        <?php endif; ?>
                        <label class="form-label">Upload Musik Baru (MP3/OGG/WAV, maks 10MB)</label>
                        <input type="file" class="form-control" name="musik" accept=".mp3,.ogg,.wav" id="inputMusik">
                        <audio id="previewMusikBaru" controls class="w-100 mt-2 d-none"></audio>
                    </div>
                </div>

                <!-- FOTO -->
                <div class="card mb-3 card-section">
                    <div class="card-body">
                        <p class="section-title mb-3">Foto</p>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Foto Depan (Cover)</label>
                                <img id="prev_depan" src="<?= htmlspecialchars($data['foto_depan'] ?? '') ?>" class="preview-img <?= empty($data['foto_depan']) ? 'd-none' : '' ?>">
                                <input type="file" class="form-control" name="foto_depan" accept=".jpg,.jpeg,.png,.webp">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Foto Pengantin Pria</label>
                                <img id="prev_pria" src="<?= htmlspecialchars($data['foto_pria'] ?? '') ?>" class="preview-img <?= empty($data['foto_pria']) ? 'd-none' : '' ?>">
                                <input type="file" class="form-control" name="foto_pria" accept=".jpg,.jpeg,.png,.webp">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Foto Pengantin Wanita</label>
                                <img id="prev_wanita" src="<?= htmlspecialchars($data['foto_wanita'] ?? '') ?>" class="preview-img <?= empty($data['foto_wanita']) ? 'd-none' : '' ?>">
                                <input type="file" class="form-control" name="foto_wanita" accept=".jpg,.jpeg,.png,.webp">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- GALERI -->
                <div class="card mb-4 card-section">
                    <div class="card-body">
                        <p class="section-title mb-3">Galeri</p>
                        <?php if (!empty($galeri_list)): ?>
                            <div class="galeri-wrap mb-2" id="galeriSaatIni">
                                <?php foreach ($galeri_list as $g): ?>
                                    <img src="<?= htmlspecialchars($g['path']) ?>" alt="galeri">
                                <?php endforeach; ?>
                            </div>
                            <p class="text-muted small mb-2">Upload baru akan mengganti semua foto galeri yang ada.</p>
                        <?php endif; ?>
                        <label class="form-label">Upload Foto Galeri (bisa pilih banyak)</label>
                        <input type="file" class="form-control" name="galeri[]" accept=".jpg,.jpeg,.png,.webp" multiple id="inputGaleri">
                        <div class="galeri-wrap mt-2" id="previewGaleriBaru"></div>
                    </div>
                </div>

                <button type="submit" class="btn btn-save btn-danger w-100 py-2 fs-5">Simpan Setting</button>
                <div class="d-flex gap-2 mt-2">
                    <a href="/" target="_blank" class="btn btn-outline-secondary w-50">👁️ Preview Index</a>
                    <a href="/core.php" target="_blank" class="btn btn-outline-secondary w-50">👁️ Preview Core</a>
                </div>

                <!-- SHARE LINK -->
                <div class="card mt-4 card-section">
                    <div class="card-body">
                        <p class="section-title mb-3">Bagikan Undangan</p>
                        <div class="row g-3">

                            <!-- Undangan Semua -->
                            <div class="col-12 col-md-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <p class="fw-semibold mb-1" style="font-size:13px;">🌐 Undangan Umum</p>
                                    <p class="text-muted mb-2" style="font-size:12px;">Untuk semua orang, tanpa nama tamu.</p>
                                    <div class="input-group input-group-sm mb-2">
                                        <input type="text" id="linkUmum" class="form-control bg-light" readonly>
                                        <button class="btn btn-outline-secondary" type="button" onclick="copyUmum()">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                                        </button>
                                    </div>
                                    <a id="btnWAUmum" href="#" target="_blank" class="btn btn-success btn-sm w-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16" class="me-1"><path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/></svg>
                                        Kirim via WhatsApp
                                    </a>
                                </div>
                            </div>

                            <!-- Undangan Khusus -->
                            <div class="col-12 col-md-6">
                                <div class="border rounded-3 p-3 h-100">
                                    <p class="fw-semibold mb-1" style="font-size:13px;">👤 Undangan Khusus</p>
                                    <p class="text-muted mb-2" style="font-size:12px;">Dengan nama tamu personal.</p>
                                    <input type="text" id="inputTamu" class="form-control form-control-sm mb-2" placeholder="Contoh: Bapak Hendra">
                                    <div class="input-group input-group-sm mb-2">
                                        <input type="text" id="linkKhusus" class="form-control bg-light" readonly placeholder="Isi nama tamu lalu klik Buat">
                                        <button class="btn btn-outline-secondary" type="button" onclick="copyKhusus()">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                                        </button>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-outline-secondary btn-sm w-50" type="button" onclick="generateKhusus()">Buat Link</button>
                                        <a id="btnWAKhusus" href="#" target="_blank" class="btn btn-success btn-sm w-50">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16" class="me-1"><path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/></svg>
                                            Kirim WA
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Preview foto
    function bindImagePreview(inputName, previewId) {
        const input = document.querySelector(`[name="${inputName}"]`);
        if (!input) return;
        input.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.getElementById(previewId);
                img.src = e.target.result;
                img.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    }

    // Preview musik
    document.getElementById('inputMusik').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const audio = document.getElementById('previewMusikBaru');
        audio.src = URL.createObjectURL(file);
        audio.classList.remove('d-none');
    });

    // Preview galeri
    document.getElementById('inputGaleri').addEventListener('change', function () {
        const container = document.getElementById('previewGaleriBaru');
        container.innerHTML = '';
        Array.from(this.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.createElement('img');
                img.src = e.target.result;
                container.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    });

    bindImagePreview('foto_depan', 'prev_depan');
    bindImagePreview('foto_pria',  'prev_pria');
    bindImagePreview('foto_wanita','prev_wanita');

    // Share links
    const base = window.location.origin + '/';
    const mempelai = '<?= addslashes($data['nama_pria'] . ' & ' . $data['nama_wanita']) ?>';
    const svgCopy = `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>`;

    document.getElementById('linkUmum').value = base;
    document.getElementById('btnWAUmum').href = 'https://wa.me/?text=' + encodeURIComponent(
        'Assalamu\'alaikum \uD83D\uDE4F\n\nBersama rahmat Allah SWT, kami ' + mempelai + ' mengundang Anda untuk hadir di pernikahan kami.\n\nSilakan buka undangan di:\n' + base
    );

    function copyUmum() {
        navigator.clipboard.writeText(base).then(() => {
            const btn = document.querySelector('[onclick="copyUmum()"]');
            btn.innerHTML = '✅';
            setTimeout(() => btn.innerHTML = svgCopy, 2000);
        });
    }

    function generateKhusus() {
        const tamu = document.getElementById('inputTamu').value.trim();
        if (!tamu) { document.getElementById('inputTamu').focus(); return; }
        const link = base + '?tamu=' + encodeURIComponent(tamu);
        document.getElementById('linkKhusus').value = link;
        document.getElementById('btnWAKhusus').href = 'https://wa.me/?text=' + encodeURIComponent(
            'Assalamu\'alaikum, ' + tamu + ' \uD83D\uDE4F\n\nBersama rahmat Allah SWT, kami ' + mempelai + ' mengundang Anda untuk hadir di pernikahan kami.\n\nSilakan buka undangan di:\n' + link
        );
    }

    function copyKhusus() {
        const val = document.getElementById('linkKhusus').value;
        if (!val) return;
        navigator.clipboard.writeText(val).then(() => {
            const btn = document.querySelector('[onclick="copyKhusus()"]');
            btn.innerHTML = '✅';
            setTimeout(() => btn.innerHTML = svgCopy, 2000);
        });
    }

    document.getElementById('inputTamu').addEventListener('keydown', e => {
        if (e.key === 'Enter') { e.preventDefault(); generateKhusus(); }
    });
</script>
</body>
</html>
