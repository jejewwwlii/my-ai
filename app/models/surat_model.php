<?php

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../vendor/setasign/fpdf/fpdf_alpha.php';
// require_once __DIR__ . '/../../vendor/aferrandini/phpqrcode/lib/PHPQRCode.php';


class surat_model {
    public $db;
    public $db2;
    
    public function __construct(){
        $this->db = new MyQuery();
        $this->db2 = new MyQuery('references');
    }

    public function getAllSurat($cond = null, $extra = null, $checkSize = true, $debug = 0){
        $sql="SELECT * FROM surat";
        $result = $this->db->runSelectQuery($sql, $cond, $extra, $checkSize , $debug);
        return $result;
    }

    public function tambahSurat($data, $debug = 0){
        $sql = $sql = "INSERT INTO surat";
        $result = $this->db->runInsertQuery($sql, $data, $debug);
        return $result;
    }

    public function updateSurat($data, $id_surat, $debug = 0){
        $sql = "UPDATE surat SET file_surat = :file_surat WHERE id_surat = :id_surat";
        $cond = [
            'id_surat' => $id_surat
        ];
        $result = $this->db->runUpdateQuery($sql, $data, $cond, null, $debug);
        return $result;
    }

    public function deleteSurat($data, $id_surat, $debug = 0){
        $sql = "DELETE FROM surat WHERE id_surat = :id_surat";
        $cond = [
            'id_surat' => $id_surat
        ];
        $result = $this->db->runDeleteQuery($sql, $cond, null, $debug);
        return $result;
    }

    public function getMahasiswaByStatusIbadah($angkatan = null, $status_target = null, $debug = 0) {
        $output = [];

        // Bangun WHERE dasar
        $where = "p.status = 1 AND p.nim IS NOT NULL AND p.nim <> ''";

        // Filter angkatan (ambil 4 digit tengah dari NIM, misal 412022025 -> 2022)
        if (!empty($angkatan)) {
            $angkatanSafe = addslashes($angkatan);
            $where .= " AND SUBSTRING(p.nim, 3, 4) = '$angkatanSafe'";
        }

        // Ambil daftar mahasiswa (distinct NIM) dari presensi
        $sql = "
            SELECT DISTINCT 
                p.nim,
                p.nama,
                '-' AS nama_prodi   -- kalau nanti kolom prodi sudah ada di presensi, bisa diganti COALESCE(p.prodi, '-')
            FROM presensi p
            WHERE $where
            ORDER BY p.nim
        ";

        $rows = $this->db->runSelectQuery($sql, null, null, false);

        if (!$rows) {
            return [];
        }
        if (isset($rows['nim'])) {
            $rows = [$rows];
        }

        foreach ($rows as $mhs) {
            $nim  = trim($mhs['nim']);
            $nama = $mhs['nama'];

            // Hitung kehadiran dari presensi_detail + presensi
            $kehadiran = $this->hitungKehadiranByNim($nim);

            $status_now = ($kehadiran['wajib'] >= 3 && $kehadiran['pm'] >= 10 && $kehadiran['sivitas'] >= 10)
                ? 'memenuhi' 
                : 'tidak_memenuhi';

            // Kalau filter status diisi, tapi tidak cocok -> skip
            if (!empty($status_target) && $status_now !== $status_target) {
                continue;
            }

            // Cek informasi surat di tabel surat (framework)
            $nimSafe = addslashes($nim);
            $suratRow = $this->db->runSelectQuery(
                "SELECT nomor_surat, status 
                FROM surat 
                WHERE nim = '$nimSafe'
                ORDER BY tanggal_dibuat DESC 
                LIMIT 1",
                null, null, false
            );

            $nomor_surat = $suratRow && isset($suratRow[0]['nomor_surat']) 
                ? $suratRow[0]['nomor_surat'] 
                : null;
            $is_published = $suratRow && isset($suratRow[0]['status']) && intval($suratRow[0]['status']) === 1;

            $output[] = [
                'nim'           => $nim,
                'nama'          => $nama,
                'prodi'         => $mhs['nama_prodi'] ?? '-',
                'status_ibadah' => $status_now,
                'nomor_surat'   => $nomor_surat,
                'surat'         => $is_published ? 'sudah_diterbitkan' : null
            ];
        }

        return $output;
    }

