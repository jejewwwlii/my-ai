<?php
use PhpOffice\PhpSpreadsheet\IOFactory;
require_once __DIR__ . '/../../helpers/DriveHelper.php';

class presensi extends Controller {
    private $breadcrum;
    private $allowed;

    public function __construct() {
        $bread['folder'] = basename(__DIR__);
        $bread['class'] = get_class();
        $this->allowed = Controller::allowed_cached(NULL, MENU["presensi"]["id"]);
        $this->breadcrum = $bread;
    }

    public function index() {
        $allowed = $this->allowed;
        if ($allowed["read"]) {
            $data["allowed"]["insert"] = $allowed["insert"];
            $data["allowed"]["update"] = $allowed["update"];
            $data["allowed"]["delete"] = $allowed["delete"];
            
            $presensi_model = new presensi_model();
            $data['jenis_ibadah'] = $presensi_model->getAllJenisIbadah();

            $this->view('_framework/html_head');
            $this->view('_framework/navbar');
            $this->view('_framework/sidebar');
            $this->view('_framework/breadcrumb', $this->breadcrum);
            $this->view('admin/presensi', $data);
            $this->view('_framework/footer');
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Presensi' page", 'danger');
            header("Location: ".BASE_URL, true);
            exit();
        }
    }

    public function getPresensi() {
        header('Content-Type: application/json');
        ob_clean(); 

        $presensi_model = new presensi_model();

        $kode_jenis_ibadah = $_POST['kode_jenis_ibadah'] ?? null;
        $tanggal_mulai     = $_POST['tanggal_mulai'] ?? null;
        $tanggal_selesai   = $_POST['tanggal_selesai'] ?? null;
        $keyword           = trim($_POST['search_keyword'] ?? '');

        if (!empty($tanggal_mulai)) {
            $tanggal_mulai = date('Y-m-d', strtotime($tanggal_mulai));
        }
        if (!empty($tanggal_selesai)) {
            $tanggal_selesai = date('Y-m-d', strtotime($tanggal_selesai));
        }
        if (!empty($tanggal_mulai) && !empty($tanggal_selesai) && $tanggal_selesai < $tanggal_mulai) {
            $tmp = $tanggal_mulai;
            $tanggal_mulai = $tanggal_selesai;
            $tanggal_selesai = $tmp;
        }

        // hanya ambil presensi yang pending
        $where = "p.is_approved = 0";

        if (!empty($kode_jenis_ibadah)) {
            $where .= " AND pd.kode_jenis_ibadah = '$kode_jenis_ibadah'";
        }

        if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) {
            $where .= " AND DATE(p.created_on) BETWEEN '$tanggal_mulai' AND '$tanggal_selesai'";
        } elseif (!empty($tanggal_mulai)) {
            $where .= " AND DATE(p.created_on) >= '$tanggal_mulai'";
        } elseif (!empty($tanggal_selesai)) {
            $where .= " AND DATE(p.created_on) <= '$tanggal_selesai'";
        }

        if (!empty($keyword)) {
            $where .= " AND (p.nama LIKE '%$keyword%' OR p.nim LIKE '%$keyword%')";
        }

        $extra = ['order' => 'p.created_on DESC'];
        $dataDb = $presensi_model->getPresensiFilteredCustom($where, $extra) ?: [];

