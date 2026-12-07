<?php
class MY_Controller extends CI_Controller{
    public function __construct(){
        parent::__construct();
        date_default_timezone_set(view_timezone());
    }
    protected function render_view($controller, $folder, $file, $data = []){
        $view_data = [
            'controller' => $controller,
            'body' => $this->load->view(
                "{$controller}/{$folder}/{$file}",
                $data,
                true
            )
        ];
        $this->load->view('temps/wrapper', $view_data);
    }
}