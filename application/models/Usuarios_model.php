<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UsuariosModel extends CI_Model {

    private $table = 'sisusuarios';

    public function obtenerPorUsuario($usuario) {
        return $this->db->get_where($this->table, ['tUsuario' => $usuario])->row();
    }

    public function crear($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
}
