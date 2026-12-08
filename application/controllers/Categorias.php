<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categorias extends MY_Controller {

    private $id_editando = NULL;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Categoria_model');
    }

    public function index()
    {
        $buscar = trim((string) $this->input->get('buscar', TRUE));

        $data = [
            'titulo'     => 'Gestión de Categorías',
            'nav_actual' => 'categorias',
            'buscar'     => $buscar,
            'categorias' => $this->Categoria_model->obtener_todas($buscar)
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('categorias/index', $data);
        $this->load->view('FOOTER/footer');
    }

    public function crear()
    {
        $this->_reglas_validacion();

        if ($this->form_validation->run() === FALSE)
        {
            $data = [
                'titulo'     => 'Nueva Categoría',
                'nav_actual' => 'categorias',
                'modo'       => 'crear',
                'categoria'  => NULL
            ];

            $this->load->view('HEADER/header', $data);
            $this->load->view('NAVEGACION/navegacion', $data);
            $this->load->view('categorias/form', $data);
            $this->load->view('FOOTER/footer');
            return;
        }

        $datos = [
            'nombre'      => $this->input->post('nombre', TRUE),
            'descripcion' => $this->input->post('descripcion', TRUE),
            'activo'      => (int) $this->input->post('activo') === 1 ? 1 : 0
        ];

        if ($this->Categoria_model->insertar($datos))
        {
            $this->session->set_flashdata('exito', 'Categoría registrada correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', 'No se pudo registrar la categoría.');
        }

        redirect('categorias');
    }

    public function editar($id_categoria = NULL)
    {
        $categoria = $this->Categoria_model->obtener_por_id((int) $id_categoria);
        if (!$categoria)
        {
            $this->session->set_flashdata('error', 'La categoría solicitada no existe.');
            redirect('categorias');
            return;
        }

        $this->id_editando = (int) $id_categoria;
        $this->_reglas_validacion();

        if ($this->form_validation->run() === FALSE)
        {
            $data = [
                'titulo'     => 'Editar Categoría',
                'nav_actual' => 'categorias',
                'modo'       => 'editar',
                'categoria'  => $categoria
            ];

            $this->load->view('HEADER/header', $data);
            $this->load->view('NAVEGACION/navegacion', $data);
            $this->load->view('categorias/form', $data);
            $this->load->view('FOOTER/footer');
            return;
        }

        $datos = [
            'nombre'      => $this->input->post('nombre', TRUE),
            'descripcion' => $this->input->post('descripcion', TRUE),
            'activo'      => (int) $this->input->post('activo') === 1 ? 1 : 0
        ];

        if ($this->Categoria_model->actualizar((int) $id_categoria, $datos))
        {
            $this->session->set_flashdata('exito', 'Categoría actualizada correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', 'No se pudo actualizar la categoría.');
        }

        redirect('categorias');
    }

    public function eliminar($id_categoria = NULL)
    {
        if ($this->input->method() !== 'post')
        {
            redirect('categorias');
            return;
        }

        $categoria = $this->Categoria_model->obtener_por_id((int) $id_categoria);
        if (!$categoria)
        {
            $this->session->set_flashdata('error', 'La categoría seleccionada no existe.');
            redirect('categorias');
            return;
        }

        if ($this->Categoria_model->tiene_equipos((int) $id_categoria))
        {
            $this->session->set_flashdata(
                'error',
                'No se puede eliminar la categoría "' . $categoria['nombre'] . '" porque tiene equipos asignados.'
            );
            redirect('categorias');
            return;
        }

        if ($this->Categoria_model->eliminar((int) $id_categoria))
        {
            $this->session->set_flashdata('exito', 'Categoría eliminada correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', 'Ocurrió un error al eliminar la categoría.');
        }

        redirect('categorias');
    }

    public function _verificar_nombre_unico($nombre)
    {
        if ($this->Categoria_model->existe_nombre(trim($nombre), $this->id_editando))
        {
            $this->form_validation->set_message('_verificar_nombre_unico', 'Ya existe una categoría con ese nombre.');
            return FALSE;
        }
        return TRUE;
    }

    private function _reglas_validacion()
    {
        $this->form_validation->set_rules(
            'nombre',
            'Nombre de categoría',
            'trim|required|max_length[80]|callback__verificar_nombre_unico',
            [
                'required'   => 'El campo {field} es obligatorio.',
                'max_length' => 'El campo {field} no puede exceder 80 caracteres.'
            ]
        );

        $this->form_validation->set_rules(
            'descripcion',
            'Descripción',
            'trim|max_length[255]',
            ['max_length' => 'La {field} no puede exceder 255 caracteres.']
        );
    }
}
