<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class HistorialModel extends CI_Model {

    private $table = 'bitcitashistorial';

    public function obtenerTodos() {
        return $this->db->get($this->table)->result();
    }

    public function obtenerPorId($id) {
        return $this->db->get_where($this->table, ['eCodHistorial' => $id])->row();
    }

    public function crear($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function eliminar($id) {
        $this->db->where('eCodHistorial', $id);
        return $this->db->delete($this->table);
    }
}
