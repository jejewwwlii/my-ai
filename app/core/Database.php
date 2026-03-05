<?php

class Database {
    private $host;
    private $user;
    private $pass;
    private $db_name;
    private $typedb;
    //MYSQL = 'mysql'
    //MSSQL = 'sqlsrv'
    private $db;
    private $stmt;

    public function __construct($dbase = 'default', $typedb = 'mysql', $host = null, $user = null, $pass = null, $db_name = null){

        if($host !== null) {
            $this->host = $host;
            $this->user = $user;
            $this->pass = $pass;
            $this->db_name = $db_name;
            $this->typedb = $typedb;
        } else {
            $this->host = DATABASE[$dbase]['DB_HOST'];
            $this->user = DATABASE[$dbase]['DB_USER'];
            $this->pass = DATABASE[$dbase]['DB_PASS'];
            $this->db_name = DATABASE[$dbase]['DB_NAME'];
            $this->typedb = DATABASE[$dbase]['DB_TYPE'];
        }

        try {
            if ($this->typedb == 'mysql') {
                $this->db = new PDO($typedb.':host='.$this->host.';dbname='.$this->db_name, $this->user, $this->pass, 
                array(
                    PDO::ATTR_PERSISTENT => true, 
                    PDO::ATTR_EMULATE_PREPARES => false, 
                    PDO::ATTR_TIMEOUT => 30,
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
            }else if($this->typedb == 'sqlsrv'){
                $this->db = new PDO('sqlsrv:server='.$this->host.';Database='.$this->db_name, $this->user, $this->pass, 
                array(
                    PDO::ATTR_EMULATE_PREPARES => false, 
                    PDO::ATTR_TIMEOUT => 10,
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
            }
        }
        catch (PDOException $e) {
            if (PRODUCTION) {
                print "Terjadi Kesalahan Silahkan Hubungi PTIK SOFTWARE"; 
            }else{
                print "Connection to ".$this->host." failed !". $e->getMessage()."<br>"; 
            }
            die();
        }
    }

    /**
     * 
     * @param int $attribute
     * 
     * @param mixed $value
     * 
     * @return bool — TRUE on success or FALSE on failure.
     * 
     * @link https://php.net/manual/en/pdo.setattribute.php
     * 
     * 
     */
    public function setAttribute($attribute, $value){
        $this->db->setAttribute($attribute, $value);
    }

    public function query($query){
        $this->stmt = $this->db->prepare($query);
    }

    public function bind($param, $value, $type = null){
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;

                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                
                case is_null($value) || $value == '':
                    $type = PDO::PARAM_NULL;
                    break;
                   
                case is_array($value):
                    $type = PDO::PARAM_STR;
                    $value = json_encode($value);
                    break;
                     
                default:
                    $type = PDO::PARAM_STR;
                    break;
            }
        }
        $this->stmt->bindValue($param, $value, $type);
    }

    public function execute($params = null){ 
        try {
            return $this->stmt->execute($params); // Masukkan $params ke sini
        } catch (PDOException $th) {
            throw $th;
        }
    }

    public function resultAll($params = null){ // Tambahkan $params = null
        $this->execute($params); // Masukkan $params ke sini
        $data = $this->stmt->fetchAll(PDO::FETCH_ASSOC);
        return $data;
    }

    public function debugParams(){
        $this->execute();
        $data = $this->stmt->debugDumpParams();
        return $data;
    }
    public function result(){
        $this->execute();
        $data = $this->stmt->fetch(PDO::FETCH_ASSOC);
        return $data;
    }    

    public function rowCount(){
        $data = $this->stmt->rowCount();
        return $data;
    }

    public function callSP($query){
        $this->db->query($query);
    }

    public function __destruct(){
        $this->db = null;
    }

    public function fetchAll() {
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ListTables($schema =  null){
         if (!$schema) {
            $schema = $this->db_name;
        }
        $this->query(
            "SELECT table_name FROM information_schema.tables
             WHERE table_schema = :schema"
        );
        $this->bind(':schema', $schema);
        $rows = $this->resultAll();
        return array_column($rows, 'table_name');
    }

    public function showTables() {
        $this->query("SHOW TABLES");
        $rows = $this->resultAll();
        return array_map('reset', $rows);
    }


}