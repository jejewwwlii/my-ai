<?php

class select extends Controller{

    public function __construct(){
        $this->selectModel = new select_model;
    }

    public function selectJenisIdentitas() {
        if(isset($_POST['search'])) {
            $search = $_POST['search'];
        } else {
            $search = '';
        }

        $result = $this->selectModel->selectJenisIdentitas($search);
        echo json_encode($result);
    }

    public function selectKota() {
        if(isset($_POST['search'])) {
            $search = $_POST['search'];
        } else {
            $search = '';
        }

        $result = $this->selectModel->selectKota($search);
        echo json_encode($result);
    }

}

?>