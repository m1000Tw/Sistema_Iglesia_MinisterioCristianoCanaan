<?php
declare(strict_types=1);

/** Reglas comprobables sin conectarse a MySQL. */
final class ReporteMetricas
{
    public static function periodo(string $desde,string $hasta): bool
    {
        return self::fecha($desde) && self::fecha($hasta) && $desde <= $hasta
            && (new DateTimeImmutable($desde))->diff(new DateTimeImmutable($hasta))->days <= 1096;
    }

    private static function fecha(string $fecha): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$fecha)) return false;
        $d=DateTimeImmutable::createFromFormat('!Y-m-d',$fecha);
        return $d !== false && $d->format('Y-m-d') === $fecha;
    }

    public static function porcentaje(int $parte,int $total): float
    {
        return $total>0 ? round(100*$parte/$total,1) : 0.0;
    }

    public static function crecimiento(int $actual,int $anterior): ?float
    {
        return $anterior>0 ? round(100*($actual-$anterior)/$anterior,1) : null;
    }

    public static function disponible(int $total,int $prestados,int $mantenimiento,string $estado): int
    {
        return $estado==='Disponible' ? max(0,$total-$prestados-$mantenimiento) : 0;
    }
}
