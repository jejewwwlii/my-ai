<?php
$nama = isset($data['nama']) ? $data['nama'] : 'Nama Tidak Tersedia';
$kehadiran = isset($data['kehadiran']) ? $data['kehadiran'] : [
    'wajib' => 0,
    'pm' => 0,
    'sivitas' => 0
];
?>


<body>
    <div class="title-section">
        <h1>Jumlah Ibadah</h1>
    </div>

    <div class="container">

        <div class="section">
            <div class="user-name"><?= htmlspecialchars($nama) ?></div>

            <p>Ibadah Wajib</p>
            <div class="bar-container">
                <?php for ($i = 1; $i <= 3; $i++): ?>
                    <div class="bar <?= ($kehadiran['wajib'] >= $i) ? 'filled' : 'empty' ?>"></div>
                <?php endfor; ?>
            </div>

            <p>Ibadah PM</p>
            <div class="bar-container">
                <?php for ($i = 1; $i <= 10; $i++): ?>
                    <div class="bar <?= ($kehadiran['pm'] >= $i) ? 'filled' : 'empty' ?>"></div>
                <?php endfor; ?>
            </div>

            <p>Ibadah Sivitas</p>
            <div class="bar-container">
                <?php for ($i = 1; $i <= 10; $i++): ?>
                    <div class="bar <?= ($kehadiran['sivitas'] >= $i) ? 'filled' : 'empty' ?>"></div>
                <?php endfor; ?>
            </div>

            <?php if (
                $kehadiran['wajib'] >= 3 &&
                $kehadiran['pm'] >= 10 &&
                $kehadiran['sivitas'] >= 10 
            ): ?>
                <?php if (!empty($data['surat_diterbitkan'])): ?>
                        <div class="download-section">
                            <p>Selamat! Kamu telah menyelesaikan semua ibadah</p>
                            <a href="<?= BASE_URL ?>user/jumlahibadah/unduh_surat">
                                <button>Unduh Surat Keterangan</button>
                            </a>
                        </div>
                    <?php else: ?>
                        <p class="note">Surat belum tersedia. Hubungi admin untuk verifikasi.</p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="note">
                        Lengkapi seluruh presensi ibadah untuk mengunduh surat keterangan.
                    </p>
                <?php endif; ?>
        </div>
    </div>
</script>
