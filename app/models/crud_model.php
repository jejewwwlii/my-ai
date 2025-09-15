<?php

class crud_model {
    
    private $db;

    public function __construct($dbase = 'default'){
        if ($dbase == 'default') {
            $this->db = new Database;
        }else{
            $this->db = new Database($dbase);
        }
    }

    public function insert($table, $data){
        //generate sql query
        $sql = 'INSERT INTO '.$table.' (';
        foreach ($data as $key => $value) {
            $sql .= '`'.$key.'`,';
        }
        $sql = rtrim($sql,",");
        $sql .= ') VALUES (';
        foreach ($data as $key => $value) {
            $sql .= ':'.$key.', ';
        }
        $sql = rtrim($sql,", ");
        $sql .= ');';

        // prepare sql query
        $this->db->query($sql);
        foreach ($data as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function update($table, $data, $where){
        //generate sql query
        $sql = 'UPDATE '.$table.' SET ';
        foreach ($data as $key => $value) {
            $sql .= '`'.$key.'` = :'.$key.', ';
        }
        $sql = rtrim($sql,", ");

        $sql .= ' WHERE '.$where;
        // echo $sql;
        // prepare sql query
        $this->db->query($sql);
        foreach ($data as $key => $value) {
            $this->db->bind($key, $value);
        }
        
        $this->db->execute();
        return $this->db->rowCount();
    }


    public function delete($table, $where){
        //generate sql query
        $sql = 'DELETE FROM '.$table;
        $sql .= ' WHERE '.$where;
        
        // prepare sql query
        $this->db->query($sql);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
