    </div>
    <footer class="footer">Sistema de Gestión Cristiana · Desarrollo local en XAMPP</footer>
  </main>
</div>
<script>
  // Navegación móvil accesible: menú lateral desplegable.
  (function () {
    const app = document.querySelector('.app');
    const toggle = document.querySelector('[data-menu-toggle]');
    const sidebar = document.querySelector('.sidebar');
    if (!app || !toggle || !sidebar) return;
    function cerrarMenu() {
      app.classList.remove('menu-abierto');
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-label', 'Abrir menú');
    }
    toggle.addEventListener('click', () => {
      const abierto = app.classList.toggle('menu-abierto');
      toggle.setAttribute('aria-expanded', String(abierto));
      toggle.setAttribute('aria-label', abierto ? 'Cerrar menú' : 'Abrir menú');
    });
    sidebar.querySelectorAll('a.nav-link').forEach(enlace => enlace.addEventListener('click', cerrarMenu));
    document.addEventListener('keydown', evento => { if (evento.key === 'Escape') cerrarMenu(); });
    window.addEventListener('resize', () => { if (window.innerWidth > 760) cerrarMenu(); });
  })();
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
