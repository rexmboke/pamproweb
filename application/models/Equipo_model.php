<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Equipo_model extends CI_Model {

    public function insertar_equipo($data)
    {
        return $this->db->insert('equipos', $data);
    }

    public function obtener_disponibles()
    {
        $this->db->where('estado', 'disponible');
        $this->db->where('existencias >', 0);
        $this->db->order_by('nombre_equipo', 'ASC');
        return $this->db->get('equipos')->result_array();
    }

    public function obtener_todos($filtros = [])
    {
        $this->db->select('e.*, COALESCE(c.nombre, e.categoria) AS nombre_categoria');
        $this->db->from('equipos e');
        $this->db->join('categorias c', 'c.id_categoria = e.id_categoria', 'left');

        if (!empty($filtros['buscar']))
        {
            $this->db->group_start();
            $this->db->like('e.codigo_inventario', $filtros['buscar']);
            $this->db->or_like('e.nombre_equipo', $filtros['buscar']);
            $this->db->or_like('e.categoria', $filtros['buscar']);
            $this->db->or_like('c.nombre', $filtros['buscar']);
            $this->db->group_end();
        }

        if (!empty($filtros['id_categoria']))
        {
            $this->db->where('e.id_categoria', (int) $filtros['id_categoria']);
        }

        if (!empty($filtros['estado']))
        {
            $this->db->where('e.estado', $filtros['estado']);
        }

        $this->db->order_by('e.id_equipo', 'DESC');
        return $this->db->get()->result_array();
    }

    public function obtener_activos_inventario()
    {
        $this->db->where('estado !=', 'baja');
        $this->db->order_by('nombre_equipo', 'ASC');
        return $this->db->get('equipos')->result_array();
    }

    public function obtener_por_id($id_equipo)
    {
        return $this->db->get_where('equipos', ['id_equipo' => (int) $id_equipo])->row_array();
    }

    public function existe_codigo($codigo, $excluir_id = NULL)
    {
        $this->db->where('codigo_inventario', strtoupper($codigo));
        if ($excluir_id !== NULL)
        {
            $this->db->where('id_equipo !=', (int) $excluir_id);
        }
        return $this->db->count_all_results('equipos') > 0;
    }

    public function actualizar_equipo($id_equipo, $data)
    {
        $this->db->where('id_equipo', (int) $id_equipo);
        return $this->db->update('equipos', $data);
    }

    public function actualizar_estado($id_equipo, $estado)
    {
        $this->db->where('id_equipo', (int) $id_equipo);
        return $this->db->update('equipos', ['estado' => $estado]);
    }

    public function ajustar_existencias($id_equipo, $delta)
    {
        $equipo = $this->obtener_por_id($id_equipo);
        if (!$equipo)
        {
            return FALSE;
        }
        $nuevo_stock = (int) $equipo['existencias'] + (int) $delta;
        if ($nuevo_stock < 0)
        {
            return FALSE;
        }
        $this->db->where('id_equipo', (int) $id_equipo);
        return $this->db->update('equipos', ['existencias' => $nuevo_stock]);
    }

    public function tiene_prestamos($id_equipo)
    {
        $this->db->where('id_equipo', (int) $id_equipo);
        return $this->db->count_all_results('prestamos') > 0;
    }

    public function tiene_prestamo_activo($id_equipo, $excluir_id_prestamo = NULL)
    {
        $this->db->where('id_equipo', (int) $id_equipo);
        $this->db->where('estatus_prestamo', 'activo');
        if ($excluir_id_prestamo !== NULL)
        {
            $this->db->where('id_prestamo !=', (int) $excluir_id_prestamo);
        }
        return $this->db->count_all_results('prestamos') > 0;
    }

    public function sincronizar_estado_automatico($id_equipo)
    {
        $id = (int) $id_equipo;

        $this->db->where('id_equipo', $id);
        $this->db->where('estatus', 'no_funciona');
        if ($this->db->count_all_results('mantenimientos') > 0)
        {
            return $this->actualizar_estado($id, 'baja');
        }

        $this->db->where('id_equipo', $id);
        $this->db->where_in('estatus', ['en_revision', 'en_reparacion']);
        if ($this->db->count_all_results('mantenimientos') > 0)
        {
            return $this->actualizar_estado($id, 'mantenimiento');
        }

        if ($this->tiene_prestamo_activo($id))
        {
            return $this->actualizar_estado($id, 'prestado');
        }

        return $this->actualizar_estado($id, 'disponible');
    }

    public function eliminar_equipo($id_equipo)
    {
        $this->db->where('id_equipo', (int) $id_equipo);
        return $this->db->delete('equipos');
    }

    public function obtener_resumen()
    {
        $resumen = [
            'total'            => 0,
            'total_existencias'=> 0,
            'disponible'       => 0,
            'prestado'         => 0,
            'mantenimiento'    => 0,
            'baja'             => 0,
            'stock_bajo'       => 0
        ];

        $equipos = $this->db->get('equipos')->result_array();
        foreach ($equipos as $eq)
        {
            $resumen['total']++;
            $resumen['total_existencias'] += (int) $eq['existencias'];
            if (isset($resumen[$eq['estado']]))
            {
                $resumen[$eq['estado']]++;
            }
            if ($eq['estado'] !== 'baja' && (int) $eq['existencias'] <= (int) $eq['stock_minimo'])
            {
                $resumen['stock_bajo']++;
            }
        }

        return $resumen;
    }
}