    public function hitungKehadiranByNim($nim) {
        $sql = "SELECT pd.kode_jenis_ibadah 
            FROM presensi_detail pd 
            JOIN presensi p ON pd.id_presensi = p.id_presensi";

        $cond = [
            'p.nim' => $nim,
            'p.status' => 1 
        ];
        $results = $this->db->runSelectQuery($sql, $cond);

        $kehadiran = ['wajib' => 0, 'pm' => 0, 'sivitas' => 0];
        if ($results) {
            if (isset($results['kode_jenis_ibadah'])) {
                $results = [$results];
            }
            foreach ($results as $r) {
                switch (strtoupper($r['kode_jenis_ibadah'])) {
                    case 'WJ': $kehadiran['wajib']++; break;
                    case 'PM': $kehadiran['pm']++; break;
                    case 'SV': $kehadiran['sivitas']++; break;
                }
            }
        }
        return $kehadiran;
    }

    public function hitungKehadiran($nama) {
        $sql = "SELECT pd.kode_jenis_ibadah 
                FROM presensi_detail pd 
                JOIN presensi p ON pd.id_presensi = p.id
                WHERE p.nama = :nama";

        $cond = ['nama' => $nama];
        $results = $this->db->runSelectQuery($sql, $cond);

        $kehadiran = ['wajib' => 0, 'pm' => 0, 'sivitas' => 0];
        foreach ($results as $r) {
            switch (strtoupper($r['kode_jenis_ibadah'])) {
                case 'WJ': $kehadiran['wajib']++; break;
                case 'PM': $kehadiran['pm']++; break;
                case 'SV': $kehadiran['sivitas']++; break;
            }
        }
        return $kehadiran;
    }

    public function getNomorSuratByNim($nim) {
        $sql = "SELECT nomor_surat 
                FROM surat 
                WHERE nim = '$nim' 
                ORDER BY tanggal_dibuat DESC 
                LIMIT 1";
                
        $result = $this->db->runSelectQuery($sql, null, null, false);
        return $result && isset($result[0]['nomor_surat']) ? $result[0]['nomor_surat'] : '-';
    }

