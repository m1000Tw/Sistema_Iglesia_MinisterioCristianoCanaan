<div class="page-heading">
  <div>
    <div class="eyebrow">CONTROL Y AUDITORÍA</div>
    <h1>Reportes de salidas</h1>
    <p>Historial de préstamos para control interno. Cada comprobante incluye espacios de firma.</p>
  </div>
  <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir reporte</button>
</div>

<form method="get" action="index.php" class="toolbar reportes-filtros print-hide">
  <input type="hidden" name="modulo" value="reportes">
  <label class="form-field reportes-campo" for="reporte-desde">
    <span>Desde</span>
    <input type="date" id="reporte-desde" class="input" name="desde" value="<?= e($desde) ?>" required>
  </label>
  <label class="form-field reportes-campo" for="reporte-hasta">
    <span>Hasta</span>
    <input type="date" id="reporte-hasta" class="input" name="hasta" value="<?= e($hasta) ?>" required>
  </label>
  <button type="submit" class="btn btn-primary">Consultar</button>
</form>

<div class="panel">
  <p>Total de salidas en el período: <strong><?= count($filas) ?></strong></p>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>No.</th><th>Fecha</th><th>Artículo</th><th>Cantidad</th><th>Entregado a</th><th>Estado</th><th>Comprobante</th></tr>
      </thead>
      <tbody>
        <?php foreach ($filas as $f): ?>
          <tr>
            <td>#<?= (int) $f['id_asignacion'] ?></td>
            <td><?= e($f['fecha_asignacion']) ?></td>
            <td><?= e($f['equipo']) ?></td>
            <td><?= (int) $f['cantidad'] ?></td>
            <td><?= e($f['miembro']) ?></td>
            <td><?= e($f['estado']) ?></td>
            <td><a class="btn btn-small" target="_blank" rel="noopener" href="<?= e(ruta('prestamos', 'comprobante', ['id' => $f['id_asignacion']])) ?>">Ver / firmar</a></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$filas): ?>
          <tr><td colspan="7" class="empty">No hay movimientos en este período.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<style>
/* Corrección local para evitar que .toolbar .input estire los campos de fecha. */
.reportes-filtros { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 12px; margin-bottom: 20px; }
.reportes-filtros .reportes-campo { flex: 0 1 195px; min-width: 170px; max-width: 215px; gap: 7px; font-size: 12px; font-weight: 650; color: #40556a; }
.reportes-filtros .reportes-campo .input { width: 100%; max-width: none; height: 42px; min-height: 42px; flex: 0 0 auto; padding: 8px 12px; }
.reportes-filtros > .btn { height: 42px; align-self: flex-end; }
@media (max-width: 660px) {
  .reportes-filtros { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: end; }
  .reportes-filtros .reportes-campo { min-width: 0; width: 100%; max-width: none; }
  .reportes-filtros > .btn { grid-column: 1 / -1; width: 100%; }
}
@media print {
  .sidebar, .topbar, .footer, .print-hide, .page-heading button, .row-actions { display: none !important; }
  .main, .content { padding: 0 !important; }
  .panel { border: 0; box-shadow: none; }
  a.btn { display: none !important; }
}
</style>
