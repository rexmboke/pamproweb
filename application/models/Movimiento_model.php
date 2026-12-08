<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Movimiento_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Equipo_model');
    }

    public function obtener_todos($filtros = [])
    {
        $this->db->select('m.*, e.codigo_inventario, e.nombre_equipo, e.existencias AS existencias_actuales, COALESCE(c.nombre, e.categoria) AS nombre_categoria, u.nombre AS registrado_por');
        $this->db->from('movimientos m');
        $this->db->join('equipos e', 'e.id_equipo = m.id_equipo');
        $this->db->join('categorias c', 'c.id_categoria = e.id_categoria', 'left');
        $this->db->join('usuarios u', 'u.id_usuario = m.id_usuario', 'left');

        if (!empty($filtros['tipo']))
        {
            $this->db->where('m.tipo', $filtros['tipo']);
        }

        if (!empty($filtros['buscar']))
        {
            $this->db->group_start();
            $this->db->like('e.codigo_inventario', $filtros['buscar']);
            $this->db->or_like('e.nombre_equipo', $filtros['buscar']);
            $this->db->or_like('m.motivo', $filtros['buscar']);
            $this->db->or_like('m.responsable', $filtros['buscar']);
            $this->db->group_end();
        }

        if (!empty($filtros['fecha_inicio']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filtros['fecha_inicio']))
        {
            $this->db->where('m.fecha_movimiento >=', $filtros['fecha_inicio'] . ' 00:00:00');
        }

        if (!empty($filtros['fecha_fin']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filtros['fecha_fin']))
        {
            $this->db->where('m.fecha_movimiento <=', $filtros['fecha_fin'] . ' 23:59:59');
        }

        $this->db->order_by('m.fecha_movimiento', 'DESC');
        $this->db->order_by('m.id_movimiento', 'DESC');
        return $this->db->get()->result_array();
    }

    public function obtener_por_id($id_movimiento)
    {
        $this->db->select('m.*, e.codigo_inventario, e.nombre_equipo, e.existencias AS existencias_actuales');
        $this->db->from('movimientos m');
        $this->db->join('equipos e', 'e.id_equipo = m.id_equipo');
        $this->db->where('m.id_movimiento', (int) $id_movimiento);
        return $this->db->get()->row_array();
    }

    public function registrar($data)
    {
        $equipo = $this->Equipo_model->obtener_por_id((int) $data['id_equipo']);
        if (!$equipo)
        {
            return ['ok' => FALSE, 'mensaje' => 'El equipo seleccionado no existe.'];
        }

        if ($equipo['estado'] === 'baja')
        {
            return ['ok' => FALSE, 'mensaje' => 'No se pueden registrar movimientos para un equipo dado de baja.'];
        }

        $cantidad = (int) $data['cantidad'];
        $delta = ($data['tipo'] === 'entrada') ? $cantidad : -$cantidad;

        if ((int) $equipo['existencias'] + $delta < 0)
        {
            return [
                'ok'      => FALSE,
                'mensaje' => 'Existencias insuficientes para registrar la salida. Disponible actual: ' . (int) $equipo['existencias'] . '.'
            ];
        }

        $this->db->trans_start();
        $this->db->insert('movimientos', $data);
        $this->Equipo_model->ajustar_existencias((int) $data['id_equipo'], $delta);
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE)
        {
            return ['ok' => FALSE, 'mensaje' => 'No se pudo guardar el movimiento en la base de datos.'];
        }

        return ['ok' => TRUE];
    }

    public function actualizar($id_movimiento, $data)
    {
        $anterior = $this->obtener_por_id($id_movimiento);
        if (!$anterior)
        {
            return ['ok' => FALSE, 'mensaje' => 'El movimiento no existe.'];
        }

        $id_eq_ant = (int) $anterior['id_equipo'];
        $id_eq_nuevo = (int) $data['id_equipo'];
        $delta_ant = ($anterior['tipo'] === 'entrada') ? (int) $anterior['cantidad'] : -(int) $anterior['cantidad'];
        $delta_nuevo = ($data['tipo'] === 'entrada') ? (int) $data['cantidad'] : -(int) $data['cantidad'];

        $eq_ant = $this->Equipo_model->obtener_por_id($id_eq_ant);
        $eq_nuevo = $this->Equipo_model->obtener_por_id($id_eq_nuevo);

        if (!$eq_ant || !$eq_nuevo)
        {
            return ['ok' => FALSE, 'mensaje' => 'El equipo seleccionado no existe.'];
        }

        // Validar que ningún equipo quede con existencias negativas
        if ($id_eq_ant === $id_eq_nuevo)
        {
            $stock_final = (int) $eq_ant['existencias'] - $delta_ant + $delta_nuevo;
            if ($stock_final < 0)
            {
                return ['ok' => FALSE, 'mensaje' => 'La edición dejaría las existencias del equipo en negativo.'];
            }
        }
        else
        {
            $stock_ant_final = (int) $eq_ant['existencias'] - $delta_ant;
            $stock_nuevo_final = (int) $eq_nuevo['existencias'] + $delta_nuevo;
            if ($stock_ant_final < 0 || $stock_nuevo_final < 0)
            {
                return ['ok' => FALSE, 'mensaje' => 'El cambio dejaría las existencias de alguno de los equipos en negativo.'];
            }
        }

        $this->db->trans_start();

        if ($id_eq_ant === $id_eq_nuevo)
        {
            $this->Equipo_model->ajustar_existencias($id_eq_ant, $delta_nuevo - $delta_ant);
        }
        else
        {
            $this->Equipo_model->ajustar_existencias($id_eq_ant, -$delta_ant);
            $this->Equipo_model->ajustar_existencias($id_eq_nuevo, $delta_nuevo);
        }

        $this->db->where('id_movimiento', (int) $id_movimiento);
        $this->db->update('movimientos', $data);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE)
        {
            return ['ok' => FALSE, 'mensaje' => 'No se pudo actualizar el movimiento.'];
        }

        return ['ok' => TRUE];
    }

    public function eliminar($id_movimiento)
    {
        $mov = $this->obtener_por_id($id_movimiento);
        if (!$mov)
        {
            return ['ok' => FALSE, 'mensaje' => 'El movimiento seleccionado no existe.'];
        }

        $reverso = ($mov['tipo'] === 'entrada') ? -(int) $mov['cantidad'] : (int) $mov['cantidad'];
        $equipo = $this->Equipo_model->obtener_por_id((int) $mov['id_equipo']);

        if (!$equipo || ((int) $equipo['existencias'] + $reverso < 0))
        {
            return ['ok' => FALSE, 'mensaje' => 'No se puede eliminar esta entrada porque las existencias actuales son menores a la cantidad registrada.'];
        }

        $this->db->trans_start();
        $this->Equipo_model->ajustar_existencias((int) $mov['id_equipo'], $reverso);
        $this->db->where('id_movimiento', (int) $id_movimiento);
        $this->db->delete('movimientos');
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE)
        {
            return ['ok' => FALSE, 'mensaje' => 'No se pudo eliminar el movimiento.'];
        }

        return ['ok' => TRUE, 'tipo' => $mov['tipo']];
    }
}