        echo json_encode(['data' => array_values($dataDb)], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function approve() {
        header('Content-Type: application/json');
        $presensi_model = new presensi_model();
        
        $id_presensi = $_POST['id_presensi'] ?? null;
        if (!$id_presensi) {
            echo json_encode(['status' => false, 'msg' => 'ID Presensi tidak ditemukan.']);
            return;
        }

        $data_update = ['is_approved' => 1]; 
        $result = $presensi_model->updatePresensi($data_update, $id_presensi, 0);

        // var_dump($result);
        // die();
    
        if ($result) {
            echo json_encode(['status' => true, 'msg' => 'Presensi berhasil disetujui.']);
        } else {
            echo json_encode(['status' => false, 'msg' => 'Gagal menyetujui presensi.']);
        }
    }

    public function reject() {
        header('Content-Type: application/json; charset=utf-8');
        if (ob_get_length()) ob_clean();

        $presensi_model = new presensi_model();
        $id_presensi = $_POST['id_presensi'] ?? null;

        if (!$id_presensi) {
            echo json_encode(['status' => false, 'msg' => 'ID Presensi tidak ditemukan.']);
            exit;
        }

        $result = $presensi_model->deletePresensiWithDetail($id_presensi, 0);

        echo json_encode([
            'status' => $result,
            'msg' => $result ? 'Presensi berhasil ditolak & dihapus.' : 'Gagal menolak presensi.'
        ]);
        exit;
    }

    public function kodeValid() {
        header('Content-Type: application/json');
        $presensi_model = new presensi_model();
        $kodeValid = $presensi_model->getKodeValid();
        echo json_encode(['kode' => $kodeValid]);
    }

    public function tambahManual() {
        header('Content-Type: application/json');
        $presensi_model = new presensi_model();

        $jenis_ibadah = $_POST['jenis_ibadah_manual'] ?? null;
        $tanggal = $_POST['tanggal_manual'] ?? null;
        $nim = $_POST['mahasiswa_select'] ?? '';
        // $nama = trim($_POST['nama_manual'] ?? '');

        if (empty($jenis_ibadah) || empty($tanggal) || empty($nim)) {
            echo json_encode(['status' => false, 'msg' => 'Semua field wajib diisi.']);
            return;
        }

        $id_presensi = strtoupper('presensi-' . uniqid());

        $dataPresensi = [
            'id_presensi' => $id_presensi,
            'nim' => $nim,
            // 'nama' => $nama,
            'status' => 1,
            'is_approved' => 1,
            'created_by' => 'admin_manual',
            'created_on' => date('Y-m-d H:i:s'),
            'is_import'   => 0    
        ];

        $insertPresensi = $presensi_model->insertPresensi($dataPresensi);

        if (!$insertPresensi) {
            echo json_encode(['status' => false, 'msg' => 'Gagal menyimpan data presensi utama.']);
            return;
        }

        $dataDetail = [
            'id_presensi' => $id_presensi,
            'kode_jenis_ibadah' => $jenis_ibadah,
            'created_on' => date('Y-m-d H:i:s'),
            'is_import'   => 0    
        ];

        $insertDetail = $presensi_model->insertPresensiDetail($dataDetail);

        if ($insertDetail) {
            echo json_encode(['status' => true, 'msg' => 'Presensi manual berhasil ditambahkan.']);
        } else {
            echo json_encode(['status' => false, 'msg' => 'Gagal menyimpan detail presensi.']);
        }
    }

    public function import() {
        header('Content-Type: application/json');

        if (!isset($_FILES['file']) || $_FILES['file']['error'] != UPLOAD_ERR_OK) {
            echo json_encode(['status' => false, 'msg' => 'File tidak valid']);
            return;
        }

        require_once __DIR__ . '/../../../vendor/autoload.php';

        $originalFilename = $_FILES['file']['name'];
        $filePath = $_FILES['file']['tmp_name'];

        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
            $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
            $batchId = 'batch_' . uniqid();

            if (!$rows || count($rows) < 2) {
                echo json_encode(['status' => false, 'msg' => 'File kosong atau header tidak ditemukan']);
                return;
            }

            // === Peta header
            $headerRow = $rows[1];
            $map = [];
            foreach ($headerRow as $col => $title) {
                $key = strtolower(trim(preg_replace('/\s+/', ' ', (string)$title)));
                $map[$key] = $col;
            }

            // Helper ambil kolom
            $get = function(array $aliases) use ($map) {
                foreach ($aliases as $alias) {
                    $alias = strtolower($alias);
                    foreach ($map as $k => $col) {
                        if (strpos($k, $alias) !== false) {
                            return $col;
                        }
                    }
                }
                return null;
            };

            // Deteksi kolom dari file CSV
            $colTimestamp    = $get(['timestamp', 'waktu']);
            $colTanggal      = $get(['tanggal ibadah', 'tanggal', 'tgl']);
            $colNama         = $get(['nama lengkap', 'nama']);
            $colNim          = $get(['nim', 'nomor induk mahasiswa']);
            $colFoto         = $get(['foto selfie', 'foto', 'link foto']);
            $colJenisIbadah  = $get(['jenis ibadah', 'ibadah']);
            $colJurusan      = $get(['jurusan', 'program studi', 'prodi']); 

            if (!$colNama || !$colNim) {
                echo json_encode(['status' => false, 'msg' => 'Header minimal "Nama" dan "NIM" harus ada']);
                return;
            }

            // === Helper parsing tanggal (fix 3/11/2025 vs 11/3/2025)
            $parseDate = function($val, $useTime = true) {
                if ($val === null || trim($val) === '') return null;

                // Kalau numeric (Excel serial)
                if (is_numeric($val)) {
                    try {
                        $dt = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($val);
                        return $dt->format($useTime ? 'Y-m-d H:i:s' : 'Y-m-d 00:00:00');
                    } catch (\Throwable $e) {}
                }

                // Normalisasi teks
                $s = trim((string)$val);

                // Format d/m/Y atau m/d/Y dengan deteksi otomatis
                if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{2,4})(?:\s+(\d{2}:\d{2}(:\d{2})?)?)?$/', $s, $m)) {
                    $a = (int)$m[1];
                    $b = (int)$m[2];
                    $y = (int)$m[3];
                    $t = isset($m[4]) ? $m[4] : '00:00:00';

                    // deteksi: kalau angka pertama > 12, berarti itu DD/MM
                    if ($a > 12) {
                        $d = $a; $mth = $b;
                    } elseif ($b > 12) {
                        $d = $b; $mth = $a;
                    } else {
                        // ambiguous -> asumsikan format Indonesia DD/MM
                        $d = $a; $mth = $b;
                    }
                    if ($y < 100) $y += 2000;
                    return sprintf('%04d-%02d-%02d %s', $y, $mth, $d, $t);
                }

                // Format nama bulan
                $bulanMap = [
                    'januari'=>1,'jan'=>1,'februari'=>2,'feb'=>2,'maret'=>3,'mar'=>3,
                    'april'=>4,'apr'=>4,'mei'=>5,'juni'=>6,'jun'=>6,'juli'=>7,'jul'=>7,
                    'agustus'=>8,'agu'=>8,'agt'=>8,'aug'=>8,'september'=>9,'sep'=>9,
                    'oktober'=>10,'okt'=>10,'oct'=>10,'november'=>11,'nov'=>11,'desember'=>12,'des'=>12,'dec'=>12
                ];
                if (preg_match('/^(\d{1,2})[\s\-\.]+([a-zA-Z\.]+)[\s\-\.]+(\d{2,4})$/', strtolower($s), $m)) {
                    $d = (int)$m[1];
                    $monKey = str_replace('.', '', strtolower($m[2]));
                    $y = (int)$m[3];
                    if ($y < 100) $y += 2000;
                    if (isset($bulanMap[$monKey])) {
                        return sprintf('%04d-%02d-%02d 00:00:00', $y, $bulanMap[$monKey], $d);
                    }
                }

                // Fallback parser PHP
                try {
                    $dt = new \DateTime($s);
                    return $dt->format($useTime ? 'Y-m-d H:i:s' : 'Y-m-d 00:00:00');
                } catch (\Throwable $e) {
                    return null;
                }
            };

