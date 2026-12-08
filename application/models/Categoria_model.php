<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categoria_model extends CI_Model {

    public function obtener_todas($buscar = '', $solo_activas = FALSE)
    {
        $this->db->select('c.*, COUNT(e.id_equipo) AS total_equipos, COALESCE(SUM(e.existencias), 0) AS total_existencias');
        $this->db->from('categorias c');
        $this->db->join('equipos e', 'e.id_categoria = c.id_categoria OR (e.id_categoria IS NULL AND e.categoria = c.nombre)', 'left');

        if ($buscar !== '')
        {
            $this->db->group_start();
            $this->db->like('c.nombre', $buscar);
            $this->db->or_like('c.descripcion', $buscar);
            $this->db->group_end();
        }

        if ($solo_activas)
        {
            $this->db->where('c.activo', 1);
        }

        $this->db->group_by('c.id_categoria');
        $this->db->order_by('c.nombre', 'ASC');
        return $this->db->get()->result_array();
    }

    public function obtener_activas()
    {
        $this->db->where('activo', 1);
        $this->db->order_by('nombre', 'ASC');
        return $this->db->get('categorias')->result_array();
    }

    public function obtener_para_select($incluir_id = NULL)
    {
        if ($incluir_id !== NULL && (int) $incluir_id > 0)
        {
            $this->db->group_start();
            $this->db->where('activo', 1);
            $this->db->or_where('id_categoria', (int) $incluir_id);
            $this->db->group_end();
        }
        else
        {
            $this->db->where('activo', 1);
        }
        $this->db->order_by('nombre', 'ASC');
        return $this->db->get('categorias')->result_array();
    }

    public function obtener_por_id($id_categoria)
    {
        return $this->db->get_where('categorias', ['id_categoria' => (int) $id_categoria])->row_array();
    }

    public function existe_nombre($nombre, $excluir_id = NULL)
    {
        $this->db->where('nombre', $nombre);
        if ($excluir_id !== NULL)
        {
            $this->db->where('id_categoria !=', (int) $excluir_id);
        }
        return $this->db->count_all_results('categorias') > 0;
    }

    public function insertar($data)
    {
        return $this->db->insert('categorias', $data);
    }

    public function actualizar($id_categoria, $data)
    {
        $this->db->trans_start();
        $this->db->where('id_categoria', (int) $id_categoria);
        $this->db->update('categorias', $data);

        if (isset($data['nombre']))
        {
            $this->db->where('id_categoria', (int) $id_categoria);
            $this->db->update('equipos', ['categoria' => $data['nombre']]);
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function tiene_equipos($id_categoria)
    {
        $cat = $this->obtener_por_id($id_categoria);
        if (!$cat)
        {
            return FALSE;
        }
        $this->db->group_start();
        $this->db->where('id_categoria', (int) $id_categoria);
        $this->db->or_where('categoria', $cat['nombre']);
        $this->db->group_end();
        return $this->db->count_all_results('equipos') > 0;
    }

    public function eliminar($id_categoria)
    {
        $this->db->where('id_categoria', (int) $id_categoria);
        return $this->db->delete('categorias');
    }
}