    public function generateSuratIbadah($nim, $nama, $output_mode = 'I') { 

        $nama_mahasiswa = $nama; 
        $kehadiran = $this->hitungKehadiranByNim($nim); 
        $jumlah_ibadah_sivitas = $kehadiran['sivitas'] ?? 0;
        $nomor_surat = $this->getNomorSuratByNim($nim);
        // $bulan_romawi = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'];
        // // $bulan_surat = $bulan_romawi[(int)date('n')];
        $bulan_id = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $tanggal = date('d');
        $bulan   = $bulan_id[(int)date('m')];
        $tahun   = date('Y');

        $tanggal_sekarang = "$tanggal $bulan $tahun";

        // $tanggal_sekarang = date('d F Y');
        // $tahun_surat = date('Y');
        // $nomor_surat = "$nomor_urut/UKKW/UPS/$bulan_surat/$tahun_surat";
        $tempat = 'Jakarta';

        // === Generate token & QR code ===
        // $token = bin2hex(random_bytes(16)); // 32 karakter acak
        // $verifikasi_url = BASE_URL . 'verifikasi/surat/' . $token;

        $basePath = $_SERVER['DOCUMENT_ROOT'] . '/framework_chatlive/public/';
        $qrcode_path = $basePath . 'uploads/qrcode/qrcode_' . $nim . '.png';
        if (!is_dir($basePath . 'uploads/qrcode/')) {
            mkdir($basePath . 'uploads/qrcode/', 0775, true);
        }

        // // Buat QR Code
        // \PHPQRCode\QRcode::png($verifikasi_url, $qrcode_path, 'H', 3, 2);

        // === PDF ===
        $pdf = new PDF_Alpha();
        $pdf->AddPage();
        $pdf->SetMargins(20, 12, 20);
        
        $basePath = $_SERVER['DOCUMENT_ROOT'] . '/framework_chatlive/public/'; 

        // === WATERMARK ===
        $pdf->SetAlpha(0.05);
        $pdf->Image($basePath . 'assets/img/ukrida-logo.png', 45, 85, 140, 140);
        $pdf->SetAlpha(1); 

        // Logo kiri
        $pdf->Image($basePath . 'assets/img/ukrida-logo.png', 20, 12, 22);

        // Teks kampus
        $pdf->SetFont('Arial', 'B', 28);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(45, 18);
        $pdf->Cell(0, 10, 'UKRIDA', 0, 1);

        $pdf->SetFont('Times', '', 8);
        $pdf->SetXY(45, 26);
        $pdf->Cell(0, 8, 'Universitas Kristen Krida Wacana', 0, 1);

        // Logo Kanan
        $pdf->Image($basePath . 'assets/img/logo-kanan.png', 150, -5, 60);

        // Spasi setelah header
        $pdf->Ln(25);

        $pdf->SetFont('Times', 'BU', 12);
        $pdf->Cell(0, 10, 'SURAT KETERANGAN', 0, 1, 'C');
        $pdf->SetFont('Times', '', 11);
        $pdf->Cell(0, 7, "No. $nomor_surat", 0, 1, 'C');
        $pdf->Ln(2);

        $pdf->MultiCell(0, 7, "Kepala Unit Pengembangan Spiritualitas Ukrida dengan ini menerangkan bahwa mahasiswa yang ada di bawah ini :");
        $pdf->Ln(3);
        
        $pdf->SetFont('Times', '', 11);
        $pdf->Cell(30, 7, 'NAMA', 0, 0);
        $pdf->Cell(3, 7, ':', 0, 0);

        $pdf->SetFont('Times', 'B', 11); 
        $pdf->Cell(0, 7, $nama, 0, 1);
        
        $pdf->SetFont('Times', '', 11); 
        $pdf->Cell(30, 7, 'NIM', 0, 0);
        $pdf->Cell(3, 7, ':', 0, 0);

        $pdf->SetFont('Times', 'B', 11); 
        $pdf->Cell(0, 7, $nim, 0, 1);
        
        $pdf->Ln(3);
        $pdf->SetFont('Times', '', 11);
        $pdf->MultiCell(0, 7, "Telah mengikuti kegiatan Ibadah wajib sebagaimana yang ditentukan untuk melengkapi persyaratan mendaftar meja hijau.");
        $pdf->Ln(3);
        $pdf->MultiCell(0, 7, "Demikian surat keterangan ini dibuat dengan sebenarnya agar dapat digunakan sebagaimana mestinya.");
        $pdf->Ln(10);

        $posisi_x_kanan = 120;
        // Atur kolom
        $labelWidth = 35;  // lebar teks kiri
        $colonWidth = 5;   // lebar titik dua
        $valueWidth = 60;  // lebar teks kanan

        $pdf->SetX($posisi_x_kanan);
        $pdf->Cell($labelWidth, 7, 'Dikeluarkan di', 0, 0, 'L');
        $pdf->Cell($colonWidth, 7, ':', 0, 0, 'L');
        $pdf->Cell($valueWidth, 7, $tempat, 0, 1, 'L');

        $pdf->SetX($posisi_x_kanan);
        $pdf->Cell($labelWidth, 7, 'Pada tanggal', 0, 0, 'L');
        $pdf->Cell($colonWidth, 7, ':', 0, 0, 'L');
        $pdf->Cell($valueWidth, 7, $tanggal_sekarang, 0, 1, 'L');

        $pdf->Ln(2);

        $ttd_width = 35;
        $ttd_x = 120 + (70 - $ttd_width) / 2; 

        $pdf->Image($basePath.'assets/img/ttd.png', $ttd_x, $pdf->GetY(), $ttd_width);

        $pdf->Ln(25);

        // Nama dengan garis bawah
        $pdf->SetX($posisi_x_kanan);
        $pdf->SetFont('Times', 'B', 11);

        $nama_ttd = 'Yanny Yeski Mokorowu, S. Th., M. Hum.';
        $lebar_nama = $pdf->GetStringWidth($nama_ttd);

        // Cetak nama
        $pdf->Cell($lebar_nama, 7, $nama_ttd, 0, 1, 'L');

        // Buat garis di bawah nama
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->Line($posisi_x_kanan, $y - 1, $posisi_x_kanan + $lebar_nama, $y - 1);

        // Jabatan ditengah di bawah nama
        $pdf->SetFont('Times', '', 10);
        $jabatan = 'Ka. Unit Pengembangan Spiritualitas';
        $lebar_jabatan = $pdf->GetStringWidth($jabatan);

        // Hitung posisi tengah jabatan agar sejajar tengah nama
        $posisi_x_jabatan = $posisi_x_kanan + ($lebar_nama - $lebar_jabatan) / 2;

        // Tulis jabatan di posisi tengah
        $pdf->SetXY($posisi_x_jabatan, $y + 2);
        $pdf->Cell($lebar_jabatan, 6, $jabatan, 0, 1, 'L');
        $pdf->Ln(5);

        // // === QR VERIFIKASI ===
        // $qrX = 25;   // posisi horizontal
        // $qrY = 225;  // posisi vertikal
        // $qrSize = 22;

        // // Gambar QR di atas
        // $pdf->Image($qrcode_path, $qrX, $qrY, $qrSize, $qrSize);

        // // === Teks Verifikasi di bawah QR, rata tengah ===
        // $pdf->SetTextColor(0, 0, 255);
        // $pdf->SetFont('Times', 'U', 8);

        // $teks = 'Verifikasi';
        // $teksWidth = $pdf->GetStringWidth($teks);
        // $centerX = $qrX + ($qrSize / 2) - ($teksWidth / 2); // agar teks tepat di tengah QR

        // $pdf->SetXY($centerX, $qrY + $qrSize + 1);
        // $pdf->Cell($teksWidth, 4, $teks, 0, 1, 'C', false, $verifikasi_url);

        // $pdf->SetTextColor(0, 0, 0);

        // === FOOTER UNIVERSITAS ===
        $pdf->SetY(-45);
        $pdf->SetFont('Times', '', 7);

        // Header
        $pdf->Cell(0, 4, 'Krida Wacana Christian University   |   ukrida.ac.id', 0, 1, 'L');

        // Garis horizontal atas
        $pdf->Ln(1);
        $xStart = 20;
        $xEnd = 190;
        $yLine = $pdf->GetY();
        $pdf->Line($xStart, $yLine, $xEnd, $yLine);
        $pdf->Ln(2);

        // Koordinat dasar untuk kolom
        $yBase = $pdf->GetY();
        $colWidth = 38; // lebar tiap kolom
        $spacing = 5;   // jarak antar kolom

        // Kolom 1 
        $pdf->SetXY($xStart, $yBase);
        $pdf->SetFont('Times', '', 5.0);
        $pdf->MultiCell($colWidth, 3.5,
        "Campus 1:\nJl. Tanjung Duren Raya No. 4, West Jakarta\nT: 021 - 566 6952 | F: 021 - 566 6956", 0, 'L');

        // Kolom 2 
        $xCol2 = $xStart + $colWidth + $spacing;
        $pdf->SetXY($xCol2, $yBase);
        $pdf->MultiCell($colWidth, 3.5,
        "Campus 2:\nJl. Arjuna Utara No. 6, West Jakarta\nT: 021 - 5694 2061 | F: 021 - 563 1731", 0, 'L');

        // // Kolom 3 
        // $xCol3 = $xCol2 + $colWidth + $spacing;
        // $pdf->SetXY($xCol3, $yBase);
        // $pdf->MultiCell($colWidth + 20, 3.5,
        // "Campus 3:\nKokan Permata Blok A No. 6-8\nJl. Boulevard Bukit Gading Raya", 0, 'L');

        // Garis pemisah antar kolom 
        $yTop = $yLine + 0.5;
        $yBottom = max($pdf->GetY(), $yBase + 12); // panjang garis vertikal bawah menyesuaikan tinggi teks

        // garis antara kolom 1-2
        $pdf->Line($xStart + $colWidth + 3.5, $yTop, $xStart + $colWidth + 3.5, $yBottom);
        // garis antara kolom 2-3
        $pdf->Line($xCol2 + $colWidth + 3.5, $yTop, $xCol2 + $colWidth + 3.5, $yBottom);

        // SIMPAN / OUTPUT FILE 
        $nama_bersih = preg_replace('/[^a-zA-Z0-9]/', '_', $nama);
        $nama_file_server = 'Surat_Ibadah_' . $nama_bersih . '_' . $nim . '.pdf';
        $filePath = $basePath . 'uploads/surat/' . $nama_file_server;

        // Pastikan folder surat ada
        if (!is_dir($basePath . 'uploads/surat/')) {
            mkdir($basePath . 'uploads/surat/', 0775, true);
        }

        // Jika ada file lama dengan nama sama, hapus dulu
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Simpan PDF ke server (bukan langsung keluar)
        $pdf->Output('F', $filePath); // 'F' = simpan ke file
        // Catatan: jangan pakai 'I' karena itu langsung tampil di browser dan stop script

        // === SIMPAN / INSERT KE DATABASE ===
        // $nomor_urut = $this->getNomorUrutBerikutnya(); // ambil nomor urut baru
        // === SIMPAN / INSERT KE DATABASE ===
        $tanggal_surat = date('Y-m-d H:i:s');

        $data = [
            'id_surat'          => uniqid("surat_"),
            'nim'               => $nim,
            'nomor_surat'       => $nomor_surat,
            'file_surat'        => $nama_file_server,
            // 'token_verifikasi'  => $token,
            'status'            => 1,
            'tanggal_dibuat'    => $tanggal_surat
        ];

        $this->db->runInsertQuery("INSERT INTO surat", $data);

        // Terakhir, tampilkan ke browser
        $pdf->Output('I', $nama_file_server);

        return $nama_file_server;

    }

