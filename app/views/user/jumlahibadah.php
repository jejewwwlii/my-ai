<div class="ti-jumlah-ibadah-container">

  <!-- Header -->
  <div class="ti-header">
    <button class="ti-back-btn">← Kembali</button>
    <h1>Jumlah Ibadah</h1>
    <p>Rekap kehadiran ibadah dan aktivitas spiritual</p>
  </div>

  <!-- User Card -->
  <div class="ti-user-card">
    <div class="ti-user-info">
      <div class="ti-avatar"></div>
      <div>
        <h3>John Doe</h3>
        <p>NIM: 2021001234</p>
        <p>Semester 6</p>
      </div>
    </div>
    <div class="ti-total-ibadah">
      <span>23</span>
      <p>Total Ibadah</p>
    </div>
  </div>

  <!-- Ibadah Cards -->
  <div class="ti-ibadah-cards">

    <div class="ti-card ti-success">
      <h4>Ibadah Wajib <span class="ti-status">Tercapai</span></h4>
      <p>IPMB, Natal, dan Paskah</p>
      <div class="ti-stats">
        <strong>3/3</strong>
        <span class="ti-persen ti-green">100%</span>
      </div>
      <div class="ti-progress"><div style="width:100%"></div></div>
      <small>Target: 3 ibadah per semester</small>
    </div>

    <div class="ti-card ti-warning">
      <h4>Ibadah Sivitas <span class="ti-status">Hampir Tercapai</span></h4>
      <p>Ibadah bersama sivitas akademika</p>
      <div class="ti-stats">
        <strong>8/10</strong>
        <span class="ti-persen ti-orange">80%</span>
      </div>
      <div class="ti-progress"><div style="width:80%"></div></div>
      <small>Target: 10 ibadah per semester</small>
    </div>

    <div class="ti-card ti-success">
      <h4>Ibadah PM <span class="ti-status">Tercapai</span></h4>
      <p>Persekutuan Mahasiswa</p>
      <div class="ti-stats">
        <strong>12/10</strong>
        <span class="ti-persen ti-green">120%</span>
      </div>
      <div class="ti-progress"><div style="width:100%"></div></div>
      <small>Target: 10 ibadah per semester</small>
    </div>

  </div>
</div>

<!-- Aktivitas Terbaru -->
 <div class="ti-container">
<div class="ti-section ti-activity-box">
  <h3><i class="fas fa-clock"></i> Aktivitas Terbaru</h3>
  <p class="ti-subtext">Riwayat kehadiran ibadah dalam 30 hari terakhir</p>

  <div class="ti-activity-list">
    <div class="ti-activity-item">
      <span class="ti-dot ti-blue"></span>
      <div class="ti-activity-info">
        <strong>Ibadah Minggu Voxa</strong>
        <small>15 Desember 2024, 09:00</small>
      </div>
      <span class="ti-status hadir">Hadir</span>
    </div>

    <div class="ti-activity-item">
      <span class="ti-dot ti-gold"></span>
      <div class="ti-activity-info">
        <strong>Persekutuan PM</strong>
        <small>12 Desember 2024, 19:00</small>
      </div>
      <span class="ti-status hadir">Hadir</span>
    </div>

    <div class="ti-activity-item">
      <span class="ti-dot ti-gold"></span>
      <div class="ti-activity-info">
        <strong>Ibadah Sivitas</strong>
        <small>10 Desember 2024, 10:00</small>
      </div>
      <span class="ti-status hadir">Hadir</span>
    </div>

    <div class="ti-activity-item">
      <span class="ti-dot ti-gray"></span>
      <div class="ti-activity-info">
        <strong>Bible Study PM</strong>
        <small>8 Desember 2024, 18:30</small>
      </div>
      <span class="ti-status tidak-hadir">Tidak Hadir</span>
    </div>

    <div class="ti-activity-item">
      <span class="ti-dot ti-blue"></span>
      <div class="ti-activity-info">
        <strong>Ibadah Minggu Voxa</strong>
        <small>8 Desember 2024, 09:00</small>
      </div>
      <span class="ti-status hadir">Hadir</span>
    </div>
  </div>
</div>
</div>


  <!-- Pencapaian & Target -->
<div class="ti-container">
<div class="ti-grid-2">
  <!-- Pencapaian -->
  <div class="ti-section ti-achievement-box">
    <h3><i class="fas fa-award"></i> Pencapaian</h3>
    <ul class="ti-achievements">
      <li class="ti-blue">
        <i class="fas fa-check-circle"></i>
        <div>
          <strong>Perfect Attendance</strong>
          <small>Hadir 100% ibadah wajib</small>
        </div>
      </li>
      <li class="ti-gold">
        <i class="fas fa-star"></i>
        <div>
          <strong>Active Participant</strong>
          <small>Aktif di kegiatan PM</small>
        </div>
      </li>
      <li class="ti-gray">
        <i class="fas fa-leaf"></i>
        <div>
          <strong>Spiritual Leader</strong>
          <small>Belum tercapai</small>
        </div>
      </li>
    </ul>
  </div>

  <!-- Target Semester -->
  <div class="ti-section ti-target-box">
    <h3><i class="fas fa-bullseye"></i> Target Semester</h3>
    <div class="ti-target">
      <p>Ibadah Wajib <span>3/3</span></p>
      <div class="ti-progress"><div style="width:100%"></div></div>
    </div>
    <div class="ti-target">
      <p>Ibadah Sivitas <span>8/10</span></p>
      <div class="ti-progress"><div style="width:80%"></div></div>
    </div>
    <div class="ti-target">
      <p>Ibadah PM <span>12/10</span></p>
      <div class="ti-progress"><div style="width:100%"></div></div>
    </div>
    <small class="ti-note">Sisa waktu semester: 4 minggu</small>
  </div>
</div>
</div>


  <!-- Buttons -->
<div class="ti-actions">
  <a href="<?php echo BASE_URL; ?>user/presensi" class="ti-btn-primary">
    Presensi Ibadah
  </a>

  <a href="<?php echo BASE_URL; ?>user/calendar" class="ti-btn-outline">
    Lihat Jadwal Ibadah
  </a>
</div>


</div>
