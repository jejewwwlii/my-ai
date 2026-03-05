<?php
class calendar_model {
    private $db;

    public function __construct(){
        $this->db = new MyQuery();
    }

    public function getAllJadwalAktif() {
        $sql = "SELECT 
                kode_jenis_ibadah AS category,
                title, 
                date, 
                description
            FROM jadwal
            WHERE status = 1";
        $result = $this->db->runSelectQuery($sql, [], null, true, 0);
        return $result;
    }

}
?>
