<?php

require_once __DIR__ . '/Database.php';

class MyQuery{
    private $db;
    private $sql;
    private $sql2;
    private $debug;
    private $cond;

    public function __construct($dbase = 'default'){
        $this->db = new Database($dbase);
    }
    
    public function runInsertQuery($sql = null, $data = null, $debug = 0){
        $this->sql = $sql;
        $this->sql2 = "";
        $this->data = $data;
        $this->debug = $debug;
        if(empty($this->sql) || empty($this->data)){
            if($this->debug){
                var_dump($this->sql);
                var_dump('empty');
                die();
            }
            return false;
        }else{
            $i=0;
            $this->sql .= '(';
            $this->sql2 = ")VALUES(";
            foreach ($data as $key => $value) {
                if($i != 0){
                    $this->sql .= ", ";
                    $this->sql2 .= ", ";
                }
                $this->sql .= $key;
                $this->sql2 .= ":data_".$i;
                $i++;
            }
            $this->sql .= $this->sql2.")";
            if($debug){
                $rawsql = $this->sql;
                $runningsql = $this->sql;
                $dataText = "";
                if($this->data != null){
                    $i = 0;
                    $dataText .= 'Data : <br><br>';
                    foreach ($this->data as $key => $value) {
                        $dataText .= $key.' - [data'.$i.'] : '.$value.'<br>';
                        $runningsql = str_replace(":data_{$i}", "'{$value}'", $runningsql);
                        $i++;
                    }
                }else{
                    $dataText .= 'Data : none';
                }
                echo 'Raw SQL : '.$rawsql.'<br>';
                echo '<br>=============<br><br>';
                echo 'Running SQL : '.$runningsql.'<br>';
                echo '<br>=============<br><br>';
                echo $dataText;
                echo '<br><br>=============<br>';
                die();
            }
            
            $this->db->query($this->sql);
            $i = 0;
            foreach ($this->data as $key => $value) {
                $this->db->bind('data_'.$i, $value);
                $i++;
            }
            $this->db->execute();
            if($this->db->rowCount() > 0){
                $this->sql = "SELECT LAST_INSERT_ID() as id_master";
                $this->db->query($this->sql);
                $this->db->execute();
                return $this->db->result();
            }else{
                return 0;
            }
        }
    }

    public function runSelectQuery($sql = null, $cond = null, $extra = null, $checkSize = true, $debug = 0){
        $this->sql = $sql;
        $this->cond = $cond;
        $this->extra = $extra;
        $this->checkSize = $checkSize;
        $this->debug = $debug;
        if(empty($this->sql)){
            if($this->debug){
                var_dump($this->sql);
                var_dump('empty');
                die();
            }
            return false;
        }else{
            $i = 0;
            if($this->cond != null){
                foreach ($this->cond as $key => $value){
                    if($i == 0){
                        $this->sql .= " where ";
                    }else{
                        $this->sql .= " and ";
                    }
                    $this->sql .= $key." = :data".$i;
                    $i++;
                }
            }
            if($this->extra != null){
                if(!empty($this->extra['query'])){
                    if($i == 0){
                        $this->sql .= " where ";
                    }else{
                        $this->sql .= " and ";
                    }
                    $this->sql .= $this->extra['query'];
                }

                if(!empty($this->extra['group_by'])){
                    $this->sql .= ' group by '.$this->extra['group_by'];
                }
                
                if(!empty($this->extra['order'])){
                    $this->sql .= ' order by '.$this->extra['order'];
                }
                
                if(!empty($this->extra['limit'])){
                    $this->sql .= ' limit '.$this->extra['limit'];
                }

                if(!empty($this->extra['offset'])){
                    $this->sql .= ' offset '.$this->extra['offset'];
                }

            }
            if($this->debug){
                var_dump($this->cond);
                var_dump($this->extra);
                $i = 0;
                $rawsql = $this->sql;
                $runningsql = $this->sql;
                $condText = "";
                if($this->cond != null){
                    $condText .= 'Cond : <br><br>';
                    foreach ($this->cond as $key => $value) {
                        $condText .= $key.' - [data'.$i.'] : '.$value.'<br>';
                        $runningsql = str_replace(":data{$i}", "'{$value}'", $runningsql);
                        $i++;
                    }
                }else{
                    $condText .= 'Cond : none';
                }
                $extraText = "";
                if($this->extra != null){
                    $extraText .= 'Extra : <br><br>';
                    foreach ($this->extra as $key => $value) {
                        $extraText .= $key.' : '.$value.'<br>';

                        if(!empty($value['query'])){
                            if($i == 0){
                                $runningsql .= " where ";
                            }else{
                                $runningsql .= " and ";
                            }
                            $runningsql .= $value['query'];
                        }
        
                        if(!empty($value['group_by'])){
                            $runningsql .= ' group by '.$value['group_by'];
                        }
                        
                        if(!empty($value['order'])){
                            $runningsql .= ' order by '.$value['order'];
                        }
                        
                        if(!empty($value['limit'])){
                            $runningsql .= ' limit '.$value['limit'];
                        }
        
                        if(!empty($value['offset'])){
                            $runningsql .= ' offset '.$value['offset'];
                        }
                    }
                }else{
                    $extraText .= 'Extra : none';
                }
                echo 'Raw SQL : '.$rawsql.'<br>';
                echo '<br>=============<br><br>';
                echo 'Running SQL : '.$runningsql.'<br>';
                echo '<br>=============<br><br>';
                echo $condText;
                echo '<br><br>=============<br><br>';
                echo $extraText;
                echo '<br><br>=============<br>';
                die();
            }
            $this->db->query($this->sql);
            if($this->cond != null){
                $i = 0;
                foreach ($this->cond as $key => $value) {
                    $this->db->bind('data'.$i, $value);
                    $i++;
                }
            }
            $result = $this->db->resultAll();
            if($this->checkSize){
                return (sizeof($result) == 1) ? $result[0] : $result;
            }else{
                return $result;
            }
        }
    }