    public function getNomorUrutBerikutnya() {
    $tahun_ini = date('Y');
        $bulan_ini = date('m');

        // Ambil nomor urut terbesar bulan & tahun ini
        $sql = "SELECT MAX(CAST(SUBSTRING_INDEX(nomor_surat, '/', 1) AS UNSIGNED)) AS max_nomor
                FROM surat
                WHERE YEAR(tanggal_dibuat) = '$tahun_ini'
                AND MONTH(tanggal_dibuat) = '$bulan_ini'";

        $result = $this->db->runSelectQuery($sql, null, null, false);

        if (is_array($result) && isset($result[0]['max_nomor']) && $result[0]['max_nomor'] !== null) {
            $nomor_urut = (int)$result[0]['max_nomor'] + 1;
        } else {
            $nomor_urut = 1;
        }

        return str_pad($nomor_urut, 3, '0', STR_PAD_LEFT);
    }

    public function getListTahunAngkatan() {
        $sql = "SELECT DISTINCT 
                CAST(SUBSTRING(nim, 3, 4) AS UNSIGNED) AS angkatan
            FROM presensi
            WHERE nim IS NOT NULL 
            AND nim <> ''
            -- pastikan 4 digit tengah benar-benar 4 angka
            AND SUBSTRING(nim, 3, 4) REGEXP '^[0-9]{4}$'
            -- batasi tahun yang dianggap valid
            AND CAST(SUBSTRING(nim, 3, 4) AS UNSIGNED) BETWEEN 2015 AND YEAR(CURDATE())
            ORDER BY angkatan DESC";

        $rows = $this->db->runSelectQuery($sql, null, null, false);

        if ($rows && isset($rows['angkatan'])) {
            $rows = [$rows];
        }

        $list = $rows ? array_column($rows, 'angkatan') : [];

        // kembalikan sebagai string (biar aman di view)
        return array_map('strval', $list);
    }

