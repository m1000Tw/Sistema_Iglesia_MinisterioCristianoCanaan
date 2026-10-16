<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/Inventario.php';

class InventarioController
{
    private Inventario $m;
    public function __construct() { $this->m = new Inventario(); }

    public function index(): void
    {
        $buscar = substr(trim((string)($_GET['buscar']??'')),0,100);
        mostrarVista('inventario/listado', [
            'titulo'=>'Inventario', 'moduloActivo'=>'inventario',
            'filas'=>$this->m->todos($buscar), 'buscar'=>$buscar,
        ]);
    }
    public function nuevo(): void { $this->formulario([]); }
    public function editar(): void
    {
        $r = $this->m->uno((int)($_GET['id']??0));
        if (!$r) { mensaje('error','Artículo no encontrado.'); redirigir('inventario'); }
        $this->formulario($r);
    }
    private function formulario(array $r): void
    {
        mostrarVista('inventario/formulario', [
            'titulo'=>$r?'Editar artículo':'Nuevo artículo',
            'moduloActivo'=>'inventario','r'=>$r,'categorias'=>$this->m->categorias(),
        ]);
    }

    public function guardar(): void
    {
        Seguridad::gestionar(); validarCsrf(); $id = idFormulario();
        $d = [];
        foreach (['nombre','codigo_interno','descripcion','marca','modelo','numero_serie','ubicacion','observaciones'] as $campo) {
            $d[$campo] = trim((string)($_POST[$campo]??'')) ?: null;
        }
        $d['id_categoria'] = filter_var($_POST['id_categoria']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]) ?: null;
        $d['cantidad'] = filter_var($_POST['cantidad']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>1000000]]) ?: 0;
        $d['estado'] = (string)($_POST['estado']??'Disponible');
        $d['fecha_adquisicion'] = trim((string)($_POST['fecha_adquisicion']??'')) ?: null;
        $volver = $id ? ['id'=>$id] : [];
        $accion = $id ? 'editar' : 'nuevo';
        if (!$d['nombre'] || strlen($d['nombre'])>150 || !$d['cantidad'] ||
            !in_array($d['estado'],['Disponible','Mantenimiento','Inactivo'],true) ||
            ($d['fecha_adquisicion']!==null && !fechaValida($d['fecha_adquisicion']))) {
            mensaje('error','Complete nombre, cantidad, estado y fecha válidos.'); redirigir('inventario',$accion,$volver);
        }
        foreach (['codigo_interno'=>50,'descripcion'=>255,'marca'=>100,'modelo'=>100,
                  'numero_serie'=>100,'ubicacion'=>150,'observaciones'=>4000] as $campo=>$maximo) {
            if ($d[$campo]!==null && strlen($d[$campo])>$maximo) {
                mensaje('error','Campo demasiado largo: '.$campo); redirigir('inventario',$accion,$volver);
            }
        }
        try {
            $this->m->guardar($id,$d);
            mensaje('ok',$id?'Artículo actualizado correctamente.':'Artículo registrado correctamente.');
            redirigir('inventario');
        } catch (DomainException $e) {
            mensaje('error',$e->getMessage());
        } catch (PDOException $e) {
            error_log('[Semana 6] Inventario: '.$e->getMessage());
            mensaje('error','No se pudo guardar. Comprueba que el código interno sea único.');
        }
        redirigir('inventario',$accion,$volver);
    }

    public function eliminar(): void
    {
        Seguridad::gestionar(); validarCsrf();
        try {
            $this->m->desactivar(idFormulario());
            mensaje('ok','Artículo desactivado sin borrar su historial.');
        } catch (DomainException $e) {
            mensaje('error',$e->getMessage());
        } catch (PDOException $e) {
            error_log('[Semana 6] Desactivar inventario: '.$e->getMessage());
            mensaje('error','No se pudo desactivar el artículo.');
        }
        redirigir('inventario');
    }

    public function categoria(): void
    {
        Seguridad::gestionar(); validarCsrf();
        $nombre = trim((string)($_POST['nombre']??''));
        if ($nombre==='' || strlen($nombre)>100) {
            mensaje('error','Escribe un nombre válido de categoría (máximo 100 caracteres).');
            redirigir('inventario','nuevo');
        }
        try {
            $this->m->categoria($nombre);
            mensaje('ok','Categoría creada correctamente.');
        } catch (DomainException $e) {
            mensaje('error',$e->getMessage());
        } catch (PDOException $e) {
            error_log('[Semana 6] Categorías: '.$e->getMessage());
            mensaje('error','No se pudo crear la categoría.');
        }
        redirigir('inventario','nuevo');
    }
}
