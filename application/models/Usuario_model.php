<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usuario_model extends CI_Model {

    public function buscar_para_login($identificador)
    {
        $this->db->group_start();
        $this->db->where('usuario', $identificador);
        $this->db->or_where('correo', $identificador);
        $this->db->group_end();
        return $this->db->get('usuarios')->row_array();
    }

    public function obtener_todos($buscar = '')
    {
        if ($buscar !== '')
        {
            $this->db->group_start();
            $this->db->like('nombre', $buscar);
            $this->db->or_like('usuario', $buscar);
            $this->db->or_like('correo', $buscar);
            $this->db->group_end();
        }
        $this->db->order_by('id_usuario', 'DESC');
        return $this->db->get('usuarios')->result_array();
    }

    public function obtener_por_id($id_usuario)
    {
        return $this->db->get_where('usuarios', ['id_usuario' => (int) $id_usuario])->row_array();
    }

    public function existe_usuario($usuario, $excluir_id = NULL)
    {
        $this->db->where('usuario', $usuario);
        if ($excluir_id !== NULL)
        {
            $this->db->where('id_usuario !=', (int) $excluir_id);
        }
        return $this->db->count_all_results('usuarios') > 0;
    }

    public function existe_correo($correo, $excluir_id = NULL)
    {
        $this->db->where('correo', $correo);
        if ($excluir_id !== NULL)
        {
            $this->db->where('id_usuario !=', (int) $excluir_id);
        }
        return $this->db->count_all_results('usuarios') > 0;
    }

    public function insertar($data)
    {
        return $this->db->insert('usuarios', $data);
    }

    public function actualizar($id_usuario, $data)
    {
        $this->db->where('id_usuario', (int) $id_usuario);
        return $this->db->update('usuarios', $data);
    }

    public function eliminar($id_usuario)
    {
        $this->db->where('id_usuario', (int) $id_usuario);
        return $this->db->delete('usuarios');
    }

    public function contar_admins_activos()
    {
        $this->db->where('rol', 'admin');
        $this->db->where('activo', 1);
        return $this->db->count_all_results('usuarios');
    }
}
