<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Historial extends BaseController {

    public function __construct() {
        parent::__construct();
        $this->load->model('HistorialModel');
    }

    public function index() {
        $data = $this->HistorialModel->obtenerTodos();
        return $this->success('Lista de historial', $data);
    }

    public function ver($id) {
        $item = $this->HistorialModel->obtenerPorId($id);
        if (!$item) return $this->error('Registro no encontrado', 404);
        return $this->success('Registro encontrado', $item);
    }

    public function crear() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['eCodCita'])) return $this->error('eCodCita es obligatorio');

        $id = $this->HistorialModel->crear([
            'eCodCita' => $input['eCodCita'],
            'tAccion' => $input['tAccion'] ?? null,
            'tComentario' => $input['tComentario'] ?? null
        ]);

        return $this->success('Registro de historial creado', ['id' => $id]);
    }

    public function eliminar($id) {
        $item = $this->HistorialModel->obtenerPorId($id);
        if (!$item) return $this->error('Registro no encontrado', 404);

        $this->HistorialModel->eliminar($id);
        return $this->success('Registro eliminado');
    }
}
