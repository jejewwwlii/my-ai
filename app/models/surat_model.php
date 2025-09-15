<?php

require_once __DIR__ . '/../../vendor/autoload.php';

class surat_model {
    private $db;
    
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
        $sql = $sql = "INSERT INTO surat (id_surat, nim, nama, prodi, file_surat, status) 
                        VALUES (:id_surat, :nim, :nama, :prodi, :file_surat, :status)";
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

    public function getMahasiswaByStatusIbadah($angkatan, $status_target, $debug = 0) {
        $sql = "SELECT
                    m.nm_pd AS nama,
                    mpt.nipd AS nim,
                    prodi.prodi AS nama_prodi
                FROM
                    mahasiswa m
                JOIN
                    mahasiswa_pt mpt ON m.id_pd_ukrida = mpt.id_pd_ukrida
                LEFT JOIN
                    prodi ON mpt.kode_prodi = prodi.prodi_code"; 
        $cond = [
            'SUBSTRING(mpt.nipd, 3, 4)' => $angkatan
        ];
        $mahasiswa_list = $this->db2->runSelectQuery($sql, $cond);

        if ($mahasiswa_list && isset($mahasiswa_list['nim'])) {
            $mahasiswa_list = [$mahasiswa_list];
        }

        $output = [];
        if (!$mahasiswa_list) {
            return $output; 
        }

            foreach ($mahasiswa_list as $mahasiswa) {
                $kehadiran = $this->hitungKehadiranByNim($mahasiswa['nim']);
                
                $status_sekarang = ($kehadiran['wajib'] >= 3 && $kehadiran['pm'] >= 10 && $kehadiran['sivitas'] >= 10)
                    ? 'memenuhi' : 'tidak_memenuhi';

                if ($status_sekarang === $status_target) {
                    
                    $surat_info = $this->db->runSelectQuery("SELECT id_surat FROM surat", ['nim' => $mahasiswa['nim'], 'status' => 1], null, false);

                    $output[] = [
                        'nim' => $mahasiswa['nim'],
                        'nama' => $mahasiswa['nama'],
                        'prodi' => $mahasiswa['nama_prodi'],
                        'status_ibadah' => $status_sekarang,
                        'surat' => $surat_info ? 'sudah_diterbitkan' : null 
                    ];
                }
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

    public function generateSuratIbadah($nim, $nama, $output_mode = 'I') { 
        $kehadiran = $this->hitungKehadiranByNim($nim); 
        $jumlah_ibadah_sivitas = $kehadiran['sivitas'] ?? 0;

        $nomor_urut = $this->getNomorUrutBerikutnya();

        $bulan_romawi = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'];
        $bulan_sekarang = (int)date('n');
        $bulan_surat = $bulan_romawi[$bulan_sekarang];

        $tanggal_sekarang = date('d F Y');
        $tahun_surat = date('Y');
        $nomor_surat = "$nomor_urut/UKKW/UPS/$bulan_surat/$tahun_surat";
        $tempat = 'Jakarta';

        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetMargins(20, 15, 20);

        $pdf->Image('assets/img/ukrida-logo.png', 20, 10, 25); 
        $pdf->Image('assets/img/logo-kanan.png', 170, 10, 25); 

        $pdf->SetFont('Arial', 'B', 16);
        $pdf->SetXY(50, 15);
        $pdf->Cell(0, 10, 'UKRIDA', 0, 1);
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetX(50);
        $pdf->Cell(0, 5, 'Universitas Kristen Krida Wacana', 0, 1);
        $pdf->Ln(15);

        $pdf->SetFont('Arial', 'BU', 12);
        $pdf->Cell(0, 10, 'SURAT KETERANGAN', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 11);
        $pdf->Cell(0, 7, "No. $nomor_surat", 0, 1, 'C');
        $pdf->Ln(5);

        $pdf->MultiCell(0, 7, "Kepala Unit Pengembangan Spiritualitas Ukrida dengan ini menerangkan bahwa mahasiswa yang ada di bawah ini :");
        $pdf->Ln(3);
        
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(30, 7, 'NAMA', 0, 0);
        $pdf->Cell(3, 7, ':', 0, 0);
        $pdf->Cell(0, 7, $nama, 0, 1);
        
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(30, 7, 'NIM', 0, 0);
        $pdf->Cell(3, 7, ':', 0, 0);
        $pdf->Cell(0, 7, $nim, 0, 1);
        
        $pdf->Ln(3);
        $pdf->SetFont('Arial', '', 11);
        $pdf->MultiCell(0, 7, "Telah mengikuti kegiatan Ibadah sivitas sebanyak $jumlah_ibadah_sivitas kali sebagaimana yang ditentukan untuk melengkapi persyaratan mendaftar meja hijau.");
        $pdf->Ln(3);
        $pdf->MultiCell(0, 7, "Demikian surat keterangan ini dibuat dengan sebenarnya agar dapat digunakan sebagaimana mestinya.");
        $pdf->Ln(10);

        $posisi_x_kanan = 120;
        $pdf->SetX($posisi_x_kanan);
        $pdf->Cell(0, 7, "Dikeluarkan di   : $tempat", 0, 1, 'L');

        $pdf->SetX($posisi_x_kanan);
        $pdf->Cell(0, 7, "Pada tanggal     : $tanggal_sekarang", 0, 1, 'L');
        $pdf->Ln(5);

        $pdf->SetX($posisi_x_kanan);
        $pdf->Cell(0, 7, 'Ka. Unit Pengembangan Spiritualitas', 0, 1, 'L');
        $pdf->Ln(5);

        $pdf->Image('assets/img/ttd.png', 130, $pdf->GetY(), 30); 
        $pdf->Ln(20);

        $pdf->SetX($posisi_x_kanan);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(0, 7, 'Yanny Yeski Mokorowu, S. Th., M. Hum.', 0, 1, 'L');
        
        $nama_file_output = 'Surat Keterangan Ibadah - ' . $nim . '.pdf';
        
        //  if ($output_mode === 'F') {
        //     $filename_server = 'Surat_Ibadah_' . $nim . '.pdf';
        //     $filePath = __DIR__ . '/../../public/uploads/surat/' . $filename_server;
        //     $pdf->Output($output_mode, $filePath);
        //     return $filename_server;
        // } else {
        //     // Langsung kirim ke browser untuk dilihat ('I') atau diunduh ('D')
        //     $pdf->Output($output_mode, $nama_file_output);
        // }
        // $this->tambahAtauUpdateSurat($nim, $nama, $filename);
        // return $filename;

        $pdf->Output($output_mode, $nama_file_output);
        exit;
    }

    public function getNomorUrutBerikutnya() {
        $tahun_ini = date('Y');
        $bulan_ini = date('m');

        $sql = "SELECT COUNT(*) as total FROM surat"; 
        $cond = [
            'YEAR(tanggal_dibuat)' => $tahun_ini,
            'MONTH(tanggal_dibuat)' => $bulan_ini
        ];
        
        $result = $this->db->runSelectQuery($sql, $cond, null, false);
        
        $nomor_urut = (isset($result['total'])) ? (int)$result['total'] + 1 : 1;

        return $nomor_urut;
    }

    public function getListTahunAngkatan() {
        $sql = "SELECT DISTINCT SUBSTRING(nipd, 3, 4) AS angkatan FROM mahasiswa_pt WHERE nipd IS NOT NULL AND nipd != '' ORDER BY angkatan DESC";
        $result = $this->db2->runSelectQuery($sql);
        if ($result && isset($result['angkatan'])) {
            $result = [$result];
        }
        return $result ? array_column($result, 'angkatan') : [];
    }

    // public function tambahAtauUpdateSurat($nim, $nama, $filename) {
    //     $sql_cek = "SELECT id_surat FROM surat";
    //     $kondisi_cek = ['nim' => $nim];
    //     $existing_surat = $this->db->runSelectQuery($sql_cek, $kondisi_cek, null, false);

    //     $data = [
    //         'nim' => $nim,
    //         // 'nama' => $nama,
    //         // 'prodi' => 'Auto', 
    //         'file_surat' => $filename,
    //         'status' => 1
    //     ];

    //     if ($existing_surat) {
    //             $data_update = [
    //             'file_surat' => $filename,
    //             'status' => 1
    //         ];
    //         $this->db->runUpdateQuery("UPDATE surat", $data_update, ['nim' => $nim]);
    //     } else {
    //         $data['id_surat'] = uniqid("surat_");
    //         $this->db->runInsertQuery("INSERT INTO surat", $data);
    //     }
    // }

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

}

?>