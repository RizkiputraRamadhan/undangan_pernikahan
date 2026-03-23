<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?php
        $title = 'Undangan Pernikahan - ' . $setting['nama_pria'] . ' & ' . $setting['nama_wanita'];
        $desc  = 'Dengan penuh kebahagiaan, kami mengundang Bapak/Ibu/Saudara/i untuk hadir di pernikahan ' . $setting['nama_pria'] . ' & ' . $setting['nama_wanita'] . ' pada ' . date('d F Y', strtotime($setting['tanggal_akad'])) . '.';
        $image = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/' . ltrim($setting['foto_depan'], '/');
        $url   = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/core.php';
    ?>
    <title><?= htmlspecialchars($title) ?></title>

    <!-- Open Graph / WhatsApp / Facebook -->
    <meta property="og:type"        content="website" />
    <meta property="og:url"         content="<?= htmlspecialchars($url) ?>" />
    <meta property="og:title"       content="<?= htmlspecialchars($title) ?>" />
    <meta property="og:description" content="<?= htmlspecialchars($desc) ?>" />
    <meta property="og:image"       content="<?= htmlspecialchars($image) ?>" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height"content="630" />
    <meta property="og:locale"      content="id_ID" />

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image" />
    <meta name="twitter:title"       content="<?= htmlspecialchars($title) ?>" />
    <meta name="twitter:description" content="<?= htmlspecialchars($desc) ?>" />
    <meta name="twitter:image"       content="<?= htmlspecialchars($image) ?>" />

    <link rel="icon" type="image/svg" href="Assets/icon/logo.svg">
    <link rel="stylesheet" href="Assets/css/aside_style.css" />
    <link rel="stylesheet" href="Components/flipdown-master/src/flipdown.css" />
    <script src="Components/flipdown-master/src/flipdown.js"></script>
</head>