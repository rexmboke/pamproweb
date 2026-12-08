<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Equipos extends MY_Controller {

    private $id_editando = NULL;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Equipo_model');
        $this->load->model('Categoria_model');
    }

    public function index()
    {
        $filtros = [
            'buscar'       => trim((string) $this->input->get('buscar', TRUE)),
            'id_categoria' => (string) $this->input->get('id_categoria', TRUE),
            'estado'       => (string) $this->input->get('estado', TRUE)
        ];

        $data = [
            'titulo'     => 'Equipos y Existencias',
            'nav_actual' => 'equipos',
            'filtros'    => $filtros,
            'resumen'    => $this->Equipo_model->obtener_resumen(),
            'categorias' => $this->Categoria_model->obtener_activas(),
            'equipos'    => $this->Equipo_model->obtener_todos($filtros)
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('equipos/index', $data);
        $this->load->view('FOOTER/footer');
    }

    public function alta()
    {
        $this->crear();
    }

    public function crear()
    {
        $this->_reglas_validacion();

        if ($this->form_validation->run() === FALSE)
        {
            $this->_render_form('crear', NULL);
            return;
        }

        $id_categoria = (int) $this->input->post('id_categoria', TRUE);
        $cat = $this->Categoria_model->obtener_por_id($id_categoria);
        if (!$cat || (int) $cat['activo'] !== 1)
        {
            $this->_render_form('crear', NULL, 'Selecciona una categoría activa válida.');
            return;
        }

        $estado = $this->input->post('estado', TRUE);
        if (!in_array($estado, ['disponible', 'prestado', 'mantenimiento', 'baja'], TRUE))
        {
            $estado = 'disponible';
        }

        $datos = [
            'codigo_inventario' => strtoupper($this->input->post('codigo_inventario', TRUE)),
            'nombre_equipo'     => $this->input->post('nombre_equipo', TRUE),
            'id_categoria'      => $id_categoria,
            'categoria'         => $cat['nombre'],
            'existencias'       => max(0, (int) $this->input->post('existencias', TRUE)),
            'stock_minimo'      => max(0, (int) $this->input->post('stock_minimo', TRUE)),
            'estado'            => $estado
        ];

        if ($this->Equipo_model->insertar_equipo($datos))
        {
            $this->session->set_flashdata('exito', 'Equipo registrado correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', 'No se pudo registrar el equipo en la base de datos.');
        }

        redirect('equipos');
    }

    public function editar($id_equipo = NULL)
    {
        $equipo = $this->Equipo_model->obtener_por_id((int) $id_equipo);
        if (!$equipo)
        {
            $this->session->set_flashdata('error', 'El equipo solicitado no existe.');
            redirect('equipos');
            return;
        }

        $this->id_editando = (int) $id_equipo;
        $this->_reglas_validacion();

        if ($this->form_validation->run() === FALSE)
        {
            $this->_render_form('editar', $equipo);
            return;
        }

        $id_categoria = (int) $this->input->post('id_categoria', TRUE);
        $cat = $this->Categoria_model->obtener_por_id($id_categoria);
        if (!$cat || ((int) $cat['activo'] !== 1 && $id_categoria !== (int) $equipo['id_categoria']))
        {
            $this->_render_form('editar', $equipo, 'Selecciona una categoría activa válida.');
            return;
        }

        $estado_nuevo = $this->input->post('estado', TRUE);
        if ($estado_nuevo === 'disponible' && $this->Equipo_model->tiene_prestamo_activo((int) $id_equipo))
        {
            $this->_render_form('editar', $equipo, 'No puedes cambiar el estado a "disponible" mientras el equipo tenga un préstamo activo.');
            return;
        }

        $datos = [
            'codigo_inventario' => strtoupper($this->input->post('codigo_inventario', TRUE)),
            'nombre_equipo'     => $this->input->post('nombre_equipo', TRUE),
            'id_categoria'      => $id_categoria,
            'categoria'         => $cat['nombre'],
            'existencias'       => max(0, (int) $this->input->post('existencias', TRUE)),
            'stock_minimo'      => max(0, (int) $this->input->post('stock_minimo', TRUE)),
            'estado'            => $estado_nuevo
        ];

        if ($this->Equipo_model->actualizar_equipo((int) $id_equipo, $datos))
        {
            $this->session->set_flashdata('exito', 'Equipo actualizado correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', 'No se pudo actualizar el equipo.');
        }

        redirect('equipos');
    }

    private function _render_form($modo, $equipo, $error_formulario = '')
    {
        $incluir_cat = ($modo === 'editar' && !empty($equipo)) ? $equipo['id_categoria'] : NULL;
        $data = [
            'titulo'           => ($modo === 'editar') ? 'Editar Equipo' : 'Nuevo Equipo',
            'nav_actual'       => 'equipos',
            'modo'             => $modo,
            'equipo'           => $equipo,
            'error_formulario' => $error_formulario,
            'categorias'       => $this->Categoria_model->obtener_para_select($incluir_cat)
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('equipos/form', $data);
        $this->load->view('FOOTER/footer');
    }

    public function eliminar($id_equipo = NULL)
    {
        if ($this->input->method() !== 'post')
        {
            redirect('equipos');
            return;
        }

        $equipo = $this->Equipo_model->obtener_por_id((int) $id_equipo);
        if (!$equipo)
        {
            $this->session->set_flashdata('error', 'El equipo seleccionado no existe.');
            redirect('equipos');
            return;
        }

        if ($this->Equipo_model->tiene_prestamos((int) $id_equipo))
        {
            $this->session->set_flashdata(
                'error',
                'No se puede eliminar el equipo "' . $equipo['codigo_inventario'] . '" porque tiene préstamos asociados. Elimina primero sus préstamos o márcalo de baja.'
            );
            redirect('equipos');
            return;
        }

        if ($this->Equipo_model->eliminar_equipo((int) $id_equipo))
        {
            $this->session->set_flashdata('exito', 'Equipo eliminado correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', 'Ocurrió un error al eliminar el equipo.');
        }

        redirect('equipos');
    }

    public function _verificar_codigo_unico($codigo)
    {
        if ($this->Equipo_model->existe_codigo($codigo, $this->id_editando))
        {
            $this->form_validation->set_message('_verificar_codigo_unico', 'Ya existe otro equipo registrado con ese Código de inventario.');
            return FALSE;
        }
        return TRUE;
    }

    private function _reglas_validacion()
    {
        $this->form_validation->set_rules(
            'codigo_inventario',
            'Código de inventario',
            'trim|required|max_length[30]|callback__verificar_codigo_unico',
            [
                'required'   => 'El campo {field} es obligatorio.',
                'max_length' => 'El campo {field} no puede exceder 30 caracteres.'
            ]
        );

        $this->form_validation->set_rules(
            'nombre_equipo',
            'Nombre del equipo',
            'trim|required|max_length[100]',
            [
                'required'   => 'El campo {field} es obligatorio.',
                'max_length' => 'El campo {field} no puede exceder 100 caracteres.'
            ]
        );

        $this->form_validation->set_rules(
            'id_categoria',
            'Categoría',
            'trim|required|integer',
            ['required' => 'Debes seleccionar una {field}.']
        );

        $this->form_validation->set_rules(
            'existencias',
            'Existencias',
            'trim|required|is_natural',
            [
                'required'   => 'El campo {field} es obligatorio.',
                'is_natural' => 'Las {field} deben ser un número entero mayor o igual a 0.'
            ]
        );

        $this->form_validation->set_rules(
            'stock_minimo',
            'Stock mínimo',
            'trim|required|is_natural',
            [
                'required'   => 'El campo {field} es obligatorio.',
                'is_natural' => 'El {field} debe ser un número entero mayor o igual a 0.'
            ]
        );

        $this->form_validation->set_rules(
            'estado',
            'Estado',
            'trim|required|in_list[disponible,prestado,mantenimiento,baja]',
            [
                'required' => 'El campo {field} es obligatorio.',
                'in_list'  => 'Selecciona un {field} válido.'
            ]
        );
    }
}
