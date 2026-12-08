<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usuarios extends MY_Controller {

    private $id_editando = NULL;

    public function __construct()
    {
        parent::__construct();
        $this->requerir_admin();
        $this->load->model('Usuario_model');
    }

    public function index()
    {
        $buscar = trim((string) $this->input->get('buscar', TRUE));

        $data = [
            'titulo'     => 'Gestión de Usuarios',
            'nav_actual' => 'usuarios',
            'buscar'     => $buscar,
            'usuarios'   => $this->Usuario_model->obtener_todos($buscar),
            'mi_id'      => $this->usuario_actual['id_usuario']
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('usuarios/index', $data);
        $this->load->view('FOOTER/footer');
    }

    public function crear()
    {
        $this->_reglas_validacion(FALSE);

        if ($this->form_validation->run() === FALSE)
        {
            $data = [
                'titulo'     => 'Nuevo Usuario',
                'nav_actual' => 'usuarios',
                'modo'       => 'crear',
                'usuario'    => NULL
            ];

            $this->load->view('HEADER/header', $data);
            $this->load->view('NAVEGACION/navegacion', $data);
            $this->load->view('usuarios/form', $data);
            $this->load->view('FOOTER/footer');
            return;
        }

        $datos = [
            'nombre'   => $this->input->post('nombre', TRUE),
            'usuario'  => strtolower($this->input->post('usuario', TRUE)),
            'correo'   => strtolower($this->input->post('correo', TRUE)),
            'password' => password_hash((string) $this->input->post('password'), PASSWORD_DEFAULT),
            'rol'      => $this->input->post('rol', TRUE),
            'activo'   => (int) $this->input->post('activo') === 1 ? 1 : 0
        ];

        if ($this->Usuario_model->insertar($datos))
        {
            $this->session->set_flashdata('exito', 'Usuario creado correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', 'No se pudo crear el usuario.');
        }

        redirect('usuarios');
    }

    public function editar($id_usuario = NULL)
    {
        $usuario = $this->Usuario_model->obtener_por_id((int) $id_usuario);
        if (!$usuario)
        {
            $this->session->set_flashdata('error', 'El usuario solicitado no existe.');
            redirect('usuarios');
            return;
        }

        $this->id_editando = (int) $id_usuario;
        $this->_reglas_validacion(TRUE);

        if ($this->form_validation->run() === FALSE)
        {
            $data = [
                'titulo'     => 'Editar Usuario',
                'nav_actual' => 'usuarios',
                'modo'       => 'editar',
                'usuario'    => $usuario
            ];

            $this->load->view('HEADER/header', $data);
            $this->load->view('NAVEGACION/navegacion', $data);
            $this->load->view('usuarios/form', $data);
            $this->load->view('FOOTER/footer');
            return;
        }

        $nuevo_rol = $this->input->post('rol', TRUE);
        $nuevo_activo = (int) $this->input->post('activo') === 1 ? 1 : 0;

        // Evitar quedarse sin administradores activos
        if ($usuario['rol'] === 'admin' && (int) $usuario['activo'] === 1 && ($nuevo_rol !== 'admin' || $nuevo_activo !== 1))
        {
            if ($this->Usuario_model->contar_admins_activos() <= 1)
            {
                $this->session->set_flashdata('error', 'Debe existir al menos un administrador activo en el sistema.');
                redirect('usuarios/editar/' . (int) $id_usuario);
                return;
            }
        }

        $datos = [
            'nombre'  => $this->input->post('nombre', TRUE),
            'usuario' => strtolower($this->input->post('usuario', TRUE)),
            'correo'  => strtolower($this->input->post('correo', TRUE)),
            'rol'     => $nuevo_rol,
            'activo'  => $nuevo_activo
        ];

        $nueva_pass = (string) $this->input->post('password');
        if ($nueva_pass !== '')
        {
            $datos['password'] = password_hash($nueva_pass, PASSWORD_DEFAULT);
        }

        if ($this->Usuario_model->actualizar((int) $id_usuario, $datos))
        {
            // Si el usuario editó su propia cuenta, refrescar sesión
            if ((int) $id_usuario === $this->usuario_actual['id_usuario'])
            {
                $this->session->set_userdata([
                    'nombre'  => $datos['nombre'],
                    'usuario' => $datos['usuario'],
                    'correo'  => $datos['correo'],
                    'rol'     => $datos['rol']
                ]);
            }
            $this->session->set_flashdata('exito', 'Usuario actualizado correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', 'No se pudo actualizar el usuario.');
        }

        redirect('usuarios');
    }

    public function eliminar($id_usuario = NULL)
    {
        if ($this->input->method() !== 'post')
        {
            redirect('usuarios');
            return;
        }

        $id = (int) $id_usuario;
        if ($id === $this->usuario_actual['id_usuario'])
        {
            $this->session->set_flashdata('error', 'No puedes eliminar tu propia cuenta mientras tienes la sesión activa.');
            redirect('usuarios');
            return;
        }

        $usuario = $this->Usuario_model->obtener_por_id($id);
        if (!$usuario)
        {
            $this->session->set_flashdata('error', 'El usuario seleccionado no existe.');
            redirect('usuarios');
            return;
        }

        if ($usuario['rol'] === 'admin' && (int) $usuario['activo'] === 1 && $this->Usuario_model->contar_admins_activos() <= 1)
        {
            $this->session->set_flashdata('error', 'No se puede eliminar al último administrador activo.');
            redirect('usuarios');
            return;
        }

        if ($this->Usuario_model->eliminar($id))
        {
            $this->session->set_flashdata('exito', 'Usuario eliminado correctamente.');
        }
        else
        {
            $this->session->set_flashdata('error', 'Ocurrió un error al eliminar el usuario.');
        }

        redirect('usuarios');
    }

    public function _verificar_usuario_unico($valor)
    {
        if ($this->Usuario_model->existe_usuario(strtolower($valor), $this->id_editando))
        {
            $this->form_validation->set_message('_verificar_usuario_unico', 'Ese nombre de usuario ya está en uso.');
            return FALSE;
        }
        return TRUE;
    }

    public function _verificar_correo_unico($valor)
    {
        if ($this->Usuario_model->existe_correo(strtolower($valor), $this->id_editando))
        {
            $this->form_validation->set_message('_verificar_correo_unico', 'Ese correo electrónico ya está registrado.');
            return FALSE;
        }
        return TRUE;
    }

    private function _reglas_validacion($es_edicion = FALSE)
    {
        $this->form_validation->set_rules(
            'nombre',
            'Nombre completo',
            'trim|required|max_length[100]',
            ['required' => 'El campo {field} es obligatorio.']
        );

        $this->form_validation->set_rules(
            'usuario',
            'Usuario',
            'trim|required|alpha_dash|min_length[3]|max_length[50]|callback__verificar_usuario_unico',
            [
                'required'   => 'El campo {field} es obligatorio.',
                'alpha_dash' => 'El {field} solo puede tener letras, números, guiones y guiones bajos.',
                'min_length' => 'El {field} debe tener al menos 3 caracteres.'
            ]
        );

        $this->form_validation->set_rules(
            'correo',
            'Correo electrónico',
            'trim|required|valid_email|max_length[120]|callback__verificar_correo_unico',
            [
                'required'    => 'El campo {field} es obligatorio.',
                'valid_email' => 'Ingresa un correo válido.'
            ]
        );

        $this->form_validation->set_rules(
            'rol',
            'Rol',
            'trim|required|in_list[admin,encargado]',
            ['required' => 'Selecciona un {field}.', 'in_list' => 'Rol no válido.']
        );

        if (!$es_edicion)
        {
            $this->form_validation->set_rules(
                'password',
                'Contraseña',
                'required|min_length[6]',
                [
                    'required'   => 'La {field} es obligatoria.',
                    'min_length' => 'La {field} debe tener al menos 6 caracteres.'
                ]
            );
        }
        elseif ((string) $this->input->post('password') !== '')
        {
            $this->form_validation->set_rules(
                'password',
                'Contraseña',
                'min_length[6]',
                ['min_length' => 'La {field} debe tener al menos 6 caracteres.']
            );
        }
    }
}
