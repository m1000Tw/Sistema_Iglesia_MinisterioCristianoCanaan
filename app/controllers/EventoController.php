<?php

declare(strict_types=1);
require_once __DIR__ . '/../models/Agenda.php';
require_once __DIR__ . '/../models/Visitante.php';
require_once __DIR__ . '/../support/EventoListaExportador.php';

class EventoController {
    private Agenda $m;
    private Visitante $v;

    public function __construct()
    {
        $this->m = new Agenda();
        $this->v = new Visitante($this->m->db);
    }

    public function index(): void
    {
        $buscar = trim((string) ($_GET['buscar'] ?? ''));
        $estado = trim((string) ($_GET['estado'] ?? ''));
        $mes = trim((string) ($_GET['mes'] ?? ''));
        $esAsistencia = ($_GET['panel'] ?? '') === 'asistencia';

        mostrarVista($esAsistencia ? 'eventos/seleccionar_asistencia' : 'eventos/listado', [
            'titulo' => $esAsistencia ? 'Control de asistencia' : 'Gestión de eventos',
            'moduloActivo' => $esAsistencia ? 'asistencia' : 'eventos',
            'filas' => $this->m->todos($buscar, $estado, $mes),
            'resumen' => $this->m->resumenPanel(),
            'buscar' => $buscar,
            'estado' => $estado,
            'mes' => $mes,
        ]);
    }

    public function nuevo(): void
    {
        Seguridad::gestionar();
        $this->formulario([]);
    }

    public function editar(): void
    {
        Seguridad::gestionar();
        $r = $this->m->uno((int) ($_GET['id'] ?? 0));
        if (!$r) {
            mensaje('error', 'Evento no encontrado.');
            redirigir('eventos');
        }
        $this->formulario($r);
    }

    private function formulario(array $r): void
    {
        mostrarVista('eventos/formulario', [
            'titulo' => $r ? 'Editar evento' : 'Programar evento',
            'moduloActivo' => 'eventos',
            'r' => $r,
            'miembros' => $this->m->miembrosActivos(),
        ]);
    }

    public function guardar(): void
    {
        Seguridad::gestionar();
        validarCsrf();
        $id = idFormulario();
        $d = [];
        foreach (['nombre', 'tipo_evento', 'coordinador', 'descripcion', 'fecha', 'hora_inicio', 'hora_fin', 'lugar', 'estado'] as $k) {
            $d[$k] = trim((string) ($_POST[$k] ?? '')) ?: null;
        }
        $rAnterior = $id ? $this->m->uno($id) : null;
        if ($id && !$rAnterior) {
            mensaje('error', 'No existe ese evento.');
            redirigir('eventos');
        }
        if (!$d['nombre'] || strlen($d['nombre']) > 150 || !$d['fecha'] || !fechaValida($d['fecha'])) {
            mensaje('error', 'Completa correctamente el nombre y la fecha del evento.');
            redirigir('eventos', $id ? 'editar' : 'nuevo', $id ? ['id' => $id] : []);
        }
        if (!in_array($d['estado'], ['Programado', 'Realizado', 'Cancelado'], true)) {
            mensaje('error', 'Estado de evento no válido.');
            redirigir('eventos');
        }
        if (($d['tipo_evento'] !== null && strlen($d['tipo_evento']) > 30)
            || ($d['coordinador'] !== null && strlen($d['coordinador']) > 150)
            || strlen((string)$d['descripcion']) > 255 || strlen((string)$d['lugar']) > 150) {
            mensaje('error', 'Uno de los campos supera la longitud permitida.');
            redirigir('eventos', $id ? 'editar' : 'nuevo', $id ? ['id' => $id] : []);
        }
        foreach (['hora_inicio','hora_fin'] as $campo) {
            if ($d[$campo] !== null && !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $d[$campo])) {
                mensaje('error', 'El formato de hora no es válido.');
                redirigir('eventos', $id ? 'editar' : 'nuevo', $id ? ['id' => $id] : []);
            }
        }
        if ($d['hora_inicio'] !== null && $d['hora_fin'] !== null && $d['hora_fin'] <= $d['hora_inicio']) {
            mensaje('error', 'La hora final debe ser posterior a la inicial.');
            redirigir('eventos', $id ? 'editar' : 'nuevo', $id ? ['id' => $id] : []);
        }

