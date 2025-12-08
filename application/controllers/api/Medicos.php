<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Medicos extends BaseController {

    public function __construct() {
        parent::__construct();
        $this->load->model('MedicosModel');
    }

    public function index() {
        $data = $this->MedicosModel->obtenerTodos();
        return $this->success('Lista de medicos', $data);
    }

    public function ver($id) {
        $item = $this->MedicosModel->obtenerPorId($id);
        if (!$item) return $this->error('Medico no encontrado', 404);
        return $this->success('Medico encontrado', $item);
    }

    public function crear() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['tNombre'])) return $this->error('tNombre es obligatorio');

        $id = $this->MedicosModel->crear([
            'tNombre' => $input['tNombre'],
            'tApellidoPaterno' => $input['tApellidoPaterno'] ?? null,
            'tApellidoMaterno' => $input['tApellidoMaterno'] ?? null,
            'eCodEspecialidad' => $input['eCodEspecialidad'] ?? null,
            'tTelefono' => $input['tTelefono'] ?? null,
            'bActivo' => $input['bActivo'] ?? 1
        ]);

        return $this->success('Medico creado', ['id' => $id]);
    }

    public function actualizar($id) {
        $input = json_decode(file_get_contents('php://input'), true);
        $med = $this->MedicosModel->obtenerPorId($id);
        if (!$med) return $this->error('Medico no encontrado', 404);

        $this->MedicosModel->actualizar($id, $input);
        return $this->success('Medico actualizado');
    }

    public function eliminar($id) {
        $med = $this->MedicosModel->obtenerPorId($id);
        if (!$med) return $this->error('Medico no encontrado', 404);

        $this->MedicosModel->eliminar($id);
        return $this->success('Medico eliminado');
    }
}
