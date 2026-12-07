<?php
$q=['grupo'=>$grupo,'periodo'=>$periodo];
$paginas=array_chunk($miembros,18);if(!$paginas)$paginas=[[]];
?>
<div class="page-heading print-hide"><div><div class="eyebrow">GRUPOS DE CRECIMIENTO</div><h1>Lista mensual de asistencia</h1><p>Formato para marcar a mano. No modifica la asistencia digital.</p></div><div class="page-actions"><a class="btn" href="<?=e(ruta('crecimiento'))?>">Volver</a><a class="btn" href="<?=e(ruta('crecimiento','plantilla',$q))?>">Formulario vacío</a><button class="btn btn-primary" type="button" onclick="window.print()">Imprimir / guardar PDF</button></div></div>
<?php foreach($paginas as $p=>$personas): ?>
<section class="panel cg-sheet cg-panel cg-list-sheet <?=$p?'cg-second':''?>">
<header class="cg-heading"><img src="img/logo-iglesia.png" alt="Logo"><div><h2>Ministerio Cristiano Canaán / A. D.</h2><h3>Control mensual de asistencia · Grupos de Crecimiento</h3><p>Grupo: <?=e($g['nombre'])?> &nbsp; | &nbsp; Mes: <?=e($periodo)?> &nbsp; | &nbsp; Líder: <?=e($g['lider']??'')?> &nbsp; | &nbsp; Hoja <?=$p+1?> / <?=count($paginas)?></p></div></header>
<p>Marcar <strong>✓</strong> presente, <strong>X</strong> ausente. Dejar en blanco las semanas sin reunión.</p>
<table class="cg-table cg-roster"><thead><tr><th>N.º</th><th>Nombre del miembro</th><?php for($i=1;$i<=5;$i++): ?><th>Semana <?=$i?><br>___ / ___</th><?php endfor; ?><th>Observaciones</th></tr></thead><tbody>
<?php foreach($personas as $i=>$m): ?><tr><td><?=$p*18+$i+1?></td><td class="cg-person"><?=e($m['nombres'].' '.$m['apellidos'])?></td><?php for($j=0;$j<5;$j++): ?><td></td><?php endfor; ?><td></td></tr><?php endforeach; ?>
<?php if($p===count($paginas)-1): ?><?php for($i=0;$i<min(4,18-count($personas));$i++): ?><tr><td></td><td></td><?php for($j=0;$j<6;$j++): ?><td></td><?php endfor; ?></tr><?php endfor; ?><?php endif; ?>
</tbody><tfoot><tr><th colspan="2">Presentes (esta hoja)</th><?php for($j=0;$j<6;$j++): ?><td></td><?php endfor; ?></tr></tfoot></table>
<p class="cg-sign">F. ____________________________________ &nbsp; Líder de grupo</p>
</section>
<?php endforeach; ?>
