<body>
    <style>
        @media (min-width: 768px) {
            #sectionBesar {
                background-image: url('<?= htmlspecialchars($setting['foto_depan']) ?>');
            }
        }
    </style>
    <audio id="myAudio" autoplay loop>
      <source src="<?= htmlspecialchars($setting['musik']) ?>" type="audio/mpeg" />
    </audio>
    <button id="playButton" class="moon-button"></button>
    <section id="sectionBesar">
      <div class="pembungkus">
        <p>THE WEDDING OF</p>
        <h1><?= htmlspecialchars($setting['nama_pria']) ?> & <?= htmlspecialchars($setting['nama_wanita']) ?></h1>
        <p><?= date('d . m . Y', strtotime($setting['tanggal_akad'])) ?></p>
      </div>
    </section>
    <section id="sectionKecil">
      <div class="cover" id="cover">
        <img
          src="<?= htmlspecialchars($setting['foto_depan']) ?>"
          alt="pengantin"
          class="pengantin"
        />
        <p class="gowunbatang-bold">The Wedding Of</p>
        <h1><?= htmlspecialchars($setting['nama_pria']) ?> & <?= htmlspecialchars($setting['nama_wanita']) ?></h1>
        <p class="gowunbatang-bold"><?= date('d . m . Y', strtotime($setting['tanggal_akad'])) ?></p>
        <?php if (!empty($_GET['tamu'])): ?>
        <div class="gowunbatang-bold" style="margin-top:12px; font-size:15px;">
          Kepada Yth.<br><?= htmlspecialchars($_GET['tamu']) ?>
        </div>
        <?php endif; ?>
      </div>
      <div class="ayat">
        <p class="gowunbatang-bold judul appear">Surah Ar-Rum Ayat 21</p>
        <div class="arab appear">
          <p>
            وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُمْ مِنْ أَنْفُسِكُمْ أَزْوَاجًا
            لِتَسْكُنُوا إِلَيْهَا وَجَعَلَ بَيْنَكُمْ مَوَدَّةً وَرَحْمَةً ۚ
            إِنَّ فِي ذَٰلِكَ لَآيَاتٍ لِقَوْمٍ يَتَفَكَّرُونَ
          </p>
        </div>
        <div class="translation appear">
          <p>
            "Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan
            pasangan-pasangan untukmu dari jenismu sendiri agar kamu cenderung
            dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa
            kasih dan sayang. Sesungguhnya pada yang demikian itu benar-benar
            terdapat tanda-tanda bagi kaum yang berpikir."
          </p>
        </div>
      </div>
      <div class="mempelai">
        <img
          src="Assets/images/bismillah.png"
          alt="Bismillah"
          class="appear"
        />
        <p class="appear">Assalamu'alaikum Warahmatullaahi Wabarakaatuh</p>
        <p class="desk appear">
          Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan.
          Ya Allah semoga ridho-Mu tercurah mengiringi pernikahan kami.
        </p>
        <div class="pengantin-pria appear">
          <img
            src="<?= htmlspecialchars($setting['foto_pria']) ?>"
            alt="pengantin pria"
            class="foto"
          />
          <h1><?= htmlspecialchars($setting['nama_pria']) ?></h1>
          <h3><?= htmlspecialchars($setting['nama_lengkap_pria']) ?></h3>
          <p>
            Putra Ke <?= htmlspecialchars($setting['anak_ke_pria']) ?> Dari <br />
            Bapak <?= htmlspecialchars($setting['ayah_pria']) ?> <br />
            Dan Ibu <?= htmlspecialchars($setting['ibu_pria']) ?>
          </p>
          
        </div>
        <div class="dan appear">---- & ----</div>
        <div class="pengantin-wanita appear">
          <img
            src="<?= htmlspecialchars($setting['foto_wanita']) ?>"
            alt="pengantin wanita"
            class="foto"
          />
          <h1><?= htmlspecialchars($setting['nama_wanita']) ?></h1>
          <h3><?= htmlspecialchars($setting['nama_lengkap_wanita']) ?></h3>
          <p>
            Putri Ke <?= htmlspecialchars($setting['anak_ke_wanita']) ?> Dari <br />
            Bapak <?= htmlspecialchars($setting['ayah_wanita']) ?> <br />
            Dan Ibu <?= htmlspecialchars($setting['ibu_wanita']) ?>
          </p>
          
        </div>
      </div>
      <div class="acara">
        <div class="akad appear">
          <p class="judul">Akad Nikah</p>
          <div class="tanggal">
            <p class="angka"><?= date('d', strtotime($setting['tanggal_akad'])) ?></p>
            <p class="teks">
              <?= htmlspecialchars($setting['hari_akad']) ?> <br />
              <?= date('F', strtotime($setting['tanggal_akad'])) ?> <br />
              <?= date('Y', strtotime($setting['tanggal_akad'])) ?>
            </p>
          </div>
          <p class="garis">------------------</p>
          <p class="Lokasi">
            Lokasi Acara : <br />
            <?= htmlspecialchars($setting['lokasi_akad']) ?>
          </p>
        </div>
        <div class="resepsi appear">
          <p class="judul">Resepsi Pernikahan</p>
          <div class="tanggal">
            <p class="angka"><?= date('d', strtotime($setting['tanggal_resepsi'])) ?></p>
            <p class="teks">
              <?= htmlspecialchars($setting['hari_resepsi']) ?> <br />
              <?= date('F', strtotime($setting['tanggal_resepsi'])) ?> <br />
              <?= date('Y', strtotime($setting['tanggal_resepsi'])) ?>
            </p>
          </div>
          <p class="garis">------------------</p>
          <p class="Lokasi">
            Lokasi Acara : <br />
            <?= htmlspecialchars($setting['lokasi_resepsi']) ?>
          </p>
        </div>
        <div class="countdown appear">
          <h1>Hitung Mundur</h1>
          <div class="flipdown-container">
            <div
              id="flipdown"
              class="flipdown"
              style="text-align: center"
            ></div>
          </div>
        </div>
      </div>
      <div class="lokasi">
        <h1 class="appear">Lokasi Acara</h1>
        <p class="appear"><?= htmlspecialchars($setting['lokasi_akad']) ?></p>
        <iframe
          src="https://maps.google.com/maps?q=<?= urlencode($setting['lokasi_akad']) ?>&output=embed&hl=id"
          style="border: 0"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          class="maps appear"
        ></iframe>
        <a
          href="<?= htmlspecialchars($setting['maps_link']) ?>"
          target="_blank"
          class="lihatPeta appear"
          >Lihat Lokasi Acara</a
        >
      </div>
      <div class="galeri">
        <h1 class="appear">--- Galeri ---</h1>
        <div class="img-container appear">
          <?php foreach ($galeri_list as $path): ?>
          <div class="mySlide">
            <img src="<?= htmlspecialchars($path) ?>" alt="galeri" />
          </div>
          <?php endforeach; ?>
          <a class="prev" onclick="plusSlide(-1)">&#10094;</a>
          <a class="next" onclick="plusSlide(1)">&#10095;</a>
        </div>
      </div>
      <div class="rsvp">
        <h1 class="appear">RSVP & Ucapan</h1>
        <form id="rsvpForm" class="appear">
          <label for="name" style="font-size: 20px">Nama:</label>
          <input type="text" id="name" name="nama" required />

          <div>
            <p class="confirm">Konfirmasi Kehadiran:</p>
            <div class="radio-box">
              <div class="radio-container">
                <input type="radio" id="yes" name="kehadiran" value="Hadir" required />
                <label for="yes">Hadir</label>
              </div>
              <div class="radio-container">
                <input type="radio" id="no" name="kehadiran" value="Tidak Hadir" required />
                <label for="no">Tidak Hadir</label>
              </div>
            </div>
          </div>

          <label for="message" style="font-size: 20px">Ucapan/Doa:</label>
          <textarea id="message" name="ucapan" rows="4" required></textarea>

          <div id="rsvpMsg" style="display:none; font-size:15px; padding:8px 15px; border-radius:8px;"></div>
          <button type="submit">Kirim</button>
        </form>
      </div>
      <div class="hadiah">
        <h1 class="appear">-- Hadiah Pernikahan --</h1>
        <p class="appear">
          Doa Restu Anda merupakan karunia yang sangat berarti bagi kami. Dan
          jika memberi adalah ungkapan tanda kasih Anda, Anda dapat memberi kado
          secara cashless.
        </p>
        <div class="card appear">
          <div class="bank" style="flex-direction:column; gap:6px; padding:15px 0;">
            <p style="font-size:22px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:var(--primary);"><?= htmlspecialchars($setting['bank1']) ?></p>
            <div style="display:flex; align-items:center; justify-content:center; gap:10px;">
              <p style="font-size:22px; font-weight:700; letter-spacing:1px; color:var(--primary);" id="rek1"><?= htmlspecialchars($setting['no_rekening1']) ?></p>
              <button type="button" onclick="copyRek('rek1', this)" style="background: #574F4F; border:1px solid var(--primary); border-radius:5px; padding:3px 8px; cursor:pointer; font-size:5px !important; color:var(--primary); width:auto;"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-copy-icon lucide-copy"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg></button>
            </div>
            <p style="font-size:15px; color:var(--primary);">A/N: <?= htmlspecialchars($setting['nama_rekening1']) ?></p>
          </div>
          <div class="atau">— Atau —</div>
          <div class="bank" style="flex-direction:column; gap:6px; padding:15px 0;">
            <p style="font-size:22px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:var(--primary);"><?= htmlspecialchars($setting['bank2']) ?></p>
            <div style="display:flex; align-items:center; justify-content:center; gap:10px;">
              <p style="font-size:22px; font-weight:700; letter-spacing:1px; color:var(--primary);" id="rek2"><?= htmlspecialchars($setting['no_rekening2']) ?></p>
              <button type="button" onclick="copyRek('rek2', this)" style="background: #574F4F; border:1px solid var(--primary); border-radius:5px; padding:3px 8px; cursor:pointer; font-size:5px !important; color:var(--primary); width:auto;"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-copy-icon lucide-copy"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg></button>
            </div>
            <p style="font-size:15px; color:var(--primary);">A/N: <?= htmlspecialchars($setting['nama_rekening2']) ?></p>
          </div>
        </div>
      </div>
      <div class="penutup" id="penutup">
        <img
          src="<?= htmlspecialchars($setting['foto_depan']) ?>"
          alt="pengantin"
          class="pengantin"
        />
        <p class="gowunbatang-bold">
          Ungkapan terima kasih yang tulus dari kami apabila
          Bapak/Ibu/Teman-teman berkenan hadir dan memberikan do’a restu.
        </p>
        <p>Wassalamualaikum Warahmatullahi Wabarakatuh</p>
        <p class="garis">--------------</p>
        <p class="gowunbatang-bold">Turut berbahagia, segenap keluarga besar</p>
        <h1><?= htmlspecialchars($setting['nama_pria']) ?> & <?= htmlspecialchars($setting['nama_wanita']) ?></h1>
      </div>
    </section>
  </body>