<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('form');
        $this->load->model('Usuario_model');
    }

    public function index()
    {
        if ($this->session->userdata('logueado'))
        {
            redirect('equipos');
            return;
        }
        redirect('auth/login');
    }

    public function login()
    {
        if ($this->session->userdata('logueado'))
        {
            redirect('equipos');
            return;
        }

        $this->form_validation->set_rules(
            'identificador',
            'Usuario o correo',
            'trim|required',
            ['required' => 'Ingresa tu {field}.']
        );

        $this->form_validation->set_rules(
            'password',
            'Contraseña',
            'required',
            ['required' => 'Ingresa tu {field}.']
        );

        if ($this->form_validation->run() === FALSE)
        {
            $this->load->view('auth/login');
            return;
        }

        $identificador = $this->input->post('identificador', TRUE);
        $password = (string) $this->input->post('password');

        $usuario = $this->Usuario_model->buscar_para_login($identificador);

        if (!$usuario || !password_verify($password, $usuario['password']))
        {
            $this->session->set_flashdata('error', 'Usuario o contraseña incorrectos.');
            redirect('auth/login');
            return;
        }

        if ((int) $usuario['activo'] !== 1)
        {
            $this->session->set_flashdata('error', 'Tu cuenta está desactivada. Contacta al administrador.');
            redirect('auth/login');
            return;
        }

        $this->session->sess_regenerate(TRUE);
        $this->session->set_userdata([
            'id_usuario' => (int) $usuario['id_usuario'],
            'nombre'     => $usuario['nombre'],
            'usuario'    => $usuario['usuario'],
            'correo'     => $usuario['correo'],
            'rol'        => $usuario['rol'],
            'logueado'   => TRUE
        ]);

        $this->session->set_flashdata('exito', 'Bienvenido, ' . $usuario['nombre'] . '.');
        redirect('equipos');
    }

    public function registro()
    {
        if ($this->session->userdata('logueado'))
        {
            redirect('equipos');
            return;
        }

        $this->form_validation->set_rules(
            'nombre',
            'Nombre completo',
            'trim|required|max_length[100]',
            [
                'required'   => 'El campo {field} es obligatorio.',
                'max_length' => 'El campo {field} no puede exceder 100 caracteres.'
            ]
        );

        $this->form_validation->set_rules(
            'usuario',
            'Usuario',
            'trim|required|alpha_dash|min_length[3]|max_length[50]|is_unique[usuarios.usuario]',
            [
                'required'   => 'El campo {field} es obligatorio.',
                'alpha_dash' => 'El {field} solo puede contener letras, números, guiones y guiones bajos.',
                'min_length' => 'El {field} debe tener al menos 3 caracteres.',
                'max_length' => 'El {field} no puede exceder 50 caracteres.',
                'is_unique'  => 'Ese nombre de usuario ya está registrado.'
            ]
        );

        $this->form_validation->set_rules(
            'correo',
            'Correo electrónico',
            'trim|required|valid_email|max_length[120]|is_unique[usuarios.correo]',
            [
                'required'    => 'El campo {field} es obligatorio.',
                'valid_email' => 'Ingresa un correo electrónico válido.',
                'max_length'  => 'El campo {field} no puede exceder 120 caracteres.',
                'is_unique'   => 'Ese correo electrónico ya está registrado.'
            ]
        );

        $this->form_validation->set_rules(
            'password',
            'Contraseña',
            'required|min_length[6]',
            [
                'required'   => 'El campo {field} es obligatorio.',
                'min_length' => 'La {field} debe tener al menos 6 caracteres.'
            ]
        );

        $this->form_validation->set_rules(
            'password_confirm',
            'Confirmar contraseña',
            'required|matches[password]',
            [
                'required' => 'Debes confirmar tu contraseña.',
                'matches'  => 'Las contraseñas no coinciden.'
            ]
        );

        if ($this->form_validation->run() === FALSE)
        {
            $this->load->view('auth/registro');
            return;
        }

        $datos = [
            'nombre'   => $this->input->post('nombre', TRUE),
            'usuario'  => strtolower($this->input->post('usuario', TRUE)),
            'correo'   => strtolower($this->input->post('correo', TRUE)),
            'password' => password_hash((string) $this->input->post('password'), PASSWORD_DEFAULT),
            'rol'      => 'encargado',
            'activo'   => 1
        ];

        if ($this->Usuario_model->insertar($datos))
        {
            $this->session->set_flashdata('exito', 'Cuenta creada correctamente. Ya puedes iniciar sesión.');
            redirect('auth/login');
        }
        else
        {
            $this->session->set_flashdata('error', 'No se pudo completar el registro. Intenta de nuevo.');
            redirect('auth/registro');
        }
    }

    public function logout()
    {
        $this->session->unset_userdata(['id_usuario', 'nombre', 'usuario', 'correo', 'rol', 'logueado']);
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
