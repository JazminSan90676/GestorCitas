<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Horarios extends BaseController {

    public function __construct() {
        parent::__construct();
        $this->load->model('HorariosModel');
    }

    public function index() {
        $data = $this->HorariosModel->obtenerTodos();
        return $this->success('Lista de horarios', $data);
    }

    public function ver($id) {
        $item = $this->HorariosModel->obtenerPorId($id);
        if (!$item) return $this->error('Horario no encontrado', 404);
        return $this->success('Horario encontrado', $item);
    }

    public function crear() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['eCodMedico'])) return $this->error('eCodMedico es obligatorio');

        $id = $this->HorariosModel->crear([
            'eCodMedico' => $input['eCodMedico'],
            'tDiaSemana' => $input['tDiaSemana'] ?? null,
            'tmHoraInicio' => $input['tmHoraInicio'] ?? null,
            'tmHoraFin' => $input['tmHoraFin'] ?? null
        ]);

        return $this->success('Horario creado', ['id' => $id]);
    }

    public function actualizar($id) {
        $input = json_decode(file_get_contents('php://input'), true);
        $item = $this->HorariosModel->obtenerPorId($id);
        if (!$item) return $this->error('Horario no encontrado', 404);

        $this->HorariosModel->actualizar($id, $input);
        return $this->success('Horario actualizado');
    }

    public function eliminar($id) {
        $item = $this->HorariosModel->obtenerPorId($id);
        if (!$item) return $this->error('Horario no encontrado', 404);

        $this->HorariosModel->eliminar($id);
        return $this->success('Horario eliminado');
    }
}
