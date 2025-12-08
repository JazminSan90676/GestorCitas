<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CitasModel extends CI_Model {

    private $table = 'bitcitas';

    public function consultar($peCodPaciente = null, $peCodMedico = null, $pFechaInicio = null, $pFechaFin = null) {
        $this->db->select("c.eCodCita, p.eCodPaciente, CONCAT(p.tNombre, ' ', p.tApellidoPaterno) AS tPaciente, m.eCodMedico, CONCAT(m.tNombre, ' ', m.tApellidoPaterno) AS tMedico, e.tNombre AS tEstado, c.fhCita, c.tMotivo");
        $this->db->from('bitcitas c');
        $this->db->join('catpacientes p', 'c.eCodPaciente = p.eCodPaciente', 'left');
        $this->db->join('catmedicos m', 'c.eCodMedico = m.eCodMedico', 'left');
        $this->db->join('catestadoscita e', 'c.eCodEstadoCita = e.eCodEstadoCita', 'left');
        $this->db->where('c.bActiva', 1);

        if (!empty($peCodPaciente)) {
            $this->db->where('c.eCodPaciente', $peCodPaciente);
        }

        if (!empty($peCodMedico)) {
            $this->db->where('c.eCodMedico', $peCodMedico);
        }

        if (!empty($pFechaInicio) && !empty($pFechaFin)) {
            $this->db->where("DATE(c.fhCita) BETWEEN ", null, false);
            $this->db->where("DATE(c.fhCita) BETWEEN '".$this->db->escape_str($pFechaInicio)."' AND '".$this->db->escape_str($pFechaFin)."'", null, false);
        } else if (!empty($pFechaInicio)) {
            $this->db->where("DATE(c.fhCita) >= '".$this->db->escape_str($pFechaInicio)."'", null, false);
        } else if (!empty($pFechaFin)) {
            $this->db->where("DATE(c.fhCita) <= '".$this->db->escape_str($pFechaFin)."'", null, false);
        }

        $this->db->order_by('c.fhCita', 'DESC');

        return $this->db->get()->result();
    }

    public function obtenerPorId($id) {
        return $this->db->get_where($this->table, ['eCodCita' => $id])->row();
    }

    public function crear($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function actualizar($id, $data) {
        $this->db->where('eCodCita', $id);
        return $this->db->update($this->table, $data);
    }

    public function eliminar($id) {
        // Soft delete: set bActiva = 0
        $this->db->where('eCodCita', $id);
        return $this->db->update($this->table, ['bActiva' => 0]);
    }
}
