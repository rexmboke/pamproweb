<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reportes extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Reporte_model');
        $this->load->model('Equipo_model');
        $this->load->model('Categoria_model');
        $this->load->model('Movimiento_model');
        $this->load->model('Mantenimiento_model');
    }

    public function index()
    {
        $this->existencias();
    }

    public function existencias()
    {
        $filtros = [
            'buscar'       => trim((string) $this->input->get('buscar', TRUE)),
            'id_categoria' => (string) $this->input->get('id_categoria', TRUE),
            'estado'       => (string) $this->input->get('estado', TRUE)
        ];

        $equipos = $this->Equipo_model->obtener_todos($filtros);
        $total_unidades = 0;
        $stock_bajo = 0;
        foreach ($equipos as $e)
        {
            $total_unidades += (int) $e['existencias'];
            if ($e['estado'] !== 'baja' && (int) $e['existencias'] <= (int) $e['stock_minimo'])
            {
                $stock_bajo++;
            }
        }

        $data = [
            'titulo'         => 'Reporte de Existencias',
            'nav_actual'     => 'reportes',
            'tab_reporte'    => 'existencias',
            'filtros'        => $filtros,
            'categorias'     => $this->Categoria_model->obtener_activas(),
            'equipos'        => $equipos,
            'total_equipos'  => count($equipos),
            'total_unidades' => $total_unidades,
            'stock_bajo'     => $stock_bajo
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('reportes/existencias', $data);
        $this->load->view('FOOTER/footer');
    }

    public function movimientos()
    {
        $filtros = [
            'tipo'         => (string) $this->input->get('tipo', TRUE),
            'buscar'       => trim((string) $this->input->get('buscar', TRUE)),
            'fecha_inicio' => (string) $this->input->get('fecha_inicio', TRUE),
            'fecha_fin'    => (string) $this->input->get('fecha_fin', TRUE)
        ];

        $movimientos = $this->Movimiento_model->obtener_todos($filtros);
        $unidades_entrada = 0;
        $unidades_salida = 0;
        foreach ($movimientos as $m)
        {
            if ($m['tipo'] === 'entrada') $unidades_entrada += (int) $m['cantidad'];
            else $unidades_salida += (int) $m['cantidad'];
        }

        $data = [
            'titulo'           => 'Reporte de Entradas y Salidas',
            'nav_actual'       => 'reportes',
            'tab_reporte'      => 'movimientos',
            'filtros'          => $filtros,
            'movimientos'      => $movimientos,
            'total_registros'  => count($movimientos),
            'unidades_entrada' => $unidades_entrada,
            'unidades_salida'  => $unidades_salida
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('reportes/movimientos', $data);
        $this->load->view('FOOTER/footer');
    }

    public function mantenimiento()
    {
        $filtros = [
            'buscar'  => trim((string) $this->input->get('buscar', TRUE)),
            'estatus' => (string) $this->input->get('estatus', TRUE)
        ];

        $registros = $this->Mantenimiento_model->obtener_todos($filtros);
        $no_funcionan = 0;
        $pendientes = 0;
        foreach ($registros as $r)
        {
            if ($r['estatus'] === 'no_funciona') $no_funcionan++;
            if (in_array($r['estatus'], ['en_revision', 'en_reparacion'], TRUE)) $pendientes++;
        }

        $data = [
            'titulo'          => 'Reporte de Mantenimiento y Bajas',
            'nav_actual'      => 'reportes',
            'tab_reporte'     => 'mantenimiento',
            'filtros'         => $filtros,
            'mantenimientos'  => $registros,
            'total_registros' => count($registros),
            'pendientes'      => $pendientes,
            'no_funcionan'    => $no_funcionan
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('reportes/mantenimiento', $data);
        $this->load->view('FOOTER/footer');
    }

    public function prestamos()
    {
        $filtros = [
            'fecha_inicio' => (string) ($this->input->get('fecha_inicio', TRUE) ?: $this->input->post('fecha_inicio', TRUE)),
            'fecha_fin'    => (string) ($this->input->get('fecha_fin', TRUE) ?: $this->input->post('fecha_fin', TRUE)),
            'solicitante'  => trim((string) ($this->input->get('solicitante', TRUE) ?: $this->input->post('solicitante', TRUE))),
            'estatus'      => (string) ($this->input->get('estatus', TRUE) ?: $this->input->post('estatus', TRUE))
        ];

        $prestamos = $this->Reporte_model->obtener_prestamos($filtros);

        $devoluciones_tardias = 0;
        foreach ($prestamos as &$fila)
        {
            $es_tardia = ($fila['estatus_prestamo'] === 'retrasado');
            if (!$es_tardia && !empty($fila['fecha_devolucion_real']) && !empty($fila['fecha_devolucion_estimada']))
            {
                $es_tardia = strtotime($fila['fecha_devolucion_real']) > strtotime($fila['fecha_devolucion_estimada']);
            }

            $fila['devolucion_tardia'] = $es_tardia;
            if ($es_tardia)
            {
                $devoluciones_tardias++;
            }
        }
        unset($fila);

        $data = [
            'titulo'               => 'Reporte de Préstamos',
            'nav_actual'           => 'reportes',
            'tab_reporte'          => 'prestamos',
            'filtros'              => $filtros,
            'prestamos'            => $prestamos,
            'total_registros'      => count($prestamos),
            'devoluciones_tardias' => $devoluciones_tardias
        ];

        $this->load->view('HEADER/header', $data);
        $this->load->view('NAVEGACION/navegacion', $data);
        $this->load->view('reportes/prestamos', $data);
        $this->load->view('FOOTER/footer');
    }
}
