<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/Catalogo.php';

class CatalogoController
{
    private Catalogo $modelo;
    private string $tipo;
    private string $titulo;
    private string $clave;

    public function __construct(string $tipo)
    {
        $this->tipo = $tipo;
        $this->titulo = $tipo === 'familias' ? 'Familias' : 'Ministerios';
        $this->clave = $tipo === 'familias' ? 'id_familia' : 'id_ministerio';
        $this->modelo = new Catalogo($tipo);
    }

    public function index(): void
    {
        $buscar = substr(trim((string) ($_GET['buscar'] ?? '')), 0, 100);
        mostrarVista('catalogos/listado', [
            'titulo' => 'Gestión de ' . $this->titulo, 'moduloActivo' => $this->tipo,
            'filas' => $this->modelo->todos($buscar), 'buscar' => $buscar,
            'tipo' => $this->tipo, 'clave' => $this->clave, 'nombreTipo' => $this->titulo,
        ]);
    }

    public function nuevo(): void
    {
        $this->formulario([]);
    }

    public function editar(): void
    {
        $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        $registro = $id ? $this->modelo->buscar($id) : null;
        if (!$registro) {
            mensaje('error', 'No existe el registro solicitado.');
            redirigir($this->tipo);
        }
        $this->formulario($registro);
    }

    private function formulario(array $registro): void
    {
        $editando = isset($registro[$this->clave]);
        mostrarVista('catalogos/formulario', [
            'titulo' => ($editando ? 'Editar ' : 'Registrar ') . ($this->tipo === 'familias' ? 'familia' : 'ministerio'),
            'moduloActivo' => $this->tipo, 'registro' => $registro, 'tipo' => $this->tipo,
            'clave' => $this->clave, 'nombreTipo' => $this->titulo,
        ]);
    }

    public function guardar(): void
    {
        validarCsrf();
        $id = idFormulario() ?: null;
        if ($id && !$this->modelo->buscar($id)) {
            mensaje('error', 'El registro que deseas editar no existe.');
            redirigir($this->tipo);
        }
        $campos = $this->tipo === 'familias' ? ['nombre_familia', 'direccion', 'telefono'] : ['nombre', 'descripcion', 'responsable'];
        $datos = [];
        foreach ($campos as $campo) $datos[$campo] = trim((string)($_POST[$campo] ?? ''));
        $principal = $campos[0];
        if ($datos[$principal] === '' || strlen($datos[$principal]) > 100) {
            mensaje('error', 'El nombre es obligatorio y debe tener máximo 100 caracteres.');
            redirigir($this->tipo, $id ? 'editar' : 'nuevo', $id ? ['id'=>$id] : []);
        }
        $maximos = $this->tipo === 'familias' ? ['direccion'=>255, 'telefono'=>20] : ['descripcion'=>255, 'responsable'=>150];
        foreach ($maximos as $campo => $limite) {
            if (strlen($datos[$campo]) > $limite) {
                mensaje('error', 'El campo ' . $campo . ' supera el tamaño permitido.');
                redirigir($this->tipo, $id ? 'editar' : 'nuevo', $id ? ['id'=>$id] : []);
            }
            if ($datos[$campo] === '') $datos[$campo] = null;
        }
        $datos['estado'] = (string)($_POST['estado'] ?? '1');
        if (!in_array($datos['estado'], ['0', '1'], true)) {
            mensaje('error', 'Estado inválido.');
            redirigir($this->tipo);
        }
        try {
            $this->modelo->guardar($id, $datos);
            mensaje('ok', $id ? 'Registro actualizado correctamente.' : 'Registro creado correctamente.');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            mensaje('error', 'No se pudo guardar el registro.');
        }
        redirigir($this->tipo);
    }

    public function eliminar(): void
    {
        validarCsrf();
        $id = idFormulario();
        if ($id <= 0) {
            mensaje('error', 'Registro inválido.');
            redirigir($this->tipo);
        }
        try {
            $this->modelo->eliminar($id);
            mensaje('ok', 'Registro eliminado correctamente.');
        } catch (DomainException $e) {
            mensaje('error', $e->getMessage());
        } catch (PDOException $e) {
            error_log($e->getMessage());
            mensaje('error', 'No se pudo eliminar el registro.');
        }
        redirigir($this->tipo);
    }
}
