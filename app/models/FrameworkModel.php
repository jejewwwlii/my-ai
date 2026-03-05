<?php
require_once __DIR__ . '/../core/Database.php';

class FrameworkModel {
    protected $db;

    public function __construct(Database $db = null) {
        $this->db = $db ?: new Database();      
    }

    public function getAllData($schema = null) {
        $tables = $this->db->listTables($schema);
        $all = [];
        foreach ($tables as $tbl) {
            $this->db->query("SELECT * FROM `{$tbl}`");
            $all[$tbl] = $this->db->resultAll();
        }
        return $all;
    }

    public function iterateTables(callable $cb, $schema = null) {
        foreach ($this->db->listTables($schema) as $tbl) {
            $cb($tbl);
        }
    }
}