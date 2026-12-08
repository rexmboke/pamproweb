<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reporte_model extends CI_Model {

    public function obtener_prestamos($filtros = [])
    {
        $this->db->select('
            p.id_prestamo,
            p.id_equipo,
            p.no_control,
            p.nombre_solicitante,
            p.fecha_prestamo,
            p.fecha_devolucion_estimada,
            p.fecha_devolucion_real,
            p.estatus_prestamo,
            e.codigo_inventario,
            e.nombre_equipo,
            COALESCE(c.nombre, e.categoria) AS categoria,
            e.estado AS estado_equipo
        ');
        $this->db->from('prestamos p');
        $this->db->join('equipos e', 'e.id_equipo = p.id_equipo');
        $this->db->join('categorias c', 'c.id_categoria = e.id_categoria', 'left');

        if (!empty($filtros['fecha_inicio']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filtros['fecha_inicio']))
        {
            $this->db->where('p.fecha_prestamo >=', $filtros['fecha_inicio'] . ' 00:00:00');
        }

        if (!empty($filtros['fecha_fin']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filtros['fecha_fin']))
        {
            $this->db->where('p.fecha_prestamo <=', $filtros['fecha_fin'] . ' 23:59:59');
        }

        if (!empty($filtros['solicitante']))
        {
            $this->db->group_start();
            $this->db->like('p.nombre_solicitante', $filtros['solicitante']);
            $this->db->or_like('p.no_control', $filtros['solicitante']);
            $this->db->group_end();
        }

        if (!empty($filtros['estatus']))
        {
            $this->db->where('p.estatus_prestamo', $filtros['estatus']);
        }

        $this->db->order_by('p.fecha_prestamo', 'DESC');

        $query = $this->db->get();
        return $query->result_array();
    }
}
