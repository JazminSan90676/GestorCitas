<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class EstadosCita extends BaseController {

    public function __construct() {
        parent::__construct();
        $this->load->model('EstadoscitaModel');
    }

    public function index() {
        $data = $this->EstadoscitaModel->obtenerTodos();
        return $this->success('Lista de estados de cita', $data);
    }

    public function ver($id) {
        $item = $this->EstadoscitaModel->obtenerPorId($id);
        if (!$item) return $this->error('Estado no encontrado', 404);
        return $this->success('Estado encontrado', $item);
    }

    public function crear() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['tNombre'])) return $this->error('tNombre es obligatorio');

        $id = $this->EstadoscitaModel->crear([
            'tNombre' => $input['tNombre'],
            'tDescripcion' => $input['tDescripcion'] ?? null
        ]);

        return $this->success('Estado creado', ['id' => $id]);
    }

    public function actualizar($id) {
        $input = json_decode(file_get_contents('php://input'), true);
        $item = $this->EstadoscitaModel->obtenerPorId($id);
        if (!$item) return $this->error('Estado no encontrado', 404);

        $this->EstadoscitaModel->actualizar($id, $input);
        return $this->success('Estado actualizado');
    }

    public function eliminar($id) {
        $item = $this->EstadoscitaModel->obtenerPorId($id);
        if (!$item) return $this->error('Estado no encontrado', 404);

        $this->EstadoscitaModel->eliminar($id);
        return $this->success('Estado eliminado');
    }
}
