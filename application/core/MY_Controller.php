<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    protected $usuario_actual = [];

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('logueado'))
        {
            $this->session->set_flashdata('error', 'Debes iniciar sesión para acceder al sistema.');
            redirect('auth/login');
            exit;
        }

        $this->load->model('Usuario_model');
        $usuario_db = $this->Usuario_model->obtener_por_id((int) $this->session->userdata('id_usuario'));

        if (!$usuario_db || (int) $usuario_db['activo'] !== 1)
        {
            $this->session->unset_userdata(['id_usuario', 'nombre', 'usuario', 'correo', 'rol', 'logueado']);
            $this->session->set_flashdata('error', 'Tu sesión ya no es válida o tu cuenta fue desactivada.');
            redirect('auth/login');
            exit;
        }

        $this->usuario_actual = [
            'id_usuario' => (int) $usuario_db['id_usuario'],
            'nombre'     => (string) $usuario_db['nombre'],
            'usuario'    => (string) $usuario_db['usuario'],
            'correo'     => (string) $usuario_db['correo'],
            'rol'        => (string) $usuario_db['rol']
        ];

        $this->session->set_userdata($this->usuario_actual);
    }

    protected function requerir_admin()
    {
        if ($this->usuario_actual['rol'] !== 'admin')
        {
            $this->session->set_flashdata('error', 'No tienes permisos de administrador para acceder a esta sección.');
            redirect('equipos');
            exit;
        }
    }
}
