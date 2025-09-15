<?php

class card extends Controller {
    private $breadcrum;

    public function __construct() {
        $bread['folder'] = basename(__DIR__);
        $bread['class'] = get_class();
        $this->breadcrum = $bread;
    }

    public function index() {
        $allowed = Controller::allowed_cached(MENU["other_design"]["id"], MENU["other_design"]["child"]["card"]);
        
        if($allowed["read"]) {
            $data["allowed"]["insert"] = $allowed["insert"];
            $data["allowed"]["update"] = $allowed["update"];
            $data["allowed"]["delete"] = $allowed["delete"];

            $this->view('_framework/html_head');
            $this->view('_framework/navbar');
            $this->view('_framework/sidebar');
            $this->view('_framework/breadcrumb', $this->breadcrum);
            $this->view('other_design/card', $data);
            $this->view('_framework/footer');
        } else {
            Flasher::setFlash("<strong>Sorry,</strong> you are not allowed to view 'Card' page", 'danger');

            header("Location: ".BASE_URL, true);
            exit();
        }
    }

}

?>