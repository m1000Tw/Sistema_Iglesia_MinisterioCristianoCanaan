    </div>
    <footer class="footer">Sistema de Gestión Cristiana · Desarrollo local en XAMPP</footer>
  </main>
</div>
<script>
  document.querySelectorAll('form[data-confirmar]').forEach(form => {
    form.addEventListener('submit', event => {
      if (!confirm(form.dataset.confirmar)) event.preventDefault();
    });
  });
  // Avisos compartidos: se sincronizan cuando la página está abierta.
  (function () {
    const elementos = document.querySelectorAll('[data-avisos]');
    const enlace = document.querySelector('[data-avisos-enlace]');
    if (!elementos.length) return;
    const endpoint = <?= json_encode(ruta('notificaciones','feed'), JSON_UNESCAPED_SLASHES) ?>;
    let consultando = false;
    async function refrescarAvisos() {
      if (consultando || document.hidden) return;
      consultando = true;
      try {
        const respuesta = await fetch(endpoint, {credentials: 'same-origin', cache: 'no-store', headers: {'Accept': 'application/json'}});
        if (!respuesta.ok || !(respuesta.headers.get('content-type') || '').includes('application/json')) return;
        const datos = await respuesta.json();
        const cantidad = Math.max(0, Number.parseInt(datos.pendientes, 10) || 0);
        const texto = cantidad > 99 ? '99+' : String(cantidad);
        elementos.forEach(elemento => {
          elemento.textContent = cantidad ? texto : '';
          elemento.hidden = cantidad === 0;
        });
        if (enlace) {
          enlace.title = cantidad ? `Abrir avisos: ${cantidad} sin leer` : 'Abrir centro de notificaciones';
          enlace.setAttribute('aria-label', enlace.title);
        }
      } catch (error) { /* Un fallo de red no debe impedir usar el sistema. */ }
      finally { consultando = false; }
    }
    refrescarAvisos();
    window.setInterval(refrescarAvisos, 30000);
    document.addEventListener('visibilitychange', () => {
      if (!document.hidden) refrescarAvisos();
    });
  })();
</script>
</body>
</html>