        $d['_edicion'] = $id > 0;
        $d['imagen_evento'] = $rAnterior['imagen_evento'] ?? null;
        if (!empty($_POST['quitar_imagen'])) $d['imagen_evento'] = null;
        $rutaNueva = null;
        try {
            // La imagen es opcional. Si se recibe, validar el contenido real.
            $archivo = $_FILES['imagen_evento'] ?? null;
            if (is_array($archivo) && ($archivo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                if ((int)$archivo['error'] !== UPLOAD_ERR_OK) {
                    throw new DomainException('No se pudo subir la imagen. Comprueba su tamaño.');
                }
                if (!is_uploaded_file((string)$archivo['tmp_name']) || (int)$archivo['size'] > 3*1024*1024 || (int)$archivo['size'] <= 0) {
                    throw new DomainException('Solo se admiten imágenes de hasta 3 MB.');
                }
                $detalles = @getimagesize((string)$archivo['tmp_name']);
                if (!$detalles || $detalles[0] > 5000 || $detalles[1] > 5000) {
                    throw new DomainException('Imagen inválida o demasiado grande en dimensiones.');
                }
                $tipo = (new finfo(FILEINFO_MIME_TYPE))->file((string)$archivo['tmp_name']);
                $permitidos = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
                if (!isset($permitidos[$tipo]) || !in_array($detalles['mime'], array_keys($permitidos), true) || $detalles['mime'] !== $tipo) {
                    throw new DomainException('Usa una imagen JPG, PNG o WEBP.');
                }
                $directorio = dirname(__DIR__, 2) . '/public/uploads/eventos';
                if (!is_dir($directorio) && !mkdir($directorio, 0755, true) && !is_dir($directorio)) {
                    throw new RuntimeException('No se pudo crear la carpeta de imágenes.');
                }
                $nombre = 'evento_' . bin2hex(random_bytes(18)) . '.' . $permitidos[$tipo];
                $rutaNueva = $directorio . '/' . $nombre;
                if (!move_uploaded_file((string)$archivo['tmp_name'], $rutaNueva)) {
                    throw new RuntimeException('No se pudo guardar la imagen del evento.');
                }
                $d['imagen_evento'] = 'uploads/eventos/' . $nombre;
            }
            $this->m->guardar($id, $d);
            mensaje('ok', 'Evento guardado correctamente. Ya puedes administrar su asistencia.');
        } catch (Throwable $e) {
            if ($rutaNueva && is_file($rutaNueva)) @unlink($rutaNueva);
            error_log('[Sistema Iglesia] Evento guardar: ' . $e->getMessage());
            $texto = $e instanceof DomainException ? $e->getMessage() : 'No se pudo guardar el evento. Revisa el SQL y el registro de Apache.';
            mensaje('error', $texto);
            redirigir('eventos', $id ? 'editar' : 'nuevo', $id ? ['id' => $id] : []);
        }
        redirigir('eventos');
    }

    public function nuevoGrupo(): void
    {
        Seguridad::gestionar();
        $this->formularioGrupo([]);
    }

    public function editarGrupo(): void
    {
        Seguridad::gestionar();
        $r = $this->m->grupo((int) ($_GET['id'] ?? 0));
        if (!$r) {
            mensaje('error', 'Grupo pequeño no encontrado.');
            redirigir('eventos');
        }
        $this->formularioGrupo($r);
    }

