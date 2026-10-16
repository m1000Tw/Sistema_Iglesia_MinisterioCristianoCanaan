<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/Mantenimiento.php';

class MantenimientoController
{
    private Mantenimiento $modelo;
    public function __construct() { $this->modelo = new Mantenimiento(); }

    public function index(): void
    {
        $estado = (string)($_GET['estado'] ?? '');
        mostrarVista('mantenimientos/listado', [
            'titulo'=>'Mantenimiento de equipos', 'moduloActivo'=>'mantenimientos',
            'filas'=>$this->modelo->todos($estado), 'estado'=>$estado,
        ]);
    }

    public function nuevo(): void
    {
        Seguridad::gestionar();
        mostrarVista('mantenimientos/formulario', [
            'titulo'=>'Registrar mantenimiento', 'moduloActivo'=>'mantenimientos',
            'equipos'=>$this->modelo->equipos(),
            'equipoElegido'=>filter_var($_GET['id_equipo']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]) ?: 0,
        ]);
    }

    public function guardar(): void
    {
        Seguridad::gestionar(); validarCsrf();
        $d = [
            'id_equipo'=>filter_var($_POST['id_equipo']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]) ?: 0,
            'cantidad'=>filter_var($_POST['cantidad']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>1000000]]) ?: 0,
            'tipo'=>trim((string)($_POST['tipo']??'')),
            'descripcion'=>trim((string)($_POST['descripcion']??'')) ?: null,
            'responsable'=>trim((string)($_POST['responsable']??'')) ?: null,
            'fecha_mantenimiento'=>trim((string)($_POST['fecha_mantenimiento']??'')),
            'proximo_mantenimiento'=>trim((string)($_POST['proximo_mantenimiento']??'')) ?: null,
            'costo'=>trim((string)($_POST['costo']??'0')),
        ];
        if (!$d['id_equipo'] || !$d['cantidad'] || !in_array($d['tipo'],['Preventivo','Correctivo','Revisión'],true) ||
            $d['fecha_mantenimiento']==='' || !fechaValida($d['fecha_mantenimiento']) || $d['fecha_mantenimiento']>date('Y-m-d') ||
            ($d['proximo_mantenimiento']!==null && !fechaValida($d['proximo_mantenimiento'])) ||
            ($d['proximo_mantenimiento']!==null && $d['proximo_mantenimiento']<$d['fecha_mantenimiento']) ||
            strlen((string)$d['descripcion'])>4000 || strlen((string)$d['responsable'])>150 ||
            !preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $d['costo'])) {
            mensaje('error','Revisa el equipo, la cantidad, el tipo, las fechas y el costo (máximo dos decimales).');
            redirigir('mantenimientos','nuevo');
        }
        try {
            $this->modelo->iniciar($d);
            mensaje('ok','Mantenimiento registrado. Las unidades se descontaron temporalmente de la disponibilidad.');
            redirigir('mantenimientos');
        } catch (DomainException $e) {
            mensaje('error',$e->getMessage());
        } catch (PDOException $e) {
            error_log('[Semana 6] Mantenimiento: '.$e->getMessage());
            mensaje('error','No se pudo registrar el mantenimiento. Comprueba que instalaste la actualización SQL de semana 6.');
        }
        redirigir('mantenimientos','nuevo');
    }

    public function finalizar(): void
    {
        Seguridad::gestionar(); validarCsrf();
        try {
            $ok = $this->modelo->finalizar(idFormulario());
            mensaje($ok?'ok':'error',$ok?'Mantenimiento finalizado. Existencias disponibles actualizadas.':'El mantenimiento ya fue finalizado o no existe.');
        } catch (PDOException $e) {
            error_log('[Semana 6] Finalizar mantenimiento: '.$e->getMessage());
            mensaje('error','No se pudo finalizar el mantenimiento.');
        }
        redirigir('mantenimientos');
    }
}