            // === Simpan data
            $model = new presensi_model();
            $inserted = 0;
            $ibadahList = $model->getAllJenisIbadah();

            foreach ($rows as $i => $row) {
                if ($i == 1) continue; // skip header

                $nama = $colNama ? trim((string)$row[$colNama]) : '';
                $nim  = $colNim  ? trim((string)$row[$colNim])  : '';
                
                if ($nama === '' || $nim === '') continue;

                $foto = $colFoto ? trim((string)$row[$colFoto]) : '';
                $foto = convertDriveLink($foto);

                $tanggalStr = $colTanggal && isset($row[$colTanggal])
                    ? $row[$colTanggal]
                    : ($colTimestamp && isset($row[$colTimestamp]) ? $row[$colTimestamp] : null);

                $createdOn = $parseDate($tanggalStr) ?? date('Y-m-d H:i:s');
                $id_presensi = strtoupper('presensi-' . uniqid());

                // Simpan presensi utama
                $dataPresensi = [
                    'id_presensi' => $id_presensi,
                    'nama'        => $nama,
                    'nim'         => $nim,
                    // 'prodi'       => $jurusan, 
                    'foto'        => $foto,
                    'status'      => 1,
                    'is_approved' => 0,
                    'created_by'  => 'import_file',
                    'created_on'  => $createdOn,
                    'import_batch' => $batchId,
                    'import_filename' => $originalFilename,
                    'is_import'     => 1   
                ];
                $model->insertPresensi($dataPresensi);

                // Tentukan jenis ibadah
                $jenisIbadahNama = $colJenisIbadah && isset($row[$colJenisIbadah]) 
                    ? trim($row[$colJenisIbadah]) : '';
                $kodeJenisIbadah = 'SV'; // default Sivitas
                if (!empty($jenisIbadahNama)) {
                    foreach ($ibadahList as $ibadah) {
                        if (strcasecmp(trim($ibadah['nama_jenis_ibadah']), $jenisIbadahNama) == 0) {
                            $kodeJenisIbadah = $ibadah['kode_jenis_ibadah'];
                            break;
                        }
                    }
                }

                // Simpan detail
                $model->insertPresensiDetail([
                    'id_presensi'       => $id_presensi,
                    'kode_jenis_ibadah' => $kodeJenisIbadah,
                    'created_on'        => $createdOn,
                    'import_batch'      => $batchId,
                    'import_filename'   => $originalFilename,
                    'is_import'         => 1   
                ]);

                $inserted++;
            }

