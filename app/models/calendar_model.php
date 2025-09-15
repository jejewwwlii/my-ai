<?php
class calendar_model {
    private $db;

    public function __construct(){
        $this->db = new MyQuery();
    }

    public function getAllJadwalAktif($debug = 0){
        $sql = "SELECT * FROM jadwal WHERE status = 1 ORDER BY date ASC";
        $result = $this->db->runSelectQuery($sql, [], null, true, $debug);
        return $result;
    }
}
?>
