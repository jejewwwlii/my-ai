  <div class="title-section">
    <h1>About Us</h1>
    <p>Mengenal lebih dalam tentang Unit Pengembangan Spiritualitas (UPS)</p>
  </div>

  <section id="about" class="section">
    <div class="content-container">
      <h2 class="text-center mb-4">Unit Pengembangan Spiritualitas</h2>
      <p class="text-center">
        Unit Pengembangan Spiritual (UPS) adalah wadah pembinaan kerohanian
        mahasiswa, dosen, dan staf untuk bertumbuh dalam iman, karakter, dan
        pelayanan.
      </p>

      <div class="grid-2">
        <div class="card text-center">
          <i class="fas fa-heart fa-2x text-primary mb-3"></i>
          <h4>Visi</h4>
          <p>
            Menjadi pusat pengembangan spiritualitas yang membentuk insan
            Ukridian untuk hidup beriman, mengasihi, dan berdampak melalui
            nilai-nilai LEAD.
          </p>
        </div>
        <div class="card text-center">
          <i class="fas fa-bullseye fa-2x text-primary mb-3"></i>
          <h4>Misi</h4>
          <ul>
            <li>
              Menanamkan dan menghidupi nilai-nilai LEAD dalam kehidupan
              spiritual sivitas akademika.
            </li>
            <li>
              Menyediakan ruang pembinaan rohani yang kontekstual, reflektif,
              dan transformatif.
            </li>
            <li>
              Mendorong pertumbuhan iman pribadi yang mendalam dan konsisten.
            </li>
            <li>
              Membina kepemimpinan spiritual yang melayani dengan kasih dan
              integritas.
            </li>
            <li>
              Mengintegrasikan nilai iman dalam proses berpikir, belajar, dan
              berkarya.
            </li>
          </ul>
        </div>
        <div class="card text-center">
          <i class="fas fa-users fa-2x text-primary mb-3"></i>
          <h4>Tujuan</h4>
          <ul>
            <li>
              Menumbuhkan spiritualitas yang penuh kasih dan ketulusan
              <em>(Loving)</em>
            </li>
            <li>
              Membentuk cara pandang yang tercerahkan oleh iman dan hikmat
              <em>(Enlightening)</em>
            </li>
            <li>
              Mendorong pertumbuhan rohani yang berkelanjutan dan relevan
              <em>(Advance)</em>
            </li>
            <li>
              Membina keteguhan dan ketekunan dalam panggilan hidup
              <em>(Determined)</em>
            </li>
            <li>
              Menghasilkan pribadi-pribadi yang berdampak melalui kesaksian
              hidup yang otentik.
            </li>
          </ul>
        </div>
      </div>

      <!-- Struktur Organisasi -->
      <section class="ab-section light">
        <div class="ab-container">
          <h2 class="text-center mb-2">Struktur Organisasi</h2>
          <p class="text-center text-muted mb-5">
            Struktur kepengurusan Unit Pengembangan Spiritualitas
          </p>

          <div class="org-card mb-5">
            <div class="row text-center justify-content-center">
                <?php foreach ($struktur as $s): ?>
                    <div class="col-md-6 mb-4">
                        <div class="person-card">
                            <div class="avatar">
                               <img src="<?= BASE_URL ?>assets/<?= $s['foto']; ?>" class="avatar-img">
                            </div>
                            <h5><?= htmlspecialchars($s['nama']); ?></h5>
                            <p class="text-muted"><?= htmlspecialchars($s['role']); ?></p>

                            <?php if ($s['jenis'] == 'pimpinan'): ?>
                                <span class="badge badge-pimpinan">Pimpinan</span>
                            <?php else: ?>
                                <span class="badge badge-anggota">Anggota</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
          </div>

          <div class="row">
            <!-- VOXA -->
            <div class="col-md-6 mb-4">
              <div class="org-card h-100">
                <div class="d-flex align-items-center mb-3">
                  <img src="<?= BASE_URL ?>assets/img/logoVOXA.png" alt="Logo Voxa" class="unit-logo">
                  <div>
                    <h5 class="mb-0">Voxa</h5>
                    <small class="text-muted">Paduan Suara</small>
                  </div>
                </div>
                <ul class="list-unstyled">
                  <li><strong>Ketua:</strong> Risman Felik Sianipar</li>
                  <li><strong>Wakil Ketua:</strong> Dorothea Oktaviani Ndraha</li>
                  <li><strong>Sekretaris:</strong> Trifeyna Anjanique Lase</li>
                  <li><strong>Bendahara:</strong> Michelle Lie</li>
                </ul>
                <a href="<?= BASE_URL ?>user/voxa" class="btn btn-light btn-sm w-100">
                  Lihat Detail VOXA
                </a>
              </div>
            </div>

            <!-- PM -->
            <div class="col-md-6 mb-4">
              <div class="org-card h-100">
                <div class="d-flex align-items-center mb-3">
                  <img src="<?= BASE_URL ?>assets/img/LogoPM.png" alt="Logo PM" class="unit-logo">
                  <div>
                    <h5 class="mb-0">Persekutuan Mahasiswa</h5>
                    <small class="text-muted">Komunitas Mahasiswa</small>
                  </div>
                </div>
                <ul class="list-unstyled">
                  <li><strong>Ketua:</strong> Fernanda Revalina Yaputra</li>
                  <li><strong>Sekretaris:</strong> Kezia Nathania Angelina</li>
                  <li><strong>Bendahara:</strong> Rafael Fernando</li>
                </ul>
                <a href="<?= BASE_URL ?>user/pm" class="btn btn-light btn-sm w-100">
                  Lihat Detail PM
                </a>
              </div>
            </div>
          </div>

        </div>
      </section>
    
      <!-- Contact -->
      <section class="contact-section">
        <h2>Lokasi & Kontak</h2>
        <p>Informasi lokasi kampus dan cara menghubungi kami</p>

        <div class="contact-grid">
          <div class="card">
            <h4><i class="fa-solid fa-location-dot"></i> Lokasi Kampus</h4>
            <div class="content">
              <p>
                <strong>Alamat Lengkap</strong><br />
                Jl. Tanjung Duren Raya No.4<br />
                Tj. Duren Utara<br />
                Kec. Grogol Petamburan<br />
                Kota Jakarta Barat<br />
                Daerah Khusus Ibukota Jakarta
              </p>

              <p>
                <strong>Ruangan UPS</strong><br />
                Gedung E, Lantai 2<br />
              </p>
            </div>
          </div>

          <div class="card">
            <h4><i class="fa-solid fa-clock"></i> Jam Operasional</h4>
            <table class="jam-table">
              <tr>
                <td>Senin - Jumat</td>
                <td>08:00 - 17:00</td>
              </tr>
              <tr>
                <td>Ibadah Kampus 1 (Senin)</td>
                <td>11:00 - 12:00</td>
              </tr>
              <tr>
                <td>Ibadah Kampus 2 (Jumat)</td>
                <td>11:00 - 11:00</td>
              </tr>
            </table>
            <p class="note">
              Kegiatan Spiritualitas dapat dilihat pada menu Calendar
            </p>
          </div>

          <div class="card">
            <h4><i class="fa-solid fa-circle-info"></i> Informasi Kontak</h4>
            <ul class="kontak-list">
              <!-- <li>
                <i class="fa-solid fa-phone"></i>
                <div>
                  <span>+62000000</span>
                  <span class="small">Telepon Kantor</span>
                </div>
              </li> -->
              <li>
                <i class="fa-solid fa-envelope"></i>
                <div>
                  <span>ups@ukrida.ac.id</span>
                  <span class="small">Email Resmi</span>
                </div>
              </li>
              <li>
                <i class="fa-brands fa-instagram"></i>
                <div>
                  <span>@upsukrida</span>
                  <span class="small">Instagram</span>
                </div>
              </li>
            </ul>
          </div>

          <div class="card map-card">
            <h4><i class="fa-solid fa-map"></i> Peta Lokasi</h4>
            <div class="map-container">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.688008644518!2d106.78588957478274!3d-6.172510660486706!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f6595544bf4d%3A0x474545535294fa8a!2sUniversitas%20Kristen%20Krida%20Wacana%2C%20Kampus%20I!5e0!3m2!1sid!2sid!4v1748202754971!5m2!1sid!2sid"
                allowfullscreen=""
                loading="lazy"
              ></iframe>
            </div>
          </div>
        </div>
      </section>
      
    </div>
  </section>