            echo json_encode(['status' => true, 'msg' => "Berhasil import $inserted data", 'batch_id' => $batchId]);
        } catch (\Throwable $e) {
            echo json_encode(['status' => false, 'msg' => 'Gagal membaca file: ' . $e->getMessage()]);
        }
    }

    public function hapusImport() {
        header('Content-Type: application/json');
        $db = (new presensi_model())->getDb();

        $batches = $_POST['batches'] ?? [];
        $kodeJenis = $_POST['kode_jenis_ibadah'] ?? '';

        if (empty($batches)) {
            echo json_encode(['status'=>false,'msg'=>'Tidak ada file yang dipilih']);
            return;
        }

        $batchList = "'" . implode("','", $batches) . "'";
        $whereJenis = $kodeJenis ? "AND pd.kode_jenis_ibadah = '$kodeJenis'" : "";

        try {

            // Hapus detail
            $db->runSelectQuery("
                DELETE pd FROM presensi_detail pd
                JOIN presensi p ON p.id_presensi = pd.id_presensi
                WHERE p.import_batch IN ($batchList) $whereJenis
            ");

            // Hapus presensi
            $db->runSelectQuery("
                DELETE p FROM presensi p
                WHERE p.import_batch IN ($batchList)
            ");

            echo json_encode(['status'=>true,'msg'=>'Data berhasil dihapus']);

        } catch (Exception $e) {
            echo json_encode(['status'=>false,'msg'=>$e->getMessage()]);
        }
    }

    public function getBatchImportList() {
        $db = (new presensi_model())->getDb();

        $kode = $_GET['kode_jenis_ibadah'] ?? '';

        $whereJenis = "";
        if (!empty($kode)) {
            $whereJenis = " AND pd.kode_jenis_ibadah = '$kode' ";
        }

        $sql = "SELECT 
                    p.import_batch,
                    p.import_filename,
                    MIN(p.created_on) AS created_on
                FROM presensi p
                JOIN presensi_detail pd ON pd.id_presensi = p.id_presensi
                WHERE p.created_by = 'import_file'
                $whereJenis
                GROUP BY p.import_batch, p.import_filename
                ORDER BY created_on DESC";

        $rows = $db->runSelectQuery($sql, null, null, false);
        echo json_encode($rows);
    }

    public function generateKodeManual() {
        header('Content-Type: application/json');
        $presensi_model = new presensi_model();

        $kodeBaru = $presensi_model->generateKodeBaru();

        echo json_encode([
            'status' => true,
            'kode' => $kodeBaru,
            'msg' => 'Kode baru berhasil dibuat.'
        ]);
    }

    public function searchMahasiswa() {
        header('Content-Type: application/json');
        $keyword = $_GET['q'] ?? '';

        $model = new presensi_model();
        $db = $model->getDbMahasiswa();

        $sql = "SELECT 
                    mp.nipd AS nim,
                    m.nm_pd AS nama
                FROM mahasiswa_pt mp
                JOIN mahasiswa m 
                    ON mp.id_pd_ukrida = m.id_pd_ukrida
                WHERE m.nm_pd LIKE '%$keyword%'
                OR mp.nipd LIKE '%$keyword%'
                ORDER BY m.nm_pd
                LIMIT 20";

        $rows = $db->runSelectQuery($sql, null, null, false);

        $result = [];
        foreach ($rows as $row) {
            $result[] = [
                "id" => $row['nim'], // ID = nim
                "text" => $row['nim'] . " - " . $row['nama'], // tampilan select2
                "nama" => $row['nama']
            ];
        }

        echo json_encode($result);
    }

}
