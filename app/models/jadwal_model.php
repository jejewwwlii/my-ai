<?php

class jadwal_model {
    private $db;
    
    public function __construct(){
        $this->db = new MyQuery();
    }

    public function getAllJadwal($cond = null, $extra = null, $checkSize = true, $debug = 0){
        $sql="SELECT * FROM jadwal";
        $cond['status'] = 1;
        $extra['order'] = "title ASC";
        $result = $this->db->runSelectQuery($sql, $cond, $extra, $checkSize , $debug);
        return $result;
    }

    public function getJadwalById($id, $debug = 0){
        $sql   = "SELECT * FROM jadwal";
        $cond  = ['id' => $id];
        $result = $this->db->runSelectQuery($sql, $cond, null, false, $debug);
        return $result;
    }

    public function tambahJadwal($data, $debug = 0){    
        $sql = "INSERT INTO jadwal";
        $result = $this->db->runInsertQuery($sql, $data, $debug);
        return $result;
    }

    public function updateJadwal($data, $id_jadwal, $debug = 0){
        $sql = "UPDATE jadwal"; 
        $cond = [
            'id_jadwal' => $id_jadwal
        ];
        $result = $this->db->runUpdateQuery($sql, $data, $cond, null, $debug);
        return $result;
    }

    public function deleteJadwal($id, $debug = 0){
        $sql = "DELETE FROM jadwal"; 
        $cond = [
            'id' => $id
        ];
        $result = $this->db->runDeleteQuery($sql, $cond, null, $debug);
        return $result;
    }


}

?>