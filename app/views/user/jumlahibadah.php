<div class="ti-jumlah-ibadah-container">

  <!-- Header -->
  <div class="ti-header">
    <a href="<?php echo BASE_URL; ?>user/home" class="ti-back-btn">← Back</a>
    <h1>Total Presence</h1>
    <p>Rekap kehadiran ibadah</p>
  </div>

  <!-- User Card -->
  <div class="ti-user-card">

    <div class="ti-user-info">
      <div>
        <h2><?= htmlspecialchars($nama ?? 'Tidak diketahui'); ?></h2>
        <p>NIM: <?= htmlspecialchars($nim ?? '-'); ?></p>
      </div>
    </div>

    <div class="ti-total-ibadah">
      <span><?= htmlspecialchars($total_ibadah ?? 0); ?></span>
      <p>Total Presence</p>
    </div>

  </div>

  <?php if (!empty($presensi_pending)): ?>
    <div class="ti-alert ti-alert-pending">
      <i class="fas fa-hourglass-half"></i>
      <div>
        <strong>Presensi kamu sudah terkirim!</strong>
        <p>Data kehadiran sedang menunggu verifikasi dan persetujuan admin.</p>
      </div>
    </div>
  <?php endif; ?>

  <!-- Ibadah Cards -->
  <div class="ti-card">
    <h4>Ibadah Wajib <span class="ti-status"><?= htmlspecialchars($status_wajib) ?></span></h4>
    <p>IPMB, Natal, dan Paskah</p>
    <div class="ti-stats">
      <strong><?= $wajib ?>/<?= $target_wajib ?></strong>
      <span class="ti-persen">
        <?= round(min(($wajib / $target_wajib) * 100, 100)) ?>%
      </span>
    </div>
    <div class="ti-progress">
      <div style="width:<?= min(($wajib / $target_wajib) * 100, 100) ?>%"></div>
    </div>
    <small>Target: <?= $target_wajib ?> ibadah per semester</small>
  </div>

  <div class="ti-card">
    <h4>Ibadah Sivitas <span class="ti-status"><?= htmlspecialchars($status_sivitas) ?></span></h4>
    <p>Ibadah bersama sivitas akademika</p>
    <div class="ti-stats">
      <strong><?= $sivitas ?>/<?= $target_sivitas ?></strong>
      <span class="ti-persen">
        <?= round(min(($sivitas / $target_sivitas) * 100, 100)) ?>%
      </span>
    </div>
    <div class="ti-progress">
      <div style="width:<?= min(($sivitas / $target_sivitas) * 100, 100) ?>%"></div>
    </div>
    <small>Target: <?= $target_sivitas?> ibadah per semester</small>
  </div>

  <div class="ti-card">
    <h4>Ibadah PM <span class="ti-status"><?= htmlspecialchars($status_pm) ?></span></h4>
    <p>Persekutuan Mahasiswa</p>
    <div class="ti-stats">
      <strong><?= $pm ?>/<?= $target_pm ?></strong>
      <span class="ti-persen">
        <?= round(min(($pm / $target_pm) * 100, 100)) ?>%
      </span>
    </div>
    <div class="ti-progress">
      <div style="width:<?= min(($pm / $target_pm) * 100, 100) ?>%"></div>
    </div>
    <small>Target: <?= $target_pm ?> ibadah per semester</small>
  </div>


  <!-- Surat Ibadah -->
  <div class="ti-container">
    <div class="ti-section ti-syarat-box">
        <h3><i class="fas fa-graduation-cap"></i> Status Syarat Kelulusan</h3>
        <p class="ti-subtext">Progres pemenuhan ibadah untuk syarat kelulusan.</p>

        <ul class="ti-syarat-list">
          <li>
            <div class="ti-syarat-info">
              <?php if ($syarat_kelulusan_terpenuhi): ?>
                <i class="fas fa-check-circle ti-green"></i>
                <strong>Total Ibadah (≥ <?= $target_kelulusan ?>)</strong>
              <?php else: ?>
                <i class="fas fa-times-circle ti-red"></i>
                <strong>Total Ibadah (≥ <?= $target_kelulusan ?>)</strong>
              <?php endif; ?>
            </div>
            <div class="ti-syarat-status">
              <span><?= $total_ibadah ?> / <?= $target_kelulusan ?></span>
            </div>
          </li>
        </ul>

        <div class="ti-surat-action">
            <?php if ($syarat_kelulusan_terpenuhi): ?>
                <?php if ($surat_diterbitkan): ?>
                    <p class="ti-status-message ti-success">
                        <i class="fas fa-award"></i> Selamat! Anda telah memenuhi syarat dan surat keterangan telah diterbitkan.
                    </p>
                    <a href="<?= BASE_URL ?>user/jumlahibadah/unduh_surat" class="ti-btn-primary" target="_blank">
                        <i class="fas fa-download"></i> Unduh Surat Keterangan
                    </a>
                <?php else: ?>
                    <p class="ti-status-message ti-pending">
                        <i class="fas fa-hourglass-half"></i> Surat sedang diproses oleh admin dan akan segera tersedia.
                    </p>
                <?php endif; ?>
            <?php else: ?>
                <p class="ti-status-message ti-info">
                    <i class="fas fa-info-circle"></i> Surat akan muncul setelah total ibadah mencapai <?= $target_kelulusan ?>.
                </p>
            <?php endif; ?>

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

<script>
  // Warna sesuai color map kalender
  const colorMap = {
    'WJ': '#6c97f2',   // Ibadah Wajib
    'SV': '#02b608ff',   // Ibadah Sivitas
    'PM': '#f48787',   // Ibadah PM
    // 'PD': '#81e5a5',   // Persekutuan Doa
  };

  // Mewarnai card sesuai jenis ibadah
  document.querySelectorAll('.ti-card').forEach(card => {
    const title = card.querySelector('h4').textContent;

    if (title.includes('Wajib')) {
      card.style.borderLeft = `6px solid ${colorMap['WJ']}`;
      card.querySelector('.ti-progress div').style.backgroundColor = colorMap['WJ'];
    } 
    else if (title.includes('Sivitas')) {
      card.style.borderLeft = `6px solid ${colorMap['SV']}`;
      card.querySelector('.ti-progress div').style.backgroundColor = colorMap['SV'];
    } 
    else if (title.includes('PM')) {
      card.style.borderLeft = `6px solid ${colorMap['PM']}`;
      card.querySelector('.ti-progress div').style.backgroundColor = colorMap['PM'];
    } 
    // else if (title.includes('Persekutuan Doa')) {
    //   card.style.borderLeft = `6px solid ${colorMap['PD']}`;
    //   card.querySelector('.ti-progress div').style.backgroundColor = colorMap['PD'];
    // } 
    // else if (title.includes('Dosen')) {
    //   card.style.borderLeft = `6px solid ${colorMap['DS']}`;
    //   card.querySelector('.ti-progress div').style.backgroundColor = colorMap['DS'];
    // }
  });

  // Mewarnai titik aktivitas 
  document.querySelectorAll('.ti-activity-item').forEach(item => {
    const name = item.querySelector('strong').textContent;
    const dot = item.querySelector('.ti-dot');

    if (name.includes('Wajib')) dot.style.backgroundColor = colorMap['WJ'];
    else if (name.includes('Sivitas')) dot.style.backgroundColor = colorMap['SV'];
    else if (name.includes('PM')) dot.style.backgroundColor = colorMap['PM'];
    // else if (name.includes('Doa')) dot.style.backgroundColor = colorMap['PD'];
    // else if (name.includes('Dosen')) dot.style.backgroundColor = colorMap['DS'];
  });
</script>