    public function runUpdateQuery($sql = null, $data = null, $cond = null, $extra = null, $debug = 0){
        $this->sql = $sql;
        $this->data = $data;
        $this->cond = $cond;
        $this->extra = $extra;
        $this->debug = $debug;
        if(empty($this->sql) || (empty($this->cond) && empty($this->extra))){
            if($debug){
                var_dump($this->sql);
                var_dump($this->cond);
                var_dump($this->extra);
                var_dump('empty');
                die();
            }
            return false;
        }else{
            $i=0;
            foreach ($this->data as $key => $value) {
                if($i==0){
                    $this->sql .= " SET ";
                }else{
                    $this->sql .= " , ";
                }
                $this->sql .= $key."=:data_".$i;
                $i++;
            }
            $j=0;
            
            if($this->cond != null){
                foreach ($this->cond as $key => $value) {
                    if($j==0){
                        $this->sql .= " where ";
                    }else{
                        $this->sql .= " and ";
                    }
                    $this->sql .= $key."=:data2_".$j;
                    $j++;
                }
            }
            if($this->extra != null){
                if($extra != null){
                    if(!empty($extra['query'])){
                        if($j == 0){
                            $this->sql .= " where ";
                        }else{
                            $this->sql .= " and ";
                        }
                        $this->sql .= $extra['query'];
                    }
                }
            }
            $this->db->query($this->sql);
            $j=0;
            foreach ($this->data as $key => $value) {
                $this->db->bind('data_'.$j, $value);
                $j++;
            }
            $j=0;
            
            if($this->cond != null){
                foreach ($this->cond as $key => $value) {
                    $this->db->bind('data2_'.$j, $value);
                    $j++;
                }
            }
            if($this->debug){
                var_dump($this->cond);
                var_dump($this->data);
                var_dump($this->extra);
                $rawsql = $this->sql;
                $runningsql = $this->sql;
                $condText = "";
                $dataText = "";
                if($this->data != null){
                    $i = 0;
                    $dataText .= 'Data : <br><br>';
                    foreach ($this->data as $key => $value) {
                        $dataText .= $key.' - [data'.$i.'] : '.$value.'<br>';
                        $runningsql = str_replace(":data_{$i}", "'{$value}'", $runningsql);
                        $i++;
                    }
                }else{
                    $dataText .= 'Data : none';
                }
                if($this->cond != null){
                    $i = 0;
                    $condText .= 'Cond : <br><br>';
                    foreach ($this->cond as $key => $value) {
                        $condText .= $key.' - [cond'.$i.'] : '.$value.'<br>';
                        $runningsql = str_replace(":data2_{$i}", "'{$value}'", $runningsql);
                        $i++;
                    }
                }else{
                    $condText .= 'Cond : none';
                }
                $extraText = "";
                if($this->extra != null){
                    $extraText .= 'Extra : <br><br>';
                    foreach ($this->extra as $key => $value) {
                        $extraText .= $key.' : '.$value.'<br>';
                    }
                }else{
                    $extraText .= 'Extra : none';
                }
                echo 'Raw SQL : '.$rawsql.'<br>';
                echo '<br>=============<br><br>';
                echo 'Running SQL : '.$runningsql.'<br>';
                echo '<br>=============<br><br>';
                echo $condText;
                echo '<br>=============<br><br>';
                echo $dataText;
                echo '<br><br>=============<br><br>';
                echo $extraText;
                echo '<br><br>=============<br>';
                die();
            }
            $this->db->execute();
            return $this->db->rowCount();
        }
        
    }

