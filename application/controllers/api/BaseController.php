<?php
require APPPATH . '/core/MY_Controller.php';

class BaseController extends MY_Controller {

    protected function success($message, $data = []) {
        return $this->response([
            'success' => true,
            'message' => $message,
            'data'    => $data
        ], 200);
    }

    protected function error($message, $code = 400) {
        return $this->response([
            'success' => false,
            'message' => $message
        ], $code);
    }
}
