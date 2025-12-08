<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Citas extends BaseController {

    public function __construct() {
        parent::__construct();
        $this->load->model('CitasModel');
    }

    // GET /api/citas?peCodPaciente=&peCodMedico=&pFechaInicio=&pFechaFin=
    public function index() {
        $peCodPaciente = $this->input->get('peCodPaciente');
        $peCodMedico = $this->input->get('peCodMedico');
        $pFechaInicio = $this->input->get('pFechaInicio');
        $pFechaFin = $this->input->get('pFechaFin');

        $data = $this->CitasModel->consultar($peCodPaciente, $peCodMedico, $pFechaInicio, $pFechaFin);
        return $this->success('Lista de citas', $data);
    }

    public function ver($id) {
        $item = $this->CitasModel->obtenerPorId($id);
        if (!$item) return $this->error('Cita no encontrada', 404);
        return $this->success('Cita encontrada', $item);
    }

    // POST /api/citas
    public function crear() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['fhCita'])) return $this->error('fhCita es obligatorio');

        $data = [
            'eCodPaciente' => $input['eCodPaciente'] ?? null,
            'eCodMedico' => $input['eCodMedico'] ?? null,
            'eCodEstadoCita' => $input['eCodEstadoCita'] ?? null,
            'fhCita' => $input['fhCita'],
            'tMotivo' => $input['tMotivo'] ?? null,
            'bActiva' => 1
        ];

        $id = $this->CitasModel->crear($data);
        return $this->success('Cita creada', ['id' => $id]);
    }

    // PUT /api/citas/{id}
    public function actualizar($id) {
        $input = json_decode(file_get_contents('php://input'), true);
        $item = $this->CitasModel->obtenerPorId($id);
        if (!$item) return $this->error('Cita no encontrada', 404);

        $this->CitasModel->actualizar($id, $input);
        return $this->success('Cita actualizada');
    }

    // DELETE /api/citas/{id} -> soft delete
    public function eliminar($id) {
        $item = $this->CitasModel->obtenerPorId($id);
        if (!$item) return $this->error('Cita no encontrada', 404);

        $this->CitasModel->eliminar($id);
        return $this->success('Cita eliminada (inactiva)');
    }
}
