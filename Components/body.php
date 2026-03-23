<body>
    <section id="sectionKecil">
      <div class="cover" id="cover">
        <img
          src="<?= htmlspecialchars($setting['foto_depan']) ?>"
          alt="pengantin"
          class="pengantin"
        />
        <p class="gowunbatang-bold">Undangan Pernikahan</p>
        <h1><?= htmlspecialchars($setting['nama_pria']) ?> & <?= htmlspecialchars($setting['nama_wanita']) ?></h1>
        <div class="gowunbatang-bold">
          Yang Terhormat <br />
          <?php if (!empty($_GET['tamu'])): ?>
            <?= htmlspecialchars($_GET['tamu']) ?>
          <?php else: ?>
            Bapak/Ibu/Saudara/I
          <?php endif; ?>
        </div>
        <button class="open gowunbatang-bold" id="open">
          <img src="Assets/icon/envelope-paper-heart.svg" alt="Icon" />
          Buka Undangan
        </button>
      </div>
    </section>
  </body>