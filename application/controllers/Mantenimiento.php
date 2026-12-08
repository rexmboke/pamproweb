<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mantenimiento extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mantenimiento_model');
        $this->load->model('Equipo_model');
    }

    public function index()
    {
        $filtros = [
            'buscar'  => trim((string) $this->input->get('buscar', TRUE)),
            'estatus' => (string) $this->input->get('estatus', TRUE)
        ];

        $data = [
            'titulo'         => 'Listado de Mantenimiento',
            'nav_actual'     => 'mantenimiento',
            'filtros'        => $filtros,
            'resumen'        => $this->Mantenimiento_model->obtener_resumen(),
            'mantenimientos' => $this->Mantenimiento_model->obtener_todos($filtros)
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('mantenimiento/index', $data);
        $this->load->view('FOOTER/footer');
    }

    public function crear()
    {
        $this->_reglas_validacion();

        if ($this->form_validation->run() === FALSE)
        {
            $this->_render_form('crear', NULL);
            return;
        }

        $id_equipo = (int) $this->input->post('id_equipo', TRUE);
        if (!$this->Equipo_model->obtener_por_id($id_equipo))
        {
            $this->_render_form('crear', NULL, 'El equipo seleccionado no existe.');
            return;
        }

        $estatus = $this->input->post('estatus', TRUE);
        $fecha_rep_raw = trim((string) $this->input->post('fecha_reporte', TRUE));
        $fecha_reporte = date('Y-m-d H:i:s');
        if ($fecha_rep_raw !== '')
        {
            $fecha_reporte = $this->_normalizar_fecha($fecha_rep_raw);
            if (!$fecha_reporte)
            {
                $this->_render_form('crear', NULL, 'La fecha de reporte no tiene un formato válido.');
                return;
            }
        }
        $fecha_res = in_array($estatus, ['reparado', 'no_funciona'], TRUE) ? date('Y-m-d H:i:s') : NULL;

        $datos = [
            'id_equipo'           => $id_equipo,
            'tipo_falla'          => $this->input->post('tipo_falla', TRUE),
            'descripcion'         => $this->input->post('descripcion', TRUE),
            'estatus'             => $estatus,
            'fecha_reporte'       => $fecha_reporte,
            'fecha_resolucion'    => $fecha_res,
            'tecnico_responsable' => $this->input->post('tecnico_responsable', TRUE),
            'observaciones'       => $this->input->post('observaciones', TRUE)
        ];

        if ($this->Mantenimiento_model->insertar($datos))
        {
            $this->session->set_flashdata('exito', 'Registro de mantenimiento guardado correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', 'No se pudo guardar el registro de mantenimiento.');
        }

        redirect('mantenimiento');
    }

    public function editar($id_mantenimiento = NULL)
    {
        $registro = $this->Mantenimiento_model->obtener_por_id((int) $id_mantenimiento);
        if (!$registro)
        {
            $this->session->set_flashdata('error', 'El registro de mantenimiento no existe.');
            redirect('mantenimiento');
            return;
        }

        $this->_reglas_validacion();

        if ($this->form_validation->run() === FALSE)
        {
            $this->_render_form('editar', $registro);
            return;
        }

        $id_equipo = (int) $this->input->post('id_equipo', TRUE);
        if (!$this->Equipo_model->obtener_por_id($id_equipo))
        {
            $this->_render_form('editar', $registro, 'El equipo seleccionado no existe.');
            return;
        }

        $estatus = $this->input->post('estatus', TRUE);
        $fecha_rep_raw = trim((string) $this->input->post('fecha_reporte', TRUE));
        $fecha_reporte = $registro['fecha_reporte'];
        if ($fecha_rep_raw !== '')
        {
            $fecha_reporte = $this->_normalizar_fecha($fecha_rep_raw);
            if (!$fecha_reporte)
            {
                $this->_render_form('editar', $registro, 'La fecha de reporte no tiene un formato válido.');
                return;
            }
        }

        $fecha_res_input = trim((string) $this->input->post('fecha_resolucion', TRUE));
        $fecha_res = NULL;
        if ($fecha_res_input !== '')
        {
            $fecha_res = $this->_normalizar_fecha($fecha_res_input);
            if (!$fecha_res)
            {
                $this->_render_form('editar', $registro, 'La fecha de resolución no tiene un formato válido.');
                return;
            }
        }

        if (in_array($estatus, ['reparado', 'no_funciona'], TRUE) && !$fecha_res)
        {
            $fecha_res = date('Y-m-d H:i:s');
        }
        elseif (!in_array($estatus, ['reparado', 'no_funciona'], TRUE))
        {
            $fecha_res = NULL;
        }

        $datos = [
            'id_equipo'           => $id_equipo,
            'tipo_falla'          => $this->input->post('tipo_falla', TRUE),
            'descripcion'         => $this->input->post('descripcion', TRUE),
            'estatus'             => $estatus,
            'fecha_reporte'       => $fecha_reporte,
            'fecha_resolucion'    => $fecha_res,
            'tecnico_responsable' => $this->input->post('tecnico_responsable', TRUE),
            'observaciones'       => $this->input->post('observaciones', TRUE)
        ];

        if ($this->Mantenimiento_model->actualizar((int) $id_mantenimiento, $datos))
        {
            $this->session->set_flashdata('exito', 'Registro de mantenimiento actualizado.');
        }
        else
        {
            $this->session->set_flashdata('error', 'No se pudo actualizar el registro.');
        }

        redirect('mantenimiento');
    }

    private function _render_form($modo, $registro, $error_formulario = '')
    {
        $data = [
            'titulo'           => ($modo === 'editar') ? 'Editar Mantenimiento' : 'Nuevo Registro de Mantenimiento',
            'nav_actual'       => 'mantenimiento',
            'modo'             => $modo,
            'mantenimiento'    => $registro,
            'error_formulario' => $error_formulario,
            'equipos'          => $this->Equipo_model->obtener_todos()
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('mantenimiento/form', $data);
        $this->load->view('FOOTER/footer');
    }

    public function marcar_estatus($id_mantenimiento = NULL)
    {
        if ($this->input->method() !== 'post')
        {
            redirect('mantenimiento');
            return;
        }

        $estatus = (string) $this->input->post('estatus', TRUE);
        if (!in_array($estatus, ['en_revision', 'en_reparacion', 'reparado', 'no_funciona'], TRUE))
        {
            $this->session->set_flashdata('error', 'Estatus no válido.');
            redirect('mantenimiento');
            return;
        }

        if ($this->Mantenimiento_model->cambiar_estatus((int) $id_mantenimiento, $estatus))
        {
            $texto = ($estatus === 'no_funciona')
                ? 'Equipo marcado como "Ya no funciona" y dado de baja en el inventario.'
                : (($estatus === 'reparado') ? 'Equipo marcado como reparado y disponible nuevamente.' : 'Estatus actualizado.');
            $this->session->set_flashdata('exito', $texto);
        }
        else
        {
            $this->session->set_flashdata('error', 'No se pudo actualizar el estatus.');
        }

        redirect('mantenimiento');
    }

    public function eliminar($id_mantenimiento = NULL)
    {
        if ($this->input->method() !== 'post')
        {
            redirect('mantenimiento');
            return;
        }

        if ($this->Mantenimiento_model->eliminar((int) $id_mantenimiento))
        {
            $this->session->set_flashdata('exito', 'Registro de mantenimiento eliminado.');
        }
        else
        {
            $this->session->set_flashdata('error', 'No se pudo eliminar el registro.');
        }

        redirect('mantenimiento');
    }

    private function _reglas_validacion()
    {
        $this->form_validation->set_rules('id_equipo', 'Equipo', 'trim|required|integer', ['required' => 'Selecciona un {field}.']);
        $this->form_validation->set_rules('tipo_falla', 'Tipo de falla', 'trim|required|max_length[150]', ['required' => 'El {field} es obligatorio.']);
        $this->form_validation->set_rules('descripcion', 'Descripción', 'trim|required', ['required' => 'La {field} es obligatoria.']);
        $this->form_validation->set_rules('estatus', 'Estatus', 'trim|required|in_list[en_revision,en_reparacion,reparado,no_funciona]');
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