    public function terbitkanSurat($nim, $nama) {
        $sql = "SELECT id_surat FROM surat";
        $cond = ['nim' => $nim];
        $existing_surat = $this->db->runSelectQuery($sql, $cond, null, false);
        if ($existing_surat) {
            $result = $this->db->runUpdateQuery("UPDATE surat", ['status' => 1], ['nim' => $nim]);
        } else {
            // $data['id_surat'] = uniqid("surat_");
            // $this->db->runInsertQuery("INSERT INTO surat", $data);
            $data = [
                'id_surat' => uniqid("surat_"),
                'nim' => $nim,
                'status' => 1 
            ];
            $result = $this->db->runInsertQuery("INSERT INTO surat", $data);
        }
        return $result;
    }

    public function getSuratByToken($token) {
        $sql = "SELECT * FROM surat WHERE token_verifikasi = :token";
        $cond = ['token' => $token];
        return $this->db->runSelectQuery($sql, $cond, null, false);
    }

    public function isNomorSuratExists($nomor_surat) {
        $nomor_surat = trim($nomor_surat);
        $nomor_surat_safe = addslashes($nomor_surat);

        $sql = "SELECT 1 FROM surat";
        $res = $this->db->runSelectQuery(
            $sql,
            null,
            ['query' => "nomor_surat = '$nomor_surat_safe'"],
            false
        );

        return !empty($res);
    }


    public function getLastNomorSurat() {
        $sql = "SELECT nomor_surat
                FROM surat
                WHERE nomor_surat IS NOT NULL AND nomor_surat <> ''
                ORDER BY tanggal_dibuat DESC
                LIMIT 1";
        $res = $this->db->runSelectQuery($sql, null, null, false);
        return $res && isset($res[0]['nomor_surat']) ? $res[0]['nomor_surat'] : null;
    }



}

?>