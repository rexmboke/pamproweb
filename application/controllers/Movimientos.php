<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Movimientos extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Movimiento_model');
        $this->load->model('Equipo_model');
    }

    public function index()
    {
        redirect('movimientos/entradas');
    }

    public function entradas()
    {
        $this->_listado('entrada');
    }

    public function salidas()
    {
        $this->_listado('salida');
    }

    public function crear($tipo = 'entrada')
    {
        $tipo = ($tipo === 'salida') ? 'salida' : 'entrada';
        $this->_reglas_validacion();

        if ($this->form_validation->run() === FALSE)
        {
            $this->_render_form('crear', $tipo, NULL);
            return;
        }

        $fecha_raw = trim((string) $this->input->post('fecha_movimiento', TRUE));
        $fecha = date('Y-m-d H:i:s');
        if ($fecha_raw !== '')
        {
            $fecha = $this->_normalizar_fecha($fecha_raw);
            if (!$fecha)
            {
                $this->_render_form('crear', $tipo, NULL, 'La fecha y hora del movimiento no tiene un formato válido.');
                return;
            }
        }

        $datos = [
            'id_equipo'        => (int) $this->input->post('id_equipo', TRUE),
            'tipo'             => $tipo,
            'cantidad'         => (int) $this->input->post('cantidad', TRUE),
            'motivo'           => $this->input->post('motivo', TRUE),
            'responsable'      => $this->input->post('responsable', TRUE),
            'observaciones'    => $this->input->post('observaciones', TRUE),
            'fecha_movimiento' => $fecha,
            'id_usuario'       => $this->usuario_actual['id_usuario']
        ];

        $resultado = $this->Movimiento_model->registrar($datos);
        if ($resultado['ok'])
        {
            $msg = ($tipo === 'entrada')
                ? 'Entrada registrada correctamente y existencias actualizadas.'
                : 'Salida registrada correctamente y existencias descontadas.';
            $this->session->set_flashdata('exito', $msg);
            redirect('movimientos/' . ($tipo === 'entrada' ? 'entradas' : 'salidas'));
        }
        else
        {
            $this->_render_form('crear', $tipo, NULL, $resultado['mensaje']);
        }
    }

    public function editar($id_movimiento = NULL)
    {
        $movimiento = $this->Movimiento_model->obtener_por_id((int) $id_movimiento);
        if (!$movimiento)
        {
            $this->session->set_flashdata('error', 'El movimiento solicitado no existe.');
            redirect('movimientos/entradas');
            return;
        }

        $tipo = $movimiento['tipo'];
        $this->_reglas_validacion();

        if ($this->form_validation->run() === FALSE)
        {
            $this->_render_form('editar', $tipo, $movimiento);
            return;
        }

        $fecha_raw = trim((string) $this->input->post('fecha_movimiento', TRUE));
        $fecha = $movimiento['fecha_movimiento'];
        if ($fecha_raw !== '')
        {
            $fecha = $this->_normalizar_fecha($fecha_raw);
            if (!$fecha)
            {
                $this->_render_form('editar', $tipo, $movimiento, 'La fecha y hora del movimiento no tiene un formato válido.');
                return;
            }
        }

        $datos = [
            'id_equipo'        => (int) $this->input->post('id_equipo', TRUE),
            'tipo'             => $tipo,
            'cantidad'         => (int) $this->input->post('cantidad', TRUE),
            'motivo'           => $this->input->post('motivo', TRUE),
            'responsable'      => $this->input->post('responsable', TRUE),
            'observaciones'    => $this->input->post('observaciones', TRUE),
            'fecha_movimiento' => $fecha
        ];

        $resultado = $this->Movimiento_model->actualizar((int) $id_movimiento, $datos);
        if ($resultado['ok'])
        {
            $this->session->set_flashdata('exito', 'Movimiento actualizado y existencias recalculadas.');
            redirect('movimientos/' . ($tipo === 'entrada' ? 'entradas' : 'salidas'));
        }
        else
        {
            $this->_render_form('editar', $tipo, $movimiento, $resultado['mensaje']);
        }
    }

    private function _render_form($modo, $tipo, $movimiento, $error_formulario = '')
    {
        $titulo = ($modo === 'editar')
            ? (($tipo === 'entrada') ? 'Editar Entrada' : 'Editar Salida')
            : (($tipo === 'entrada') ? 'Registrar Entrada' : 'Registrar Salida');

        $data = [
            'titulo'           => $titulo,
            'nav_actual'       => ($tipo === 'entrada') ? 'entradas' : 'salidas',
            'modo'             => $modo,
            'tipo'             => $tipo,
            'movimiento'       => $movimiento,
            'error_formulario' => $error_formulario,
            'equipos'          => ($modo === 'editar') ? $this->Equipo_model->obtener_todos() : $this->Equipo_model->obtener_activos_inventario()
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('movimientos/form', $data);
        $this->load->view('FOOTER/footer');
    }

    public function eliminar($id_movimiento = NULL)
    {
        if ($this->input->method() !== 'post')
        {
            redirect('movimientos/entradas');
            return;
        }

        $resultado = $this->Movimiento_model->eliminar((int) $id_movimiento);
        $ruta = 'movimientos/entradas';

        if ($resultado['ok'])
        {
            $ruta = ($resultado['tipo'] === 'salida') ? 'movimientos/salidas' : 'movimientos/entradas';
            $this->session->set_flashdata('exito', 'Movimiento eliminado y existencias revertidas correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', $resultado['mensaje']);
        }

        redirect($ruta);
    }

    private function _listado($tipo)
    {
        $filtros = [
            'tipo'         => $tipo,
            'buscar'       => trim((string) $this->input->get('buscar', TRUE)),
            'fecha_inicio' => (string) $this->input->get('fecha_inicio', TRUE),
            'fecha_fin'    => (string) $this->input->get('fecha_fin', TRUE)
        ];

        $movimientos = $this->Movimiento_model->obtener_todos($filtros);
        $total_unidades = 0;
        foreach ($movimientos as $m)
        {
            $total_unidades += (int) $m['cantidad'];
        }

        $data = [
            'titulo'          => ($tipo === 'entrada') ? 'Registro de Entradas' : 'Registro de Salidas',
            'nav_actual'      => ($tipo === 'entrada') ? 'entradas' : 'salidas',
            'tipo'            => $tipo,
            'filtros'         => $filtros,
            'movimientos'     => $movimientos,
            'total_registros' => count($movimientos),
            'total_unidades'  => $total_unidades
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('movimientos/index', $data);
        $this->load->view('FOOTER/footer');
    }

    private function _reglas_validacion()
    {
        $this->form_validation->set_rules(
            'id_equipo',
            'Equipo / Producto',
            'trim|required|integer',
            ['required' => 'Debes seleccionar un {field}.']
        );
        $this->form_validation->set_rules(
            'cantidad',
            'Cantidad',
            'trim|required|is_natural_no_zero',
            [
                'required'           => 'La {field} es obligatoria.',
                'is_natural_no_zero' => 'La {field} debe ser un entero mayor a 0.'
            ]
        );
        $this->form_validation->set_rules(
            'motivo',
            'Motivo',
            'trim|required|max_length[200]',
            ['required' => 'El {field} es obligatorio.']
        );
        $this->form_validation->set_rules(
            'responsable',
            'Responsable',
            'trim|required|max_length[120]',
            ['required' => 'El {field} es obligatorio.']
        );
    }

    private function _normalizar_fecha($valor)
    {
        $limpia = str_replace('T', ' ', trim((string) $valor));
        if (strlen($limpia) === 16)
        {
            $limpia .= ':00';
        }
        return strtotime($limpia) ? $limpia : FALSE;
    }
}
