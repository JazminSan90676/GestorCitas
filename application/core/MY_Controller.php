<?php
class MY_Controller extends CI_Controller {

    protected function response($data, $status = 200) {
        http_response_code($status);
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit;
    }
}
