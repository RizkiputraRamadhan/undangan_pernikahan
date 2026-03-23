<?php
include 'koneksi.php';

$filter = $_GET['filter'] ?? 'semua';
$search = $_GET['search'] ?? '';

$where = "WHERE 1=1";
if ($filter === 'Hadir' || $filter === 'Tidak Hadir') {
    $f = mysqli_real_escape_string($conn, $filter);
    $where .= " AND kehadiran = '$f'";
}
if (!empty($search)) {
    $s = mysqli_real_escape_string($conn, $search);
    $where .= " AND nama LIKE '%$s%'";
}

$result = mysqli_query($conn, "SELECT * FROM rsvp $where ORDER BY created_at DESC");
$total  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM rsvp"))['c'];
$hadir  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM rsvp WHERE kehadiran='Hadir'"))['c'];
$tidak  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM rsvp WHERE kehadiran='Tidak Hadir'"))['c'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kehadiran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; font-size: 14px; }
        .stat-card { border-radius: 12px; padding: 14px 10px; text-align: center; }
        .stat-card .num { font-size: 2rem; font-weight: 700; line-height: 1; }
        .stat-card .lbl { font-size: 12px; color: #888; margin-top: 4px; }
        .rsvp-card { background: #fff; border-radius: 12px; padding: 14px; margin-bottom: 10px; box-shadow: 0 1px 4px rgba(0,0,0,.07); }
        .rsvp-card .nama { font-weight: 600; font-size: 15px; }
        .rsvp-card .ucapan { color: #555; font-size: 13px; margin-top: 4px; }
        .rsvp-card .waktu { color: #aaa; font-size: 11px; margin-top: 6px; }
        .badge-hadir { background: #198754; font-size: 11px; }
        .badge-tidak { background: #dc3545; font-size: 11px; }
        .sticky-header { position: sticky; top: 0; background: #f0f2f5; z-index: 10; padding: 12px 0 8px; }
    </style>
</head>
<body>
<div class="container py-3" style="max-width:600px;">

    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="fw-bold mb-0">📋 Kehadiran & Ucapan</h6>
        <a href="/setting.php" class="btn btn-outline-secondary btn-sm">⚙️ Setting</a>
    </div>

    <!-- Statistik -->
    <div class="row g-2 mb-3">
        <div class="col-4">
            <div class="stat-card bg-white shadow-sm">
                <div class="num text-primary"><?= $total ?></div>
                <div class="lbl">Total</div>
            </div>
        </div>
        <div class="col-4">
            <div class="stat-card bg-white shadow-sm">
                <div class="num text-success"><?= $hadir ?></div>
                <div class="lbl">Hadir</div>
            </div>
        </div>
        <div class="col-4">
            <div class="stat-card bg-white shadow-sm">
                <div class="num text-danger"><?= $tidak ?></div>
                <div class="lbl">Tidak Hadir</div>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="sticky-header">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama..." value="<?= htmlspecialchars($search) ?>">
            <select name="filter" class="form-select form-select-sm" style="width:130px; flex-shrink:0;">
                <option value="semua"      <?= $filter==='semua'        ? 'selected':'' ?>>Semua</option>
                <option value="Hadir"      <?= $filter==='Hadir'        ? 'selected':'' ?>>Hadir</option>
                <option value="Tidak Hadir"<?= $filter==='Tidak Hadir'  ? 'selected':'' ?>>Tidak Hadir</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm px-3">Cari</button>
        </form>
        <?php if (!empty($search) || $filter !== 'semua'): ?>
            <a href="kehadiran.php" class="btn btn-link btn-sm p-0 mt-1 text-muted">Reset filter</a>
        <?php endif; ?>
    </div>

    <!-- List -->
    <?php $no = 0; while ($row = mysqli_fetch_assoc($result)):  $no++; ?>
    <div class="rsvp-card">
        <div class="d-flex justify-content-between align-items-start">
            <span class="nama"><?= htmlspecialchars($row['nama']) ?></span>
            <span class="badge <?= $row['kehadiran']==='Hadir' ? 'badge-hadir' : 'badge-tidak' ?> ms-2 flex-shrink-0">
                <?= $row['kehadiran'] ?>
            </span>
        </div>
        <div class="ucapan"><?= nl2br(htmlspecialchars($row['ucapan'])) ?></div>
        <div class="waktu"><?= date('d M Y, H:i', strtotime($row['created_at'])) ?></div>
    </div>
    <?php endwhile; ?>

    <?php if ($no === 0): ?>
    <div class="text-center text-muted py-5">Belum ada data.</div>
    <?php endif; ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
