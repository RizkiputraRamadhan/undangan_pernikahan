<body>
    <audio id="myAudio" autoplay loop>
      <source src="Assets/music/musik.mp3" type="audio/mpeg" />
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
          src="Assets/images/Pengantin.jpg"
          alt="pengantin"
          class="pengantin"
        />
        <p class="gowunbatang-bold">The Wedding Of</p>
        <h1><?= htmlspecialchars($setting['nama_pria']) ?> & <?= htmlspecialchars($setting['nama_wanita']) ?></h1>
        <p class="gowunbatang-bold"><?= date('d . m . Y', strtotime($setting['tanggal_akad'])) ?></p>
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
            src="Assets/images/pengantin pria.jpg"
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
            src="Assets/images/pengantin wanita.jpeg"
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
          src="<?= htmlspecialchars($setting['maps_embed']) ?>"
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
          <div class="mySlide">
            <img src="Assets/images/Pengantin.jpg" alt="pengantin" />
          </div>
          <div class="mySlide">
            <img src="Assets/images/pengantin pria.jpg" alt="pengantin" />
          </div>
          <div class="mySlide">
            <img src="Assets/images/pengantin wanita.jpeg" alt="pengantin" />
          </div>
          <a class="prev" onclick="plusSlide(-1)">&#10094;</a>
          <a class="next" onclick="plusSlide(1)">&#10095;</a>
        </div>
        
      </div>
      <div class="rsvp">
        <h1 class="appear">RSVP & Ucapan</h1>
        <form id="rsvpForm" class="appear">
          <label for="name" style="font-size: 20px">Nama:</label>
          <input type="text" id="name" name="name" required />

          <div>
            <p class="confirm">Konfirmasi Kehadiran:</p>

            <div class="radio-box">
              <div class="radio-container">
                <input
                  type="radio"
                  id="yes"
                  name="attendance"
                  value="Hadir"
                  required
                />
                <label for="yes">Hadir</label>
              </div>

              <div class="radio-container">
                <input
                  type="radio"
                  id="no"
                  name="attendance"
                  value="Tidak Hadir"
                  required
                />
                <label for="no">Tidak Hadir</label>
              </div>
            </div>
          </div>

          <label for="message" style="font-size: 20px">Ucapan/Doa:</label>
          <textarea id="message" name="message" rows="4" required></textarea>

          <button type="submit">Kirim</button>

          <h2>Daftar Kehadiran & Ucapan</h2>
          <div id="submittedData"></div>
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
          <div class="bank">
            <img src="Assets/icon/Logo-Bank-BRI.png" alt="bri" />
             <p>
              <?= htmlspecialchars($setting['no_rekening']) ?> <br />
              A/N: <?= htmlspecialchars($setting['nama_rekening']) ?>
            </p>
          </div>
        </div>
      </div>
      <div class="penutup" id="penutup">
        <img
          src="Assets/images/Pengantin.jpg"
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