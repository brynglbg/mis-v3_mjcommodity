<?php
class App extends MY_Controller{
    public function view($folder = 'dashboard', $file = 'index'){
        $data = [
            'date' => date('Y-m-d H:i:s')
        ];
        $this->render_view('app', $folder, $file, $data);
    }
}