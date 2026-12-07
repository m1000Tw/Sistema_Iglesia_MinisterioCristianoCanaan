<?php
declare(strict_types=1);
require_once __DIR__.'/../models/Crecimiento.php';
require_once __DIR__.'/../models/Agenda.php';
require_once __DIR__.'/../support/CrecimientoDatos.php';
class CrecimientoController {
    private Crecimiento $m;
    public function __construct(){
        $db=Seguridad::db();
        if (!$db->query("SHOW TABLES LIKE 'reportes_crecimiento'")->fetchColumn()) {
            http_response_code(503); exit('Para habilitar Grupos de Crecimiento, importa database/GRUPOS_CRECIMIENTO.sql en iglesia_db. <a href="index.php">Volver al inicio</a>');
        }
        if (!$db->query("SHOW TABLES LIKE 'grupos_pequenos'")->fetchColumn()) new Agenda();
        $this->m=new Crecimiento($db);
    }
    private function vista(string $v,array $d): void { mostrarVista('crecimiento/'.$v,$d+['titulo'=>'Grupos de Crecimiento','moduloActivo'=>'crecimiento']); }
    public function index(): void {
        $id=max(0,(int)($_GET['grupo']??0)); $periodo=(string)($_GET['periodo']??'');
        if($periodo!==''&&!CrecimientoDatos::periodo($periodo)) {http_response_code(422);exit('Mes inválido.');}
        $this->vista('listado',['grupos'=>$this->m->grupos(),'filas'=>$this->m->historial($id,$periodo),'grupo'=>$id,'periodo'=>$periodo]);
    }
    private function clave(array $p): array {
        $id=filter_var($p['grupo']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]); $periodo=(string)($p['periodo']??'');
        if(!$id||!CrecimientoDatos::periodo($periodo)){http_response_code(422);exit('Selecciona un grupo y un mes válidos.');}
        return [$id,$periodo];
    }
    private function abrir(bool $solo): void {
        [$id,$periodo]=$this->clave($_GET); $r=$this->m->buscar($id,$periodo); $g=$this->m->grupo($id);
        if(!$r && (!$g||$solo)){http_response_code(404);exit('Reporte o grupo no encontrado.');}
        $d=$r?json_decode($r['datos'],true,512,JSON_THROW_ON_ERROR):CrecimientoDatos::normalizar(['lider'=>$g['lider']??''],$periodo,$g['nombre']);
        $this->vista('formulario',['d'=>$d,'grupo'=>$id,'periodo'=>$periodo,'solo'=>$solo,'guardado'=>(bool)$r]);
    }
    public function editar(): void { $this->abrir(false); }
    public function comprobante(): void { $this->abrir(true); }
    public function plantilla(): void {
        [$id,$periodo]=$this->clave($_GET); $g=$this->m->grupo($id);
        if(!$g){http_response_code(404);exit('Grupo no encontrado.');}
        $d=CrecimientoDatos::normalizar(['lider'=>$g['lider']??''],$periodo,$g['nombre']);
        $this->vista('formulario',['d'=>$d,'grupo'=>$id,'periodo'=>$periodo,'solo'=>true,'guardado'=>false,'plantilla'=>true]);
    }
    public function listaMensual(): void {
        [$id,$periodo]=$this->clave($_GET); $g=$this->m->grupo($id);
        if(!$g){http_response_code(404);exit('Grupo no encontrado.');}
        $this->vista('lista_mensual',['g'=>$g,'grupo'=>$id,'periodo'=>$periodo,'miembros'=>$this->m->miembros($id)]);
    }
    public function guardar(): void {
        validarCsrf(); [$id,$periodo]=$this->clave($_POST); $r=$this->m->buscar($id,$periodo); $g=$this->m->grupo($id);
        if(!$g&&!$r){http_response_code(404);exit('Grupo no encontrado.');}
        try {
            $nombre=$r?json_decode($r['datos'],true,512,JSON_THROW_ON_ERROR)['nombre_grupo']:$g['nombre'];
            $d=CrecimientoDatos::normalizar($_POST,$periodo,$nombre);
        } catch (InvalidArgumentException $e) {
            http_response_code(422); echo '<meta charset="utf-8"><p>'.e($e->getMessage()).'</p><p>Regresa con el botón Atrás del navegador para corregir los datos antes de guardar.</p>'; return;
        }
        $this->m->guardar($id,$periodo,$d,(int)Seguridad::usuario()['id_usuario']);
        mensaje('ok','Reporte mensual guardado correctamente.'); redirigir('crecimiento','editar',['grupo'=>$id,'periodo'=>$periodo]);
    }
}
