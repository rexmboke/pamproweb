<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mantenimiento_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Equipo_model');
    }

    public function obtener_todos($filtros = [])
    {
        $this->db->select('m.*, e.codigo_inventario, e.nombre_equipo, e.estado AS estado_equipo, e.existencias, COALESCE(c.nombre, e.categoria) AS nombre_categoria');
        $this->db->from('mantenimientos m');
        $this->db->join('equipos e', 'e.id_equipo = m.id_equipo');
        $this->db->join('categorias c', 'c.id_categoria = e.id_categoria', 'left');

        if (!empty($filtros['buscar']))
        {
            $this->db->group_start();
            $this->db->like('e.codigo_inventario', $filtros['buscar']);
            $this->db->or_like('e.nombre_equipo', $filtros['buscar']);
            $this->db->or_like('m.tipo_falla', $filtros['buscar']);
            $this->db->or_like('m.tecnico_responsable', $filtros['buscar']);
            $this->db->group_end();
        }

        if (!empty($filtros['estatus']))
        {
            $this->db->where('m.estatus', $filtros['estatus']);
        }

        $this->db->order_by('m.fecha_reporte', 'DESC');
        $this->db->order_by('m.id_mantenimiento', 'DESC');
        return $this->db->get()->result_array();
    }

    public function obtener_por_id($id_mantenimiento)
    {
        $this->db->select('m.*, e.codigo_inventario, e.nombre_equipo');
        $this->db->from('mantenimientos m');
        $this->db->join('equipos e', 'e.id_equipo = m.id_equipo');
        $this->db->where('m.id_mantenimiento', (int) $id_mantenimiento);
        return $this->db->get()->row_array();
    }

    public function obtener_resumen()
    {
        $resumen = [
            'total'         => 0,
            'en_revision'   => 0,
            'en_reparacion' => 0,
            'reparado'      => 0,
            'no_funciona'   => 0
        ];

        $this->db->select('estatus, COUNT(*) AS cantidad');
        $this->db->group_by('estatus');
        $filas = $this->db->get('mantenimientos')->result_array();

        foreach ($filas as $f)
        {
            $cant = (int) $f['cantidad'];
            $resumen['total'] += $cant;
            if (isset($resumen[$f['estatus']]))
            {
                $resumen[$f['estatus']] = $cant;
            }
        }

        return $resumen;
    }

    public function insertar($data)
    {
        $this->db->trans_start();
        $this->db->insert('mantenimientos', $data);
        $this->Equipo_model->sincronizar_estado_automatico((int) $data['id_equipo']);
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function actualizar($id_mantenimiento, $data)
    {
        $anterior = $this->obtener_por_id($id_mantenimiento);
        if (!$anterior)
        {
            return FALSE;
        }

        $this->db->trans_start();
        $this->db->where('id_mantenimiento', (int) $id_mantenimiento);
        $this->db->update('mantenimientos', $data);

        if ((int) $anterior['id_equipo'] !== (int) $data['id_equipo'])
        {
            $this->Equipo_model->sincronizar_estado_automatico((int) $anterior['id_equipo']);
        }
        $this->Equipo_model->sincronizar_estado_automatico((int) $data['id_equipo']);

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function cambiar_estatus($id_mantenimiento, $estatus)
    {
        $reg = $this->obtener_por_id($id_mantenimiento);
        if (!$reg)
        {
            return FALSE;
        }

        $update = ['estatus' => $estatus];
        if (in_array($estatus, ['reparado', 'no_funciona'], TRUE))
        {
            $update['fecha_resolucion'] = date('Y-m-d H:i:s');
        }
        else
        {
            $update['fecha_resolucion'] = NULL;
        }

        $this->db->trans_start();
        $this->db->where('id_mantenimiento', (int) $id_mantenimiento);
        $this->db->update('mantenimientos', $update);
        $this->Equipo_model->sincronizar_estado_automatico((int) $reg['id_equipo']);
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function eliminar($id_mantenimiento)
    {
        $reg = $this->obtener_por_id($id_mantenimiento);
        if (!$reg)
        {
            return FALSE;
        }

        $this->db->trans_start();
        $this->db->where('id_mantenimiento', (int) $id_mantenimiento);
        $this->db->delete('mantenimientos');
        $this->Equipo_model->sincronizar_estado_automatico((int) $reg['id_equipo']);
        $this->db->trans_complete();
        return $this->db->trans_status();
    }
}
