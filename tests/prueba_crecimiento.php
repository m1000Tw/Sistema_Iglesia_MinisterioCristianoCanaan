<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(403);exit;}
require_once __DIR__.'/../app/support/helpers.php';
require_once __DIR__.'/../app/support/Seguridad.php';
require_once __DIR__.'/../app/support/CrecimientoDatos.php';
$ok=0;$fail=0;
function check(bool $v,string $msg):void {global $ok,$fail;echo ($v?'[OK] ':'[ERROR] ').$msg.PHP_EOL;if($v)$ok++;else $fail++;}
function rejects(array $p):bool {try{CrecimientoDatos::normalizar($p,'2026-11','Grupo prueba');return false;}catch(InvalidArgumentException){return true;}}
$p=['tipo'=>'Adultos','lider'=>'Líder de prueba','semanas'=>[1=>['fecha'=>'2026-11-03','asistencia'=>['adultos'=>'7','jovenes'=>'4','ninos'=>'2','amigos'=>'1','visitas'=>'1'],'ofrendas'=>['grupo'=>'10.10','bus'=>'0.20'],'cultos'=>['domingo'=>'5'],'labor'=>['conversion'=>'1']],2=>['fecha'=>'2026-11-10','asistencia'=>['adultos'=>'8','ninos'=>'0'],'ofrendas'=>['grupo'=>'3.05'],'cultos'=>['domingo'=>'4']]]];
$d=CrecimientoDatos::normalizar($p,'2026-11','Grupo prueba');
check(count($d['semanas'])===5,'Cinco semanas');
check(CrecimientoDatos::suma($d['semanas'][1]['asistencia'])===15,'Total asistencia semanal');
check(CrecimientoDatos::totales($d,'asistencia')['adultos']===15,'Total mensual adultos');
check(CrecimientoDatos::suma(CrecimientoDatos::totales($d,'ofrendas'))===1335,'Ofrendas exactas en centavos');
check(CrecimientoDatos::dinero(1335)==='13.35','Formato monetario');
check(CrecimientoDatos::totales($d,'cultos')['domingo']===9,'Asistencia a cultos');
check($d['semanas'][2]['asistencia']['ninos']===0&&$d['semanas'][3]['asistencia']['ninos']===null,'Distingue cero de sin registro');
check(CrecimientoDatos::suma([null,null])===null,'Totales en blanco sin datos');
check(rejects(['semanas'=>[1=>['fecha'=>'2026-12-01']]]),'Rechaza fecha de otro mes');
check(rejects(['semanas'=>[1=>['fecha'=>'2026-11-01'],2=>['fecha'=>'2026-11-01']]]),'Rechaza fecha repetida');
check(rejects(['semanas'=>[1=>['asistencia'=>['ninos'=>'-1']]]]),'Rechaza negativos');
check(rejects(['semanas'=>[1=>['ofrendas'=>['grupo'=>'1.001']]]]),'Rechaza fracciones de centavo');
check(rejects(['tipo'=>'Otro']),'Rechaza tipo desconocido');
check(!CrecimientoDatos::periodo('2026-13'),'Rechaza mes inválido');
foreach([false,true] as $solo){$grupo=1;$periodo='2026-11';$guardado=true;$titulo='Grupos de Crecimiento';$moduloActivo='crecimiento';$_SESSION['usuario']=['id_usuario'=>1,'nombre_usuario'=>'Prueba','rol'=>'ADMIN'];ob_start();mostrarVista('crecimiento/formulario',compact('d','grupo','periodo','solo','guardado','titulo','moduloActivo'));$html=ob_get_clean();check(str_contains($html,'Equipo de trabajo (ALMAS)')&&str_contains($html,'$ 13.35')&&str_contains($html,'Gráfico mensual'),'Renderizado '.($solo?'consulta':'edición'));check($solo?!str_contains($html,'id="cg-form"'):str_contains($html,'name="csrf"'),'Modo '.($solo?'solo lectura':'edición con CSRF'));if(in_array('--html', $argv,true))file_put_contents(sys_get_temp_dir().'/cg-'.($solo?'consulta':'edicion').'.html',$html);}
echo "$ok correctas; $fail fallidas\n";exit($fail?1:0);
