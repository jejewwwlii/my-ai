<?php

class struktur_model {

    private $db;

    public function __construct() {
        $this->db = new MyQuery();
    }

    public function getAllStruktur() {

        return $this->db->runSelectQuery(
            "SELECT * FROM ups_struktur",
            null,
            ['order' => 'jenis ASC'], 
            false
        );
    }
}

?>
