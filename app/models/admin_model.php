<?php
class admin_model {
    private $db;

    public function __construct(){
        $this->db = new MyQuery();
    }

    public function getAllVolunteer() {
        $sql = "SELECT * FROM ups_volunteer ORDER BY nama ASC";
        return $this->db->runSelectQuery($sql, null, null, false);
    }

    public function insertVolunteer($data) {
        $sql = "INSERT INTO ups_volunteer";
        return $this->db->runInsertQuery($sql, $data);
    }

    public function deleteVolunteer($id) {
        $sql = "DELETE FROM ups_volunteer";
        $cond = ['id_volunteer' => $id];
        return $this->db->runDeleteQuery($sql, $cond);
    }

    // public function getOrganisasiByUnit($unit) {
    //     $sql = "SELECT * FROM ups_organisasi"; 
    //     $cond = ['nama_ukm' => $unit];
    //     $extra = ['order' => 'divisi ASC'];
    //     return $this->db->runSelectQuery($sql, $cond, $extra, false);
    // }

    public function getOrganisasiByUnit($unit) {
        $sql   = "SELECT * FROM ups_organisasi";
        $cond  = ['nama_ukm' => $unit];

        // ambil dulu TANPA order khusus
        $rows  = $this->db->runSelectQuery($sql, $cond, [], false);

        if (!$rows) {
            return [];
        }

        // ranking jabatan (bisa kamu tambah kalau ada nama lain)
        $jabatanOrder = [
            'Ketua'          => 1,
            'Wakil Ketua'    => 2,
            'Sekretaris'     => 3,
            'Bendahara'      => 4,

            // untuk divisi lain: koor/koordinator harus paling atas di divisinya
            'Koordinator'    => 1,
            'Koordinator Divisi' => 1,
            'Koor'           => 1,
        ];

        usort($rows, function($a, $b) use ($jabatanOrder) {
            // 1. BPH SELALU DIATAS divisi lain
            $groupA = ($a['divisi'] === 'BPH') ? 0 : 1;
            $groupB = ($b['divisi'] === 'BPH') ? 0 : 1;
            if ($groupA !== $groupB) {
                return $groupA - $groupB;
            }

            // 2. Kalau beda divisi (tapi sama group), urutkan nama divisi
            if ($a['divisi'] !== $b['divisi']) {
                return strcasecmp($a['divisi'], $b['divisi']);
            }

            // 3. Di dalam divisi yang sama, pakai ranking jabatan
            $rankA = $jabatanOrder[$a['jabatan']] ?? 99;
            $rankB = $jabatanOrder[$b['jabatan']] ?? 99;
            if ($rankA !== $rankB) {
                return $rankA - $rankB;
            }

            // 4. Kalau ranking sama, urutkan abjad nama
            return strcasecmp($a['nama_anggota'], $b['nama_anggota']);
        });

        return $rows;
    }

    public function insertOrganisasi($data) {
        $sql = "INSERT INTO ups_organisasi";
        return $this->db->runInsertQuery($sql, $data);
    }

    public function deleteOrganisasi($id) {
        $sql = "DELETE FROM ups_organisasi";
        $cond = ['id_organisasi' => $id];
        return $this->db->runDeleteQuery($sql, $cond);
    }

    public function updateVolunteer($id, $data) {
        $sql = "UPDATE ups_volunteer";
        $cond = ['id_volunteer' => $id];
        return $this->db->runUpdateQuery($sql, $data, $cond);
    }

    public function updateOrganisasi($id, $data) {
        $sql = "UPDATE ups_organisasi";
        $cond = ['id_organisasi' => $id];
        return $this->db->runUpdateQuery($sql, $data, $cond);
    }

}
?>
