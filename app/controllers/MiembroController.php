<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/Miembro.php';
require_once __DIR__ . '/../models/Catalogo.php';

class MiembroController
{
    private Miembro $modelo;

    public function __construct()
    {
        $this->modelo = new Miembro();
    }

    public function index(): void
    {
        $buscar = trim((string) ($_GET['buscar'] ?? ''));
        $estado = trim((string) ($_GET['estado'] ?? ''));
        $filas = $this->modelo->listar(substr($buscar, 0, 100), $estado);
        mostrarVista('miembros/listado', [
            'titulo' => 'Gestión de miembros', 'moduloActivo' => 'miembros',
            'filas' => $filas, 'buscar' => $buscar, 'estado' => $estado,
        ]);
    }

    public function nuevo(): void
    {
        $this->formulario(null);
    }

    public function editar(): void
    {
        $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id || !($miembro = $this->modelo->buscar($id))) {
            mensaje('error', 'El miembro solicitado no existe.');
            redirigir('miembros');
        }
        $this->formulario($miembro);
    }

    private function formulario(?array $miembro): void
    {
        $familias = (new Catalogo('familias'))->todos();
        $ministerios = (new Catalogo('ministerios'))->todos();
        $asignados = $miembro ? $this->modelo->ministeriosAsignados((int)$miembro['id_miembro']) : [];
        mostrarVista('miembros/formulario', [
            'titulo' => $miembro ? 'Editar miembro' : 'Registrar miembro',
            'moduloActivo' => 'miembros', 'miembro' => $miembro ?? [],
            'familias' => $familias, 'ministerios' => $ministerios, 'asignados' => $asignados,
        ]);
    }

    public function guardar(): void
    {
        validarCsrf();
        $id = idFormulario() ?: null;
        if ($id && !$this->modelo->buscar($id)) {
            mensaje('error', 'No se encontró el miembro a actualizar.');
            redirigir('miembros');
        }
        $campos = ['nombres','apellidos','fecha_nacimiento','sexo','telefono','correo','direccion','fecha_ingreso','estado'];
        $datos = [];
        foreach ($campos as $campo) $datos[$campo] = trim((string) ($_POST[$campo] ?? ''));
        $datos['id_familia'] = filter_var($_POST['id_familia'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: null;
        $seleccion = $_POST['ministerios'] ?? [];
        if (!is_array($seleccion)) $seleccion = [];
        $ministeriosIds = array_values(array_unique(array_map('intval', $seleccion)));
        $ministeriosIds = array_values(array_filter($ministeriosIds, static fn($i) => $i > 0));

        $error = null;
        if ($datos['nombres'] === '' || $datos['apellidos'] === '') $error = 'Nombres y apellidos son obligatorios.';
        elseif (strlen($datos['nombres']) > 100 || strlen($datos['apellidos']) > 100) $error = 'Nombres o apellidos demasiado largos.';
        elseif (!in_array($datos['estado'], ['Activo', 'Inactivo'], true)) $error = 'Selecciona un estado válido.';
        elseif ($datos['sexo'] !== '' && !in_array($datos['sexo'], ['Masculino', 'Femenino', 'Otro', 'Prefiero no indicar'], true)) $error = 'Selecciona un sexo válido.';
        elseif (strlen($datos['telefono']) > 20 || strlen($datos['correo']) > 150 || strlen($datos['direccion']) > 255) $error = 'Uno de los campos supera la longitud permitida.';
        elseif ($datos['correo'] !== '' && !filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) $error = 'Escribe un correo electrónico válido.';
        elseif (!fechaValida($datos['fecha_nacimiento']) || !fechaValida($datos['fecha_ingreso'])) $error = 'Una de las fechas es inválida.';
        elseif ($datos['id_familia'] && !(new Catalogo('familias'))->buscar($datos['id_familia'])) $error = 'La familia seleccionada no existe.';
        else {
            $permitidos = array_map(static fn($row) => (int)$row['id_ministerio'], (new Catalogo('ministerios'))->todos());
            if (array_diff($ministeriosIds, $permitidos)) $error = 'Uno de los ministerios seleccionados no existe.';
        }
        if ($error !== null) {
            mensaje('error', $error);
            redirigir('miembros', $id ? 'editar' : 'nuevo', $id ? ['id' => $id] : []);
        }
        foreach (['fecha_nacimiento','fecha_ingreso','sexo','telefono','correo','direccion'] as $campo) {
            if ($datos[$campo] === '') $datos[$campo] = null;
        }
        try {
            $this->modelo->guardar($id, $datos, $ministeriosIds);
            mensaje('ok', $id ? 'Miembro actualizado correctamente.' : 'Miembro registrado correctamente.');
            redirigir('miembros');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            mensaje('error', 'No se pudo guardar el miembro. Verifica los datos y la conexión.');
            redirigir('miembros', $id ? 'editar' : 'nuevo', $id ? ['id'=>$id] : []);
        }
    }

    public function eliminar(): void
    {
        validarCsrf();
        $id = idFormulario();
        if ($id < 1) { mensaje('error', 'Registro no válido.'); redirigir('miembros'); }
        try {
            $this->modelo->eliminar($id);
            mensaje('ok', 'Miembro eliminado correctamente.');
        } catch (DomainException $e) {
            mensaje('error', $e->getMessage());
        } catch (PDOException $e) {
            error_log($e->getMessage());
            mensaje('error', 'No se pudo eliminar el registro.');
        }
        redirigir('miembros');
    }
}
