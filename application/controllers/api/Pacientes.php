<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pacientes extends BaseController {

    public function __construct() {
        parent::__construct();
        $this->load->model('PacientesModel');
    }

    // GET /api/pacientes
    public function index() {
        $data = $this->PacientesModel->obtenerTodos();
        return $this->success("Lista de pacientes", $data);
    }

    // GET /api/pacientes/{id}
    public function ver($id) {
        $paciente = $this->PacientesModel->obtenerPorId($id);

        if (!$paciente) {
            return $this->error("Paciente no encontrado", 404);
        }

        return $this->success("Paciente encontrado", $paciente);
    }

    // POST /api/pacientes
    public function crear() {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input || !isset($input['tNombre'])) {
            return $this->error("El nombre es obligatorio");
        }

        $data = [
            'tNombre'         => $input['tNombre'],
            'tApellidoPaterno'=> $input['tApellidoPaterno'] ?? null,
            'tApellidoMaterno'=> $input['tApellidoMaterno'] ?? null,
            'fhNacimiento'    => $input['fhNacimiento'] ?? null,
            'tTelefono'       => $input['tTelefono'] ?? null,
            'tCorreo'         => $input['tCorreo'] ?? null,
            'bActivo'         => 1
        ];

        $id = $this->PacientesModel->crear($data);

        return $this->success("Paciente creado correctamente", ["id" => $id]);
    }

    // PUT /api/pacientes/{id}
    public function actualizar($id) {
        $input = json_decode(file_get_contents('php://input'), true);

        $paciente = $this->PacientesModel->obtenerPorId($id);
        if (!$paciente) {
            return $this->error("Paciente no encontrado", 404);
        }

        $this->PacientesModel->actualizar($id, $input);

        return $this->success("Paciente actualizado correctamente");
    }

    // DELETE /api/pacientes/{id}
    public function eliminar($id) {
        $paciente = $this->PacientesModel->obtenerPorId($id);
        if (!$paciente) {
            return $this->error("Paciente no encontrado", 404);
        }

        $this->PacientesModel->eliminar($id);

        return $this->success("Paciente eliminado");
    }
}
