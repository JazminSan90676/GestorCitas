<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class EspecialidadesModel extends CI_Model {

    private $table = 'catespecialidades';

    public function obtenerTodos() {
        return $this->db->get($this->table)->result();
    }

    public function obtenerPorId($id) {
        return $this->db->get_where($this->table, ['eCodEspecialidad' => $id])->row();
    }

    public function crear($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function actualizar($id, $data) {
        $this->db->where('eCodEspecialidad', $id);
        return $this->db->update($this->table, $data);
    }

    public function eliminar($id) {
        $this->db->where('eCodEspecialidad', $id);
        return $this->db->delete($this->table);
    }
}
