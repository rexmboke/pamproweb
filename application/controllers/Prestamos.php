<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prestamos extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Prestamo_model');
        $this->load->model('Equipo_model');
    }

    public function index()
    {
        $filtros = [
            'buscar'  => trim((string) $this->input->get('buscar', TRUE)),
            'estatus' => (string) $this->input->get('estatus', TRUE)
        ];

        $data = [
            'titulo'     => 'Gestión de Préstamos',
            'nav_actual' => 'prestamos',
            'filtros'    => $filtros,
            'prestamos'  => $this->Prestamo_model->obtener_todos($filtros)
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('prestamos/index', $data);
        $this->load->view('FOOTER/footer');
    }

    public function registrar()
    {
        $this->_reglas_base();

        if ($this->form_validation->run() === FALSE)
        {
            $this->_render_registrar();
            return;
        }

        $id_equipo = (int) $this->input->post('id_equipo', TRUE);
        $equipo = $this->Equipo_model->obtener_por_id($id_equipo);

        $fecha_prestamo = $this->_normalizar_fecha($this->input->post('fecha_prestamo', TRUE));
        $fecha_estimada = $this->_normalizar_fecha($this->input->post('fecha_devolucion_estimada', TRUE));

        if (!$fecha_prestamo || !$fecha_estimada || strtotime($fecha_estimada) <= strtotime($fecha_prestamo))
        {
            $this->_render_registrar('La fecha de devolución estimada debe ser posterior a la fecha del préstamo.');
            return;
        }

        if (!$equipo || $equipo['estado'] !== 'disponible' || (int) $equipo['existencias'] <= 0 || $this->Equipo_model->tiene_prestamo_activo($id_equipo))
        {
            $this->_render_registrar('El equipo seleccionado no está disponible o no cuenta con existencias suficientes para préstamo.');
            return;
        }

        $datos = [
            'id_equipo'                 => $id_equipo,
            'no_control'                => $this->input->post('no_control', TRUE),
            'nombre_solicitante'        => $this->input->post('nombre_solicitante', TRUE),
            'fecha_prestamo'            => $fecha_prestamo,
            'fecha_devolucion_estimada' => $fecha_estimada
        ];

        if ($this->Prestamo_model->registrar_prestamo($datos))
        {
            $this->session->set_flashdata('exito', 'Préstamo registrado correctamente y equipo marcado como prestado.');
        }
        else
        {
            $this->session->set_flashdata('error', 'Ocurrió un error al registrar el préstamo.');
        }

        redirect('prestamos');
    }

    public function editar($id_prestamo = NULL)
    {
        $prestamo = $this->Prestamo_model->obtener_prestamo_por_id((int) $id_prestamo);
        if (!$prestamo)
        {
            $this->session->set_flashdata('error', 'El préstamo solicitado no existe.');
            redirect('prestamos');
            return;
        }

        $this->_reglas_base();
        $this->form_validation->set_rules(
            'estatus_prestamo',
            'Estatus del préstamo',
            'trim|required|in_list[activo,devuelto,retrasado]',
            ['required' => 'El {field} es obligatorio.', 'in_list' => 'Estatus no válido.']
        );

        if ($this->form_validation->run() === FALSE)
        {
            $this->_render_editar($prestamo);
            return;
        }

        $id_equipo = (int) $this->input->post('id_equipo', TRUE);
        $equipo = $this->Equipo_model->obtener_por_id($id_equipo);
        $estatus = $this->input->post('estatus_prestamo', TRUE);

        $cambia_a_prestado_nuevo = ($estatus === 'activo') && ($id_equipo !== (int) $prestamo['id_equipo'] || $prestamo['estatus_prestamo'] !== 'activo');
        if (!$equipo || ($cambia_a_prestado_nuevo && ($equipo['estado'] !== 'disponible' || (int) $equipo['existencias'] <= 0 || $this->Equipo_model->tiene_prestamo_activo($id_equipo, (int) $id_prestamo))))
        {
            $this->_render_editar($prestamo, 'El equipo seleccionado no está disponible o no cuenta con existencias para asignarse a un préstamo activo.');
            return;
        }

        $fecha_prestamo = $this->_normalizar_fecha($this->input->post('fecha_prestamo', TRUE));
        $fecha_estimada = $this->_normalizar_fecha($this->input->post('fecha_devolucion_estimada', TRUE));
        $fecha_real_raw = trim((string) $this->input->post('fecha_devolucion_real', TRUE));
        $fecha_real = NULL;

        if ($fecha_real_raw !== '')
        {
            $fecha_real = $this->_normalizar_fecha($fecha_real_raw);
            if (!$fecha_real)
            {
                $this->_render_editar($prestamo, 'La fecha de devolución real no tiene un formato válido.');
                return;
            }
        }

        if (!$fecha_prestamo || !$fecha_estimada || strtotime($fecha_estimada) <= strtotime($fecha_prestamo))
        {
            $this->_render_editar($prestamo, 'La fecha de devolución estimada debe ser posterior a la fecha del préstamo.');
            return;
        }

        if ($estatus === 'activo')
        {
            $fecha_real = NULL;
        }
        elseif ($fecha_real === NULL)
        {
            $fecha_real = date('Y-m-d H:i:s');
        }

        $datos = [
            'id_equipo'                 => $id_equipo,
            'no_control'                => $this->input->post('no_control', TRUE),
            'nombre_solicitante'        => $this->input->post('nombre_solicitante', TRUE),
            'fecha_prestamo'            => $fecha_prestamo,
            'fecha_devolucion_estimada' => $fecha_estimada,
            'fecha_devolucion_real'     => $fecha_real,
            'estatus_prestamo'          => $estatus
        ];

        if ($this->Prestamo_model->actualizar_prestamo((int) $id_prestamo, $datos))
        {
            $this->session->set_flashdata('exito', 'Préstamo actualizado correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', 'No se pudo actualizar el préstamo.');
        }

        redirect('prestamos');
    }

    public function eliminar($id_prestamo = NULL)
    {
        if ($this->input->method() !== 'post')
        {
            redirect('prestamos');
            return;
        }

        if ($this->Prestamo_model->eliminar_prestamo((int) $id_prestamo))
        {
            $this->session->set_flashdata('exito', 'Préstamo eliminado correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', 'No se pudo eliminar el préstamo seleccionado.');
        }

        redirect('prestamos');
    }

    public function procesar_devolucion()
    {
        if ($this->input->method() === 'post')
        {
            $id_post = (int) $this->input->post('id_prestamo', TRUE);
            $reporta_falla = (bool) $this->input->post('reporta_falla');

            $resultado = $this->Prestamo_model->procesar_devolucion($id_post, $reporta_falla);

            if ($resultado)
            {
                $this->session->set_flashdata(
                    'exito',
                    'Devolución procesada. Estatus del préstamo: ' . $resultado['estatus_prestamo'] .
                    ' | Estado del equipo: ' . $resultado['estado_equipo'] . '.'
                );
            }
            else
            {
                $this->session->set_flashdata('error', 'No se pudo procesar la devolución del préstamo seleccionado.');
            }

            redirect('prestamos/procesar_devolucion');
            return;
        }

        $data = [
            'titulo'            => 'Procesar Devoluciones',
            'nav_actual'        => 'devoluciones',
            'prestamos_activos' => $this->Prestamo_model->obtener_prestamos_activos()
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('prestamos/devoluciones', $data);
        $this->load->view('FOOTER/footer');
    }

    private function _render_registrar($error_formulario = '')
    {
        $data = [
            'titulo'              => 'Registrar Préstamo',
            'nav_actual'          => 'prestamos',
            'error_formulario'    => $error_formulario,
            'equipos_disponibles' => $this->Prestamo_model->obtener_equipos_disponibles()
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('prestamos/registrar', $data);
        $this->load->view('FOOTER/footer');
    }

    private function _render_editar($prestamo, $error_formulario = '')
    {
        $data = [
            'titulo'           => 'Editar Préstamo',
            'nav_actual'       => 'prestamos',
            'error_formulario' => $error_formulario,
            'prestamo'         => $prestamo,
            'equipos'          => $this->Prestamo_model->obtener_equipos_para_edicion((int) $prestamo['id_equipo'])
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('prestamos/editar', $data);
        $this->load->view('FOOTER/footer');
    }

    private function _reglas_base()
    {
        $this->form_validation->set_rules(
            'id_equipo',
            'Equipo',
            'trim|required|integer',
            ['required' => 'Debes seleccionar un {field} disponible.']
        );
        $this->form_validation->set_rules(
            'no_control',
            'Número de control',
            'trim|required|max_length[20]',
            ['required' => 'El {field} es obligatorio.']
        );
        $this->form_validation->set_rules(
            'nombre_solicitante',
            'Nombre del solicitante',
            'trim|required|max_length[120]',
            ['required' => 'El {field} es obligatorio.']
        );
        $this->form_validation->set_rules(
            'fecha_prestamo',
            'Fecha de préstamo',
            'trim|required',
            ['required' => 'La {field} es obligatoria.']
        );
        $this->form_validation->set_rules(
            'fecha_devolucion_estimada',
            'Fecha de devolución estimada',
            'trim|required',
            ['required' => 'La {field} es obligatoria.']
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