    private function formularioGrupo(array $r): void
    {
        $seleccionados = !empty($r['id_grupo']) ? $this->m->miembrosGrupoIds((int) $r['id_grupo']) : [];
        mostrarVista('eventos/grupo_formulario', [
            'titulo' => $r ? 'Editar grupo pequeño' : 'Crear grupo pequeño',
            'moduloActivo' => 'eventos',
            'r' => $r,
            'miembros' => $this->m->miembrosActivos(),
            'seleccionados' => $seleccionados,
        ]);
    }

    public function guardarGrupo(): void
    {
        Seguridad::gestionar();
        validarCsrf();
        $id = idFormulario();
        $d = [];
        foreach (['nombre', 'descripcion', 'lider', 'dia_reunion', 'hora_reunion', 'lugar', 'estado'] as $k) {
            $d[$k] = trim((string) ($_POST[$k] ?? '')) ?: null;
        }
        $miembros = array_values(array_unique(array_map('intval', $_POST['miembros'] ?? [])));

        if (!$d['nombre'] || strlen($d['nombre']) > 120) {
            mensaje('error', 'El nombre del grupo pequeño es obligatorio.');
            redirigir('eventos');
        }
        if (!in_array($d['estado'], ['Activo', 'Inactivo'], true)) {
            mensaje('error', 'Estado de grupo no válido.');
            redirigir('eventos');
        }
        try {
            $this->m->guardarGrupo($id, $d, $miembros);
            mensaje('ok', 'Grupo pequeño guardado correctamente.');
        } catch (Throwable $e) {
            error_log($e->getMessage());
            mensaje('error', 'No se pudo guardar el grupo pequeño.');
        }
        redirigir('eventos');
    }

    public function asistencia(): void
    {
        $idEvento = (int) ($_GET['id'] ?? 0);
        $evento = $this->m->uno($idEvento);
        if (!$evento) {
            mensaje('error', 'Evento no encontrado para registrar asistencia.');
            redirigir('eventos');
        }
        $buscar = trim((string) ($_GET['buscar'] ?? ''));
        $vistaAsistencia = ($_GET['vista'] ?? 'miembros') === 'visitantes' ? 'visitantes' : 'miembros';
        mostrarVista('eventos/asistencia', [
            'titulo' => 'Registro rápido de asistencia',
            'moduloActivo' => 'asistencia',
            'evento' => $evento,
            'participantes' => $this->m->participantesEvento($idEvento, $buscar),
            'resumenAsistencia' => $this->m->resumenAsistencia($idEvento),
            'buscar' => $buscar,
            'vistaAsistencia' => $vistaAsistencia,
            'visitantesActivos' => $this->v->inscritos($idEvento, $buscar),
            'visitantesDisponibles' => $this->v->disponibles($idEvento),
            'visitantesHabilitados' => $this->v->instalado(),
            'visitantesEdadHabilitada' => $this->v->tieneEdad(),
        ]);
    }

