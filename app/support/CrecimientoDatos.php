<?php
declare(strict_types=1);
class CrecimientoDatos {
    public const EQUIPO = ['anfitrion'=>'Anfitrión','lider_adultos'=>'Líder adultos','lider_jovenes'=>'Líder jóvenes','maestro'=>'Maestro niños','auxiliar'=>'Auxiliar','secretario'=>'Secretario / tesorero','colaborador'=>'Colaborador'];
    public const ASISTENCIA = ['adultos'=>'Hnos. adultos','jovenes'=>'Hnos. jóvenes','amigos'=>'Amigos','ninos'=>'Niños','visitas'=>'Visita 1.ª vez'];
    public const CULTOS = ['domingo'=>'Domingo','lunes'=>'Lunes al culto de oración','semana'=>'Semana','viernes'=>'Viernes al culto juvenil'];
    public const LABOR = ['conversion'=>'Conversión','reconciliacion'=>'Reconcilios'];
    public const OFRENDAS = ['grupo'=>'Grupo','bus'=>'Pro-Bus','terreno'=>'Pro-Terreno','planificacion'=>'Reun. planif. p/ fondo sist.','otras'=>'Otras ofrendas'];
    public const RESUMEN = ['reuniones_planificacion'=>'Reuniones de planificación realizadas','reuniones_grupo'=>'Reuniones de grupo realizadas','retiro'=>'Enviados al retiro','lanzamiento'=>'Enviados al lanzamiento','doctrina'=>'Recibiendo doctrina','bautizados'=>'Bautizados'];
    public const TEXTOS = ['distrito'=>'Distrito','zona'=>'Zona','sector'=>'Sector','supervisor'=>'Supervisor de sector','lider'=>'Líder de grupo','numero'=>'Grupo N.º','hora_domingo'=>'Hora del domingo','dia_semana'=>'Día del culto de semana','recibido_por'=>'Recibido por','observaciones'=>'Observaciones'];
    public static function periodo(string $s): bool { return (bool)preg_match('/^[0-9]{4}-(0[1-9]|1[0-2])$/D',$s) && (int)substr($s,0,4)>=1900 && (int)substr($s,0,4)<=9999; }
    private static function texto(mixed $v,int $max=160): string {
        if (!is_string($v) || strlen($v)>$max || !preg_match('//u',$v)) throw new InvalidArgumentException('Texto inválido o demasiado largo.');
        return trim($v);
    }
    private static function numero(mixed $v,bool $dinero=false): ?int {
        if ($v===null || $v==='') return null;
        if (!is_string($v) && !is_int($v)) throw new InvalidArgumentException('Cantidad inválida.');
        $s=(string)$v;
        if ($dinero) {
            if (!preg_match('/^\d{1,7}(?:\.\d{1,2})?$/D',$s)) throw new InvalidArgumentException('Las ofrendas deben ser montos positivos o cero, con hasta dos decimales.');
            $p=explode('.',$s); return (int)$p[0]*100+(int)str_pad($p[1]??'',2,'0');
        }
        if (!preg_match('/^\d{1,5}$/D',$s)) throw new InvalidArgumentException('Las cantidades deben ser enteros entre 0 y 99999.');
        return (int)$s;
    }
    public static function normalizar(array $p,string $periodo,string $nombre): array {
        if (!self::periodo($periodo)) throw new InvalidArgumentException('Mes inválido.');
        $d=['nombre_grupo'=>$nombre];
        foreach(self::TEXTOS as $k=>$label) $d[$k]=self::texto($p[$k]??'', $k==='observaciones'?4000:240);
        $d['tipo']=self::texto($p['tipo']??'');
        if (!in_array($d['tipo'],['','Adultos','Jóvenes','Niños'],true)) throw new InvalidArgumentException('Tipo de grupo inválido.');
        $d['fecha_recibido']=self::texto($p['fecha_recibido']??'');
        if (!fechaValida($d['fecha_recibido'])) throw new InvalidArgumentException('Fecha de recibido inválida.');
        foreach(self::RESUMEN as $k=>$label) $d[$k]=self::numero($p[$k]??null);
        $fechas=[];
        for($i=1;$i<=5;$i++) {
            $r=$p['semanas'][$i]??[];
            if (!is_array($r)) throw new InvalidArgumentException('Semana inválida.');
            $f=self::texto($r['fecha']??'');
            if ($f!=='' && (!fechaValida($f) || substr($f,0,7)!==$periodo || in_array($f,$fechas,true))) throw new InvalidArgumentException('Cada fecha de reunión debe pertenecer al mes y no repetirse.');
            if ($f!=='') $fechas[]=$f;
            $s=['fecha'=>$f];
            foreach(['equipo'=>self::EQUIPO,'asistencia'=>self::ASISTENCIA,'cultos'=>self::CULTOS,'labor'=>self::LABOR,'ofrendas'=>self::OFRENDAS] as $seccion=>$campos) {
                foreach($campos as $k=>$label) $s[$seccion][$k]=self::numero($r[$seccion][$k]??null,$seccion==='ofrendas');
            }
            $d['semanas'][$i]=$s;
        }
        return $d;
    }
    public static function suma(array $v): ?int { $v=array_filter($v,static fn($x)=>$x!==null); return $v===[]?null:array_sum($v); }
    public static function totales(array $d,string $seccion): array {
        $t=[]; foreach($d['semanas'] as $s) foreach($s[$seccion] as $k=>$v) $t[$k][]=$v;
        return array_map([self::class,'suma'],$t);
    }
    public static function dinero(?int $c): string { return $c===null?'':number_format($c/100,2,'.',''); }
}
