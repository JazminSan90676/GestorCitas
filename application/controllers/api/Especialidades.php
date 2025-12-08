<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Especialidades extends BaseController {

    public function __construct() {
        parent::__construct();
        $this->load->model('EspecialidadesModel');
    }

    public function index() {
        $data = $this->EspecialidadesModel->obtenerTodos();
        return $this->success('Lista de especialidades', $data);
    }

    public function ver($id) {
        $item = $this->EspecialidadesModel->obtenerPorId($id);
        if (!$item) return $this->error('Especialidad no encontrada', 404);
        return $this->success('Especialidad encontrada', $item);
    }

    public function crear() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['tNombre'])) return $this->error('tNombre es obligatorio');

        $id = $this->EspecialidadesModel->crear([
            'tNombre' => $input['tNombre'],
            'tDescripcion' => $input['tDescripcion'] ?? null
        ]);

        return $this->success('Especialidad creada', ['id' => $id]);
    }

    public function actualizar($id) {
        $input = json_decode(file_get_contents('php://input'), true);
        $item = $this->EspecialidadesModel->obtenerPorId($id);
        if (!$item) return $this->error('Especialidad no encontrada', 404);

        $this->EspecialidadesModel->actualizar($id, $input);
        return $this->success('Especialidad actualizada');
    }

    public function eliminar($id) {
        $item = $this->EspecialidadesModel->obtenerPorId($id);
        if (!$item) return $this->error('Especialidad no encontrada', 404);

        $this->EspecialidadesModel->eliminar($id);
        return $this->success('Especialidad eliminada');
    }
}