    public function runDeleteQuery($sql = null, $cond = null, $extra = null, $debug = 0){
        $this->sql = $sql;
        $this->cond = $cond;
        $this->extra = $extra;
        $this->debug = $debug;
        if(empty($this->sql) || (empty($this->cond) && empty($this->extra))){
            if($this->debug){
                var_dump($this->sql);
                var_dump($this->cond);
                var_dump($this->extra);
                var_dump('empty');
                die();
            }
            return false;
        }else{
            $i = 0;
            if($this->cond != null){
                foreach ($this->cond as $key => $value){
                    if($i == 0){
                        $this->sql .= " where ";
                    }else{
                        $this->sql .= " and ";
                    }
                    $this->sql .= $key." = :data".$i;
                    $i++;
                }
            }
            if($this->extra != null){
                if(!empty($this->extra['query'])){
                    if($i == 0){
                        $this->sql .= " where ";
                    }else{
                        $this->sql .= " and ";
                    }
                    $this->sql .= $this->extra['query'];
                }

            }
            if($this->debug){
                var_dump($this->cond);
                var_dump($this->extra);
                $i = 0;
                $rawsql = $this->sql;
                $runningsql = $this->sql;
                $condText = "";
                if($this->cond != null){
                    $condText .= 'Cond : <br><br>';
                    foreach ($this->cond as $key => $value) {
                        $condText .= $key.' - [data'.$i.'] : '.$value.'<br>';
                        $runningsql = str_replace(":data{$i}", "'{$value}'", $runningsql);
                        $i++;
                    }
                }else{
                    $condText .= 'Cond : none';
                }
                $extraText = "";
                if($this->extra != null){
                    $extraText .= 'Extra : <br><br>';
                    foreach ($this->extra as $key => $value) {
                        $extraText .= $key.' : '.$value.'<br>';
                    }
                }else{
                    $extraText .= 'Extra : none';
                }
                echo 'Raw SQL : '.$rawsql.'<br>';
                echo '<br>=============<br><br>';
                echo 'Running SQL : '.$runningsql.'<br>';
                echo '<br>=============<br><br>';
                echo $condText;
                echo '<br><br>=============<br><br>';
                echo $extraText;
                echo '<br><br>=============<br>';
                die();
            }
            $this->db->query($this->sql);
            if($this->cond != null){
                $i = 0;
                foreach ($this->cond as $key => $value) {
                    $this->db->bind('data'.$i, $value);
                    $i++;
                }
            }
            $result = $this->db->result();
            return $result;
            // return $this->db->execute();

        }
    }

    public function runStoredProcedured($sql = null, $cond = null, $debug = 0, $checkSize = true, $emultate_prepares = false){
        $this->cond = $cond;
        $this->checkSize = $checkSize;
        $this->debug = $debug;
        if ($emultate_prepares) {
            $this->db->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
        }
        if(empty($sql)){
            if($this->debug){
                var_dump($sql);
                var_dump('empty');
                die();
            }
            return false;
        }else{
            $i = 0;
            $this->sql = "CALL {$sql}(";
            if($this->cond != null){
                foreach ($this->cond as $key => $value){
                    $this->sql .= ":data".$i;
                    if(!empty(next($this->cond))){
                        $this->sql .= ", ";
                    }
                    $i++;
                }
            }
            $this->sql .= ")";
            if($this->debug){
                var_dump($this->cond);
                $i = 0;
                echo 'SQL : '.$this->sql.'<br>';
                echo '<br>=============<br><br>';
                if($this->cond != null){
                    echo 'Cond : <br><br>';
                    foreach ($this->cond as $key => $value) {
                        echo $key.' - [data'.$i.'] : '.$value.'<br>';
                    }
                }else{
                    echo 'Cond : none';
                }
                echo '<br><br>=============<br>';
                die();
            }
            $this->db->query($this->sql);
            if($this->cond != null){
                $i = 0;
                foreach ($this->cond as $key => $value) {
                    $this->db->bind('data'.$i, $value);
                    $i++;
                }
            }
            $result = $this->db->resultAll();
            if($this->checkSize){
                return (sizeof($result) == 1) ? $result[0] : $result;
            }else{
                return $result;
            }
        }
    }
    public function runDirectQuery($sql, $params = []) {
        $this->db->query($sql); 

        // Bind parameter kalau ada
        if (!empty($params)) {
            foreach ($params as $key => $value) {
                error_log("BIND: $key => $value");
                $this->db->bind($key, $value);
            }
        }

        $this->db->execute(); 

        // Langsung ambil data pakai fetchAll (tanpa execute ulang)
        $data = $this->db->fetchAll(); 

        error_log("HASIL QUERY: " . print_r($data, true));
        return $data;
    }
    public function runExecuteQuery($sql, $params = []) {
        $this->db->query($sql); // Mempersiapkan query
        return $this->db->execute($params); // Mengembalikan jumlah baris yang terpengaruh
    }

    public function __destruct(){
        $this->db = null;
    }

    public function insert($table, $data) {
        $keys = implode(",", array_keys($data));
        $placeholders = ":" . implode(", :", array_keys($data));
        $sql = "INSERT INTO $table ($keys) VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
        return $stmt->execute();
    }

    public function getRow($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllRows($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    }

}