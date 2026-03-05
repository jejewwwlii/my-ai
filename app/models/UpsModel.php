<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/presensi_model.php';
require_once __DIR__ . '/ibadah_model.php';

class UpsModel
{
    /** @var Database */
    private $db;

    public function __construct()
    {
        $this->db = new Database('default');
    }

    public function getJadwalRange($dateFrom, $dateTo, $kodeJenisIbadah = null)
    {
        $sql = "
            SELECT
                j.id,
                j.id_jadwal,
                j.title,
                j.description,
                j.date,
                j.poster,
                j.kode_jenis_ibadah,
                mji.nama_jenis_ibadah
            FROM jadwal j
            LEFT JOIN master_jenis_ibadah mji
                ON mji.kode_jenis_ibadah = j.kode_jenis_ibadah
            WHERE j.status = 1
              AND DATE(j.date) BETWEEN :d1 AND :d2
        ";

        if ($kodeJenisIbadah !== null && $kodeJenisIbadah !== '') {
            $sql .= " AND j.kode_jenis_ibadah = :kode ";
        }

        $sql .= " ORDER BY j.date ASC LIMIT 100";

        $this->db->query($sql);
        $this->db->bind(':d1', $dateFrom);
        $this->db->bind(':d2', $dateTo);
        if ($kodeJenisIbadah !== null && $kodeJenisIbadah !== '') {
            $this->db->bind(':kode', $kodeJenisIbadah);
        }
        return $this->db->resultAll();
    }

    public function getEventAktifHariIni()
    {
        $p = new presensi_model();
        return $p->getEventAktif();
    }

    public function getLastPresensiByNim($nim)
    {
        $p = new presensi_model();
        $rows = $p->getLastPresensiByNim($nim);
        return (is_array($rows) && isset($rows[0])) ? $rows[0] : null;
    }

    public function getPresensiStatusByNimAndDate($nim, $dateYmd)
    {
        $sql = "
            SELECT
                p.id_presensi,
                p.nama,
                p.nim,
                p.is_approved,
                DATE_FORMAT(p.created_on, '%Y-%m-%d %H:%i:%s') AS created_on,
                pd.kode_jenis_ibadah,
                mji.nama_jenis_ibadah
            FROM presensi p
            JOIN presensi_detail pd ON pd.id_presensi = p.id_presensi
            LEFT JOIN master_jenis_ibadah mji ON mji.kode_jenis_ibadah = pd.kode_jenis_ibadah
            WHERE p.nim = :nim
              AND DATE(p.created_on) = :tgl
            ORDER BY p.created_on DESC
            LIMIT 1
        ";

        $this->db->query($sql);
        $this->db->bind(':nim', $nim);
        $this->db->bind(':tgl', $dateYmd);
        $rows = $this->db->resultAll();
        return isset($rows[0]) ? $rows[0] : null;
    }

    public function getIbadahCounts($nim)
    {
        $ib = new ibadah_model();

        $wajib = $ib->getKehadiran($nim, 'ibadah wajib');
        $pm    = $ib->getKehadiran($nim, 'ibadah pm');
        $sv    = $ib->getKehadiran($nim, 'ibadah sivitas');
        $total = (int)$wajib + (int)$pm + (int)$sv;

        $target = [
            'wajib' => 3,
            'pm' => 10,
            'sivitas' => 10,
            'kelulusan' => 20
        ];

        return [
            'wajib' => (int)$wajib,
            'pm' => (int)$pm,
            'sivitas' => (int)$sv,
            'total' => $total,
            'target' => $target,
            'kelulusan_terpenuhi' => ($total >= $target['kelulusan'])
        ];
    }
}
