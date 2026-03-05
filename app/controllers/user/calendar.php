<?php

class Calendar extends Controller {
    public function index() {
        
        $jadwal_model = new calendar_model();
        $jadwal = $jadwal_model->getAllJadwalAktif();

        $data['jadwal'] = $jadwal;
        
        $this->view('_user_framework/header');
        $this->view('_user_framework/profilepop');
        $this->view('user/calendar', $data);
        $this->view('_user_framework/footer');


    }

    public function getJadwalJSON(){
        $jadwal_model = new calendar_model();
        $jadwal = $jadwal_model->getAllJadwalAktif();

        $events = [];
        foreach ($jadwal as $j) {
            $events[] = [
                'title' => $j['title'],
                'start' => $j['date'],
                'description' => $j['description'],
                'category' => $j['category']
            ];
        }

        echo json_encode($events);
    }


}

?>