    public function guardarAsistencia(): void
    {
        Seguridad::gestionar();
        validarCsrf();
        $idEvento = filter_var($_POST['id_evento'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
        $evento = $this->m->uno($idEvento);
        if (!$evento) {
            mensaje('error', 'Evento no encontrado.');
            redirigir('eventos');
        }
        $miembros = array_values(array_unique(array_map('intval', $_POST['miembros'] ?? [])));
        $presentes = is_array($_POST['asistio'] ?? null) ? $_POST['asistio'] : [];
        $observaciones = is_array($_POST['observacion'] ?? null) ? $_POST['observacion'] : [];
        $visitantes = array_values(array_unique(array_filter(array_map('intval', is_array($_POST['visitantes'] ?? null) ? $_POST['visitantes'] : []))));
        $presentesVisitantes = is_array($_POST['asistio_visitante'] ?? null) ? $_POST['asistio_visitante'] : [];
        $observacionesVisitantes = is_array($_POST['observacion_visitante'] ?? null) ? $_POST['observacion_visitante'] : [];
        try {
            $this->m->guardarAsistencia($idEvento, $miembros, $presentes, $observaciones,
                $visitantes, $presentesVisitantes, $observacionesVisitantes);
            mensaje('ok', 'Asistencia guardada correctamente.');
        } catch (Throwable $e) {
            error_log($e->getMessage());
            mensaje('error', 'No se pudo guardar la asistencia.');
        }
        redirigir('eventos', 'asistencia', ['id' => $idEvento, 'vista' => ($_POST['vista'] ?? '') === 'visitantes' ? 'visitantes' : 'miembros']);
    }


    public function exportar(): void
    {
        $idEvento = (int) ($_GET['id'] ?? 0);
        $formato = strtolower(trim((string) ($_GET['formato'] ?? 'pdf')));
        if (!in_array($formato, ['pdf', 'xlsx'], true)) {
            mensaje('error', 'Formato de exportación no válido.');
            redirigir('eventos', 'lista', ['id' => $idEvento]);
        }

        $datos = $this->m->listaEvento($idEvento);
        if (!$datos['evento']) {
            mensaje('error', 'Evento no encontrado para exportar la lista.');
            redirigir('eventos');
        }

        $contenido = EventoListaExportador::generar($datos['evento'], $datos['participantes'], $datos['resumen'], $formato);
        $nombre = 'lista_asistencia_evento_' . (int) $datos['evento']['id_evento'] . '_' . date('Ymd_His') . '.' . $formato;
        header('Content-Type: ' . ($formato === 'pdf' ? 'application/pdf' : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'));
        header('Content-Disposition: attachment; filename="' . $nombre . '"');
        header('Content-Length: ' . strlen($contenido));
        echo $contenido;
    }

    public function registrarVisitante(): void
    {
        Seguridad::gestionar();
        validarCsrf();
        $idEvento = filter_var($_POST['id_evento'] ?? 0, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
        if (!$this->m->uno($idEvento)) {
            mensaje('error', 'Evento no encontrado.');
            redirigir('eventos', 'index', ['panel' => 'asistencia']);
        }
        $modo = (string) ($_POST['modo'] ?? 'multiple');
        try {
            if ($modo === 'multiple') {
                $filas = $_POST['visitantes_nuevos'] ?? [];
                if (!is_array($filas)) throw new DomainException('Lista de visitantes inválida.');
                $cantidad = $this->v->inscribirVarios($idEvento, $filas);
                mensaje('ok', $cantidad . ' visitante(s) agregados como presentes al evento. No se incorporaron al padrón de miembros.');
            } elseif ($modo === 'existente') {
                $idVisitante = filter_var($_POST['id_visitante'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
                if (!$idVisitante) throw new DomainException('Selecciona un visitante anterior.');
                $this->v->inscribir($idEvento, ['id_visitante' => $idVisitante]);
                mensaje('ok', 'Visitante recurrente registrado como presente, conservando su historial.');
            } else {
                throw new DomainException('Tipo de registro de visitante inválido.');
            }
        } catch (DomainException $e) {
            mensaje('error', $e->getMessage());
        } catch (Throwable $e) {
            error_log('[Sistema Iglesia] Registro visitante: ' . $e->getMessage());
            mensaje('error', 'No fue posible guardar los visitantes. Revisa la migración y los datos ingresados.');
        }
        redirigir('eventos', 'asistencia', ['id' => $idEvento, 'vista' => 'visitantes']);
    }

    public function lista(): void
    {
        $idEvento = (int) ($_GET['id'] ?? 0);
        $datos = $this->m->listaEvento($idEvento);
        if (!$datos['evento']) {
            mensaje('error', 'Evento no encontrado para generar la lista.');
            redirigir('eventos');
        }
        mostrarVista('eventos/lista', [
            'titulo' => 'Lista de asistencia',
            'moduloActivo' => 'asistencia',
            'evento' => $datos['evento'],
            'participantes' => $datos['participantes'],
            'resumenAsistencia' => $datos['resumen'],
        ]);
    }
}
