<?php

class sidebar_model {
    private $db;
    
    public function __construct(){
        $this->db = new Database;
    }

    public function sidebars($where){
        $sql = 'SELECT * FROM sidebar_view WHERE '.$where.' order by grup_menu_order ASC';
        $this->db->query($sql);
        return $this->db->resultAll();
    }

    public function getPrivUser(){
        $this->db->query("SELECT * FROM user_priv WHERE staff_id=:staff_id");
        $this->db->bind('staff_id', $_SESSION['UkridaID']);
        return $this->db->resultAll();
    }
}
